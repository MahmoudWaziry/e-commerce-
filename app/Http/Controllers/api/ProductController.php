<?php

namespace App\Http\Controllers\Api;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function all(){
        $products=Product::all();
        if($products->isEmpty()){
            return response()->json([
                'msg'=>'no product found'
            ],310);
        }
        return ProductResource::collection($products);
    }
    public function show($id){
        $product=Product::find($id);
        if($product !==null){
            return new ProductResource($product);
        }else{
            return response()->json([
                'msg'=>'no product found'
            ],404);
        }
    }
    public function store(Request $request){
       $validator= Validator::make($request->all(),[
            'name'=>'required|string|max:255',
            'desc'=>'required|string',
            'quantity'=>'required|numeric',
            'price'=>'required|numeric',
            'image'=>'required|image|mimes:png,jpg,jpeg'
        ]);
        if($validator->fails()){
            return response()->json([
                'errors'=>$validator->errors()
            ],404);
        }
        $image=Storage::putFile('products',$request->image);
        Product::create([
            'name'=>$request->name,
            'desc'=>$request->desc,
            'price'=>$request->price,
            'quantity'=>$request->quantity,
            'image'=>$image,
            'category_id'=>3,
            'status'=>'last minute'
        ]);
        return response()->json([
            'msg'=>'product created successfully'
        ],201);
        
    }

    public function update(Request $request,$id){
        $product=Product::find($id);
        if($product!==null){
            $validator=Validator::make($request->all(),[
                'name'=>'required|string|max:255',
                'desc'=>'required|string',
            'quantity'=>'required|numeric',
            'price'=>'required|numeric',
            'image'=>'image|mimes:png,jpg,jpeg'
            ]);

            if($validator->fails()){
                return response()->json([
                    'errors'=>$validator->errors()
                ],404);
            }
            if($request->has('image')){
                Storage::delete($product->image);
                $image=Storage::putFile('products',$request->image);
            }else{
                $image=$product->image;
            }
            $product->update([
                'name'=>$request->name,
                 'desc'=>$request->desc,
            'price'=>$request->price,
            'quantity'=>$request->quantity,
            'image'=>$image,
            'category_id'=>3,
            'status'=>'featured'
            ]);
            return response()->json([
                'msg'=>'product updated successfully',
                'product'=> new ProductResource($product)
            ],301);


        }else{
            return response()->json([
                'msg'=>'product not found'
            ],404);
        }

    }
    public function delete($id){
        $product=Product::find($id);
        if($product!==null){
            Storage::delete($product->image);
            $product->delete();
            return response()->json([
                'msg'=>'product deleted successfully'
            ],301);
        }else{
            return response()->json([
                'msg'=>'product not found'
            ],404);
        }
    }
}

