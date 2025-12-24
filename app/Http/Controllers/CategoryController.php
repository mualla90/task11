<?php

namespace App\Http\Controllers;

use App\Http\Requests\Category\StoreCategoryRequest;
use Illuminate\Http\Request;
use App\Models\Category;
class CategoryController extends Controller
{
    public function store(StoreCategoryRequest $request){
        $category=$request->validated();
        Category::query()->create($category);
        return $this->success($category,'categeory created successfully');
    }
    public function show(Category $category){
        $products=$category->load('products');
        return $this->success($products,'products retrived successfully');
    }
    public function destroy(Category $category){

        if($category->products()->exists()){
            return $this->error('cant deleted category because it has related products');
        }
        $category->delete();
        return response()->json([
            'message'=>'category deleted successfully',
        ]);
    }
}
