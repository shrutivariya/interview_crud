<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Exception;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $products = Product::all();
        return view('dashbord', compact('products', 'user'));
    }
    public function addProduct()
    {
        return view('add-product');
    }
    public function storeProduct(Request $request)
    {
        try {
             $user = auth()->user();
            if(!$user)
            {
                return response()->json([
                    'status' => 'error',
                    'message' => 'not valid user'
                ], 401);
            }
            $validated = $request->validate([
                'name' => 'required|string',
                'price' => 'required|numeric',
                'stock' => 'required|integer',
                'description' => 'nullable|string',
                'colors' => 'nullable|array',
                'colors.*' => 'string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
            ]);
            // if(isset($validated['colors']))
            // {
            //     $validated['colors'] = json_encode($validated['colors']);
            // }
            if($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('products', 'public');
                $validated['image'] = $imagePath;
            }
            $product = Product::create($validated);
            return response()->json([
                'status' => 'success',
                'message' => 'Product created successfully',
                'data' => $product
            ], 200);
        }
        catch(Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
       
    }
    public function editProduct($id)
    {
        $product = Product::find($id);
        if(!$product)
        {
            return response()->json([
                'status' => 'error',
                'message' => "product not found"
            ]);
        }
        return view('editProduct', compact('product'));
    }
    public function updateProduct(Request $request, $id)
    {
        try{
            $product = Product::find($id);
            if(!$product)
            {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Not found'
                ]);
            }
            $validate = $request->validate([
                'name' => 'required|string',
                'price' => 'required|numeric',
                'stock' => 'required|integer',
                'description' => 'nullable|string',
                'colors' => 'nullable|array',
                'colors.*' => 'string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
            ]);

            // if($request->hasFile('image'))
            // {
            //     $imagePath = $request->file('image')->store('products', 'public');
            //     $validate['image'] = $imagePath;
            // }
            
            if($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('products', 'public');
                $validated['image'] = $imagePath;
            }

            $product->update($validate);
            return response()->json([
                'status' => 'success',
                'message' => 'Updated sucess',
                'data' => $product
            ], 200);
        }
        catch(Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }        
    }
    public function deleteProduct($id)
    {
        try{
            $product = Product::find($id);
             if(!$product)
            {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Not found'
                ], 404);
            }
            $product->delete();
            return redirect()->route('dashboard');
        }
        catch(Exception $e){
            return response()->json([
                    'status' => 'error',
                    'message' => $e->getMessage()
                ], 500);
        }
    }
}
