<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public function category(Request $request)
    {
        if ($request->isMethoD('POST')) {
        }

        return Inertia::render('Dashboard/Category/Create');
    }
    public function crear(StoreRequest $request)
    {
        // dd($request->all());
        if ($request->isMethod('POST')) {

            Category::create([
                'title' => $request->title,
                'slug' => $request->slug,
            ]);
            return redirect()->route('category');
        }
    }
}
