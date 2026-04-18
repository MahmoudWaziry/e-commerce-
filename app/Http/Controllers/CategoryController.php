<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
     
    public function all(){
        $categories=Category::paginate(3);
            return view('admin.categories.categories',['categories'=>$categories]);
        
    }
    public function addCategoryForm(){
        return view('admin.categories.addCategory');
    }
    public function storeCategory(Request $request){
        $data=$request->validate([
            'name'=>'required|string|max:20',
            'desc'=>'required|string|max:200',
            'image'=>'image|mimes:jpg,png,jpeg',
        ]);

        if($request->image){
           $data['image']= Storage::putFile('categories',$request->image);
        }else{
            $data['image']=null;
        }
        Category::create($data);
        return redirect('categories')->with('success','category added successfully');
    }
    public function show($id){
        $category=Category::findOrFail($id);
        return view('admin.categories.categoryShow',['category'=>$category]);
    }
    public function editCategoryForm($id){
        $category=Category::findOrFail($id);
        return view('admin.categories.editCategory',['category'=>$category]);

    }
    public function updateCategory(Request $request,$id){
        $category=Category::findOrFail($id);
        $data=$request->validate([
         'name'=>'required|string|max:20',
         'desc'=>'required|string|max:50',
         'image'=>'image|mimes:png,jpg,jif,jpeg'
        ]);
        if($request->has('image')){
            
            $data['image']=Storage::putFile('categories',$request->image);
            Storage::delete($category->image);
        }else{
            $data['image']=$category->image;
        }
        $category->update($data);
        return redirect()->route('showCategory',$id)->with('success','category updated successfully');
    }
     public function reset(){
        return redirect('categoryAddForm')->withInput([]);
    }
    public function deleteCategory($id){
        $category=Category::findOrFail($id);
        if($category->image){
            Storage::delete($category->image);
        }
        $category->delete();
        return redirect('categories')->with('success','category deleted successfully');
    }
}

