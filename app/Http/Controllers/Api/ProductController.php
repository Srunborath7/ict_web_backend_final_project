<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Traits\ApiResponseTrait;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class ProductController extends Controller
{
    use ApiResponseTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $product = Product::with(['category'])->get();
        return $this->successResponse($product->load('category'),"Get all product successfully!",200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => "required | string",
            'qty' => 'required | integer | min: 0',
            'price' => 'required | numeric | min: 0',
            'status' => 'required | boolean',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        // if ($request->hasFile('image')) {
        //     $validated['image'] = $request->file('image')->store('products', 'public');
        // }
        if ($request->hasFile("image")) {
            $upload = Cloudinary::uploadApi()->upload(
                $request->file("image")->getRealPath(),
                ["folder" => "products"] // ✅ separate folder
            );

            $validated["image_url"] = $upload['secure_url'];
            $validated["image_public_id"] = $upload['public_id'];
        }
        $product = Product::create($validated);
        return $this->successResponse($product->load('category'),"Create success",201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::find($id);
        if (!$product){
            return $this->notFoundResponse("Product not found!");
        }
        $validated = $request->validate([
            'name' => "required | string",
            'qty' => 'required | integer | min: 0',
            'price' => 'required | numeric | min: 0',
            'status' => 'required | boolean',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        // if ($request->hasFile('image')) {
        //     if ($product->image && Storage::disk('public')->exists($product->image)) {
        //         Storage::disk('public')->delete($product->image);
        //     }
        //     $validated['image'] = $request->file('image')->store('products', 'public');
        // }
        if ($request->hasFile("image")) {
            // 🔥 Delete old image
            if ($product->image_public_id) {
                Cloudinary::uploadApi()->destroy($product->image_public_id);
            }
            // Upload new image
            $upload = Cloudinary::uploadApi()->upload(
                $request->file("image")->getRealPath(),
                ["folder" => "products"]
            );
            $validated["image_url"] = $upload['secure_url'];
            $validated["image_public_id"] = $upload['public_id'];
        }
        $product->update($validated);
        return $this->successResponse($product->load("category"),"Update product success",200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::find($id);
        if (!$product){
            return $this->notFoundResponse("Product not found!");
        }
        // if ($product->image && Storage::disk('public')->exists($product->image)) {
        //     Storage::disk('public')->delete($product->image);
        // }
        if ($product->image_public_id) {
            Cloudinary::uploadApi()->destroy($product->image_public_id);
        }

        $product->delete();
        return $this->successResponse("Delete success!");

    }
}
