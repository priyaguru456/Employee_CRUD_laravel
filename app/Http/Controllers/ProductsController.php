<?php

namespace App\Http\Controllers;

use App\Models\products;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = products::orderBy("created_at","desc")->get();
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name'=>'required',
            'sku'=>'required|unique:products,sku',
            'price'=>'required|numeric',
            'image'=>'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status'=>'required|in:active,inactive',
        ]);
        if($validator->fails()){
            return redirect(route('products.create'))->withErrors($validator)->withInput();
        }
        $product = new products();
        $product->name = $request->name;
        $product->sku = $request->sku;
        $product->price = $request->price;
        $product->status = $request->status;
        $product->save();

        if($request->hasFile('image')){
            $image = $request->file('image');
            $imageName = time().'.'.$request->image->getClientOriginalExtension();
            $request->image->move(public_path('uploads/products'),$imageName);
            $product->image = $imageName;
            $product->save();
        }

        return redirect(route('products.index'))->with('success','Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(products $products)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(products $products)
    {
        return view('products.edit', compact('products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, products $products)
    {
        $validator = Validator::make($request->all(),[
            'name'=>'required',
            'sku'=>'required|unique:products,sku,'.$products->id,
            'price'=>'required|numeric',
            'image'=>'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status'=>'required|in:active,inactive',
        ]);
        if($validator->fails()){
            return redirect(route('products.edit', $products->id))->withErrors($validator)->withInput();
        }

        $products->name = $request->name;
        $products->sku = $request->sku;
        $products->price = $request->price;
        $products->status = $request->status;
        $products->save();

        if($request->hasFile('image')){
            $image = $request->file('image');
            $imageName = time().'.'.$request->image->getClientOriginalExtension();
            $request->image->move(public_path('uploads/products'),$imageName);
            $products->image = $imageName;
            $products->save();
        }

        return redirect(route('products.index'))->with('success','Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(products $products)
    {
        if($products->image){
            @unlink(public_path('uploads/products/'.$products->image));
        }
        $products->delete();
        return redirect(route('products.index'))->with('success','Product deleted successfully.');
    }
}