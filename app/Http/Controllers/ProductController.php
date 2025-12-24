<?php

namespace App\Http\Controllers;

use App\Http\Requests\Category\StoreCategoryRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function store(StoreCategoryRequest $request,Category $category){
        $product=$category->products()->create($request->validated());

        return $this->success($product,'product created successfully');
    }
    public function showProductDetails(Product $product){

        $categoryName=$product->category()->pluck('name')->first();
        $data=$product;
        $data['category']=$categoryName;

        return $this->success($data,'product retrived successfully');
    }

}
