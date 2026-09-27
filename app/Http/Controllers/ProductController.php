<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Image;
use App\Models\Cat;

// use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;
class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */    
    public function index()
    {
        $products = Product::with(['cat', 'images'])->get();
        return view('dashboard.pages.products.view', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cats = Cat::all();
        return view('dashboard.pages.products.add', compact('cats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        $product = Product::create($request->except('img', '_token' ));
        $product_id = $product->id;
        foreach($request->file('img') as $key=>$img){
            $img_name = $img->store('products', 'public');
            Image::create([
                'img' => $img_name,
                'product_id' => $product_id
            ]);
        }

        return to_route('product.index');
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $cats = Cat::all();
        return view('dashboard.pages.products.edit', compact('product', 'cats'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, Product $product)
    {
        if($request->hasFile('img')){
            $product->update($request->except('img', '_method', '_token' ));

           Image::deleteFiles($product->id);
            Image::where('product_id', $product->id)->delete();
            
            foreach($request->file('img') as $key=>$img){

                $img_name = $img->store('products', 'public');
                Image::create([
                    'img' => $img_name,
                    'product_id' => $product->id
                ]);
            }
        }else{
            $product->update($request->except('_method', '_token' ));
        }

        return to_route('product.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        Image::deleteFiles($product->id);
        $product->delete();
        return to_route('product.index');
    }
}
