<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\category;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Validation\Rule;

class CategoryController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:read_categories', only: ['index']),
            new Middleware('permission:create_categories', only: ['create', 'store']),
            new Middleware('permission:update_categories', only: ['edit', 'update']),
            new Middleware('permission:delete_categories', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->search)
        {
            $categories = Category::where('name','like','%'.$request->search.'%')->paginate(10);
        }else {
            $categories = Category::paginate(10);
        }

        return view('dashboard.categories.index',compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $input = $request->validate([ 'name' => ['required','string','min:3','max:100',Rule::unique('categories')]]);

        Category::create($input);

        return to_route('dashboard.categories.index')
            ->with('success', __('site.added_successfully'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(category $category)
    {
        return view('dashboard.categories.edit',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, category $category)
    {
        $input = $request->validate([ 'name' => ['required','string','min:3','max:100',Rule::unique('categories')->ignore($category->id)]]);

        $category->update($input);

        return to_route('dashboard.categories.index')
            ->with('success', __('site.updated_successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(category $category)
    {
        $category->delete();

        return to_route('dashboard.categories.index')
            ->with('success', __('site.deleted_successfully'));
    }
}
