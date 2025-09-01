<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductList;

class ProductController extends Controller
{
    //
    public function index(){
        $products=ProductList::all();
       return view("productlists.front.index",compact("products"));
    }
}
