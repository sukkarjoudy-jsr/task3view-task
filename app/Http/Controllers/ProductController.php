<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
  public function index(){
        $products = Product::query()->get();
        return $products;
    }
    public function store( StoreProductRequest $request ){
        $products = Product::query()->create($request->validated());
    return $products;
    }
    public function create(){

    }
    
}
