<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function list(){
        $products = Product::orderByDesc('created_at')->paginate(5);

        return view('admin.product.list',compact('products'));
    }

    public function createPage(){
        $categories = Category::select('id','name')->get();
        return view('admin.product.create',compact('categories'));
    }

    public function create(Request $request){
        $this->productValidation($request,"create");

        $data = $this->getProductData($request);

        $imageName = uniqid()."_". $request->file('image') ->getClientOriginalName();
        $request->image->move(public_path('productImg/'),$imageName);

        $data['image'] = $imageName;

        Product::create($data);

        return back()->with('success',['created successfully']);


    }

    public function delete($id) {

        $deleteImg = Product::find($id);
        $deleteImg = $deleteImg['image'];

        if(file_exists(public_path('productImg/'.$deleteImg))){
            unlink(public_path('productImg/'.$deleteImg));
        }
        Product::destroy($id);

        return to_route("product#list");
    }

    public function edit($id) {
        $categories = Category::select('id','name')->get();
        $products = Product::find($id);

        return view('admin.product.edit',compact('products','categories'));
    }

    public function update(Request $request,$id) {
        $request['id'] = $id;

        $this->productValidation($request,"update");
        $updateData = $this->getProductData($request);

        if($request->hasFile('image')){
            $oldImage = $request->oldImage;

            if(file_exists(public_path('productImg/'.$oldImage))){
                unlink(public_path('productImg/'.$oldImage));
            }

            $newImg = uniqid()."_". $request->file('image') ->getClientOriginalName();
            $request->image->move(public_path('productImg/'),$newImg);

            $updateData['image'] = $newImg;

        }



        Product::find($id)->update($updateData);

        return to_route('product#list');
    }

    public function detail($id) {
        $categories = Category::select('id','name')->get();
        $products = Product::find($id);

        return view('admin.product.detail',compact('categories','products'));

    }



    // get Product Data
    private function getProductData($request){
        return [
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'category_id' => $request->categoryId,
            'stock' => $request->stock
        ];
    }


    // Validation Check
    private function productValidation($request,$action){
        $rules =[

            'name' =>['required','min:3','max:100'],
            'price' =>['required','integer'],
            'description' =>['required','min:10',],
            'categoryId' =>['required'],
            'stock' =>['required','integer'],

        ];

        $rules['image'] = $action == "create" ? 'required' : '';

        $request->validate($rules);
    }
}
