<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function list(){

    // dd(request('searchKey'));

        $categories = Category::when(request("searchKey"), function($query){
                                    // $query->where("name", request("searchKey"));
                                    $query->where("name","like" ,"%".request("searchKey")."%");
                                })
                                ->orderByDesc('created_at')->paginate(5);

            $categoryCount = $categories->toArray();
            $categoryCount = count($categoryCount['data']);

        return view("admin.category.list",compact("categories","categoryCount"));
    }

    public function create(Request $request){

        $this->validationCheck($request) ;

        Category::create(['name' => $request->categoryName]);

        return back()->with('success','created sucessfully');
    }

    public function delete($id){
        Category::destroy($id);

        return back();

    }

    public function edit($id){
        $category = Category::find($id);

        return view('admin.category.edit',compact('category'));
    }

    public function update(Request $request, $id){
        $request['id'] = $id;
        $this->validationCheck($request) ;

        Category::where('id',$id)->update(
            [
                'name'=> $request->categoryName,
            ]);

            return to_route('category#list')->with('updateSuccess','Updated sucessfully');
    }

    private function validationCheck($request){
        $request ->validate([
            "categoryName" => "required|min:3|max:30|unique:categories,name,".$request->id,
        ]);

    }
}
