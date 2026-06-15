<?php

namespace App\Http\Controllers;
use App\Models\product;
use Illuminate\Http\Request;

class ProductWebController extends Controller
{
     public function index(){
        $products =Product::query()->get();
        return view('products.index' , compact('products'));
    }
    public function create(){
        return view( 'products.create');
    }
 public function store(Request $request){
         $products = Product::query()->create( $request->all());
        return redirect()->route('products.index');
     }
}