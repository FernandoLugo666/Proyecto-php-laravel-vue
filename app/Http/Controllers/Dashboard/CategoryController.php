<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return Inertia::render('Dashboard/Category/Index', ['categories' => $categories]);
    }

    public function category(Request $request)
    {
        if ($request->isMethod('POST')) {
        }
        return Inertia::render('Dashboard/Category/Create');
    }

    public function crear(StoreRequest $request)
    {
        if ($request->isMethod('POST')) {
            Category::create([
                'title' => $request->title,
                'slug' => $request->slug,
            ]);
            return redirect()->route('category');
        }
    }

    public function updateCategory(StoreRequest $request, $id)
    {
        $data = Category::findOrFail($id);
        if ($request->isMethod('PUT')) {
            // dd($request->all());

            $data->update(
                [
                    'title' => $request->title,
                    'slug' => $request->slug
                ]
            );
        }
        return Inertia::render('Dashboard/Category/UpdateCategory', ['data' => $data]);
    }
}
