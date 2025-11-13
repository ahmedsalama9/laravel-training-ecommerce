<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

use App\Models\Product;

class ProductController extends Controller
{   

    # to show the all products from the database
    public function index(){
        
       $products = Product::all();
        return view('products.products', ["products"=> $products]);
    } 

    #to create a product 
    #it is only to display the form to create and upload the data
    public function create(){
        return view('products.create');
    }

    #to store a product in database
    #to validate the input recieved from the form validation 
    public function store(Request $request):RedirectResponse {

        $validate = $request->validate([
            'productImage.*'=>'image| mimes:jpeg,png,jpg,gif|max:2048',
            'productName' => 'required|string|max:255',
            'productDescription' => 'nullable|string',
            'productPrice' => 'nullable|numeric|min:0',
            'productDiscount' => 'nullable|integer|min:0',
            'stockQuantity' => 'required|integer|min:0',
            'featured' => 'boolean',
        ]);
        #tell the model to excute the store
       $product = Product::create($validate);

        #to save each uploaded images
        if ($request->hasFile('productImage') & $request->file('productImage')->isValid()) {
            $path = $request->file('productImage')->store('products', 'public');
            $product->productImage = $path;
            $product->save();
        
        }
        #after click submit to return a sucess msg
        return redirect()->route('products.index')->with('success', 'The product was added successfully!');
    }

   #to show single product details 
    public function show($productId){
        
        $productShow = Product::find($productId);

        if (!$productShow) {
           abort(404);
        }

        return view('products.show', ["products"=>$productShow]);
    }

   #to edit the product details 
   public function edit(Product $product){
       return view('products.edit', ['product'=>$product]);
   }
   
   #to update the product details and validate to insert in the db
   public function update(Request $request, $productId){
    #to define and validate the inputes
    $validate= $request->validate([
        'productImage' => 'image|mimes:jpeg,jpg,png,git|max:2048',
        'productName'=>'required | string | max:255',
        'productDescription'=> 'nullable | string',
        'productPrice'=>'required | numeric | min:0',
        'productDiscount' => 'required | integer | min:0',
        'stockQuantity'=>'required | integer |min:0',
        'featured'=> 'boolean',
    ]);

    #to grap the product details based on product id
    $product = Product::findOrFail($productId);
    #to update the inputs
    $product->update($validate);

    #to update image upload in edit
    if ($request->hasFile('productImage') & $request->file('productImage')->isValid()) {
        $path = $request->file('productImage')->store('products', 'public');
        
        $product->productImage = $path;
        $product->save();
    }

    return redirect()->route('products.index', $product->id)->with('sucess', "product is updated");
   } 

   #to destroy the product
   public function destroy($productId){

    #to grap the product
    $product = Product::find($productId);
    #to apply delete action on the product based on the id
    $product->delete();
  
       return to_route('products.index');
   }
 
}
