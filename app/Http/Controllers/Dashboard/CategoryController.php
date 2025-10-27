<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public function category()
    {
        $data = Category::paginate();
        // dd($categories);
        return Inertia::render('Dashboard/Category/Category', ['data' => $data]);
    }

    public function categoryCreate(Request $request)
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
            $data->update(
                [
                    'title' => $request->title,
                    'slug' => $request->slug
                ]
            );
        }
        return Inertia::render('Dashboard/Category/UpdateCategory', ['data' => $data]);
    }
    public function deleteCategory($id)
    {
        $delete = Category::findOrFail($id);
        $delete->delete();
    }
}
