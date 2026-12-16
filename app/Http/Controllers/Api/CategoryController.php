<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return CategoryResource::collection(Category::with('users.role')->get())
            ->additional(['meta' => 'Categories mostrades correctament']);
    }

    public function show(Category $category)
    {
        return (new CategoryResource($category->load('users.role')))
            ->additional(['meta' => 'Categoria mostrada correctament']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category' => 'required|string|max:255',
            'email' => 'required|email|exists:users,email',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high',
        ]);
        $category = Category::firstOrCreate(['name' => $data['category']]);
        $category->users()->attach(User::where('email', $data['email'])->value('id'), [
            'description' => $data['description'],
            'priority' => $data['priority'],
        ]);

        return (new CategoryResource($category->load('users.role')))
            ->additional(['meta' => 'Incidència creada correctament'])
            ->response()->setStatusCode(201);
    }
}
