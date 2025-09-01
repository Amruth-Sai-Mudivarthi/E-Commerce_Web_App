<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductList;

class ProductController extends Controller
{
    public function index(){
        $products = ProductList::all();
        return view('productlists.back.index',compact('products'));
    }
    public function create(){
    return view('productlists.back.create');
    }


    public function show(ProductList $product)
    {
        return view('productlists.back.show', compact('product'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'required|string',
            'quantity' => 'required|integer',
        ]);
    
        $imagePath = $request->file('image')->storeAs('image', $request->file('image')->getClientOriginalName(), 'public');
    
        ProductList::create([
            'image' => $request->file('image')->getClientOriginalName(),
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'quantity' => $request->quantity,
        ]);
    
        return redirect()->route('productlist.index')->with('success', 'Product created successfully.');
    }

    public function edit(ProductList $product)
    {
        return view('productlists.back.edit', compact('product'));
    }

    public function update(Request $request, ProductList $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'required|string',
            'quantity' => 'required|integer',
        ]);

        if ($request->hasFile('image')) {
            $request->validate([
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            $imagePath = $request->file('image')->storeAs('image', $request->file('image')->getClientOriginalName(), 'public');
            $product->image = $request->file('image')->getClientOriginalName();
        }

        $product->name = $request->name;
        $product->price = $request->price;
        $product->description = $request->description;
        $product->quantity = $request->quantity;
        $product->save();

        return redirect()->route('productlist.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(ProductList $product)
    {
        $product->delete();
        return redirect()->route('productlist.index')->with('success', 'Product deleted successfully.');
    }

}

