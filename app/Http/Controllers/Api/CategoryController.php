<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    use ApiResponseTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $category = Category::latest();

        if($request->filled('status')){
            $category->where('status', $request->string('status')->toString());
        }

        if($request->filled('search')){
            $search = $request->string('search')->toString();
            $category->where('name','like',"%{$search}%");
        }

        $get_category = $category->get();
        return response()->json([
            'data' => $get_category,
            'message' => 'Category created successfully',
        ],201);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateCategoryRequest $request)
    {
        $validated = $request->validated();
        $category = Category::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'status' => $validated['status']
        ]);

        return $this->successResponse($category,"Create Category Successfully!",201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = Category::find($id);

        if(!$category){
            return $this->notFoundResponse("Category Not Found!");
        }

        return $this->successResponse($category,"Get Category successfully!");
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, string $id)
    {
        $category = Category::find($id);

        if(!$category){
            return $this->notFoundResponse("Category Not Found!");
        }
        $validated = $request->validated();
        $category->update($validated);
        return $this->successResponse($category,"Update category successfully!",200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::find($id);

        if(!$category){
            return $this->notFoundResponse("Category Not Found!");
        }

        $category->delete();
        return $this->successResponse(null,"Delete Category Successfully!");
    }
}
