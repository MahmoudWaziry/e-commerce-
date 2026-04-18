<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function all(){
        $products=Product::all();
        return view('admin.products.products',['products'=>$products]);
    }
    public function show($id){
        $product=Product::findOrFail($id);
        return view('admin.products.showProduct',['product'=>$product]);
    }
    public function addProductForm(){
        $categories=Category::all();
        return view('admin.products.addProduct',compact('categories'));
    }
    public function store(Request $request){
      $data=  $request->validate([
            'name'=>'required|string|max:10',
            'desc'=>'required|string',
            'price'=>'required|numeric|min:0',
            'quantity'=>'required|numeric|min:0',
            'category_id' => 'required',
            'status' => 'required',
            'image'=>'required|image|mimes:jpg,jpeg,jif,png',
      ]);
     $data['image']= Storage::putFile('products',$request->image);
     Product::create($data);
     return redirect()->route('allProducts')->with('success','product added successfully');
    }
    public function updateForm($id){
        $product=Product::findOrFail($id);
        $categories=category::all();
        return view('admin.products.editProduct',['categories'=>$categories,'product'=>$product]);
     }
    public function update(Request $request,$id){
          $data=  $request->validate([
            'name'=>'required|string|max:10',
            'desc'=>'required|string',
            'price'=>'required|numeric|min:0',
            'quantity'=>'required|numeric|min:0',
            'category_id' => 'required',
            'image'=>'image|mimes:jpg,jpeg,jif,png',
      ]);
      $product=Product::findOrFail($id);
      if($request->has('image')){
        Storage::delete($product->image);
        $data['image']=Storage::putFile('products',$request->image);
      }else{
        $data['image']=$product->image;
      }
       $product->update($data);
       return redirect()->route('allProducts')->with('success','product updated successfully');
    }
    public function delete($id){
        $product=Product::findOrFail($id);
        Storage::delete($product->image);
        $product->delete();
        return redirect()->route('allProducts')->with('success','product deleted successfully');
    }
  

}
