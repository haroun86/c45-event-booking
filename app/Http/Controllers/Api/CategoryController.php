<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequst;
use App\Http\Requests\UpdateCategoryRequst;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Resources\CategoryResource;
class CategoryController extends Controller
{
    //! view all categories
    public function index()
    {
        return CategoryResource::collection(Category::paginate(2));
    }

    //! create category
    public function store(StoreCategoryRequst $request)
    {
        $data = $request->validated();

        $category = Category::create($data);
        return new CategoryResource($category);
    }

    //! view single category
    public function show(Category $category)
    {
        return new CategoryResource($category);
    }
    
    //! update category
    public function update(UpdateCategoryRequst $request, Category $category)
    {
        $category->update($request->validated());
        return new CategoryResource($category);
    }

    //! delete category
    public function destroy(Category $category)
    {
        $category->delete();
        return response()->json(['message' => 'Category deleted successfully'], 200);
    }
}
