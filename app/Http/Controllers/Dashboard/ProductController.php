<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:read_products', only: ['index']),
            new Middleware('permission:create_products', only: ['create', 'store']),
            new Middleware('permission:update_products', only: ['edit', 'update']),
            new Middleware('permission:delete_products', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categories = Category::all();

        $products = Product::when($request->search,function ($query) use ($request) {
            return $query->where('name', 'like', '%' . $request->search . '%');
        })->when($request->category_id,function ($query) use ($request) {
            return $query->where('category_id',$request->category_id);
        })->latest()->paginate(10);

        return view('dashboard.products.index', compact(['products','categories']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();

        return view('dashboard.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $input = $request->validate([
            'category_id' => ["required", Rule::exists(Category::class, 'id')],
            'name' => ['string', 'required', Rule::unique('products')],
            'description' => ['required','string'],
            'purchase_price' => ['required'],
            'sale_price' => ['required'],
            'stock' => ['required'],
            "image" => ['required',"image", "mimes:jpg,png,jpeg", "max:3072"],
        ]);

        if (isset($input['image'])) {
            $image = $input['image'];
            $imagePath = $image->store('products', 'public');
            $input['image'] = $imagePath;
        }

       Product::create($input);

        return to_route('dashboard.products.index')->with('success', __(key: 'site.added_successfully'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(product $product)
    {
        $categories = Category::all();

        return view('dashboard.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, product $product)
    {
        $input = $request->validate([
            'category_id' => ["required", Rule::exists(Category::class, 'id')],
            'name' => ['string', 'required', Rule::unique('products')->ignore($product->id)],
            'description' => ['required','string'],
            'purchase_price' => ['required'],
            'sale_price' => ['required'],
            'stock' => ['required'],
            "image" => ["image", "mimes:jpg,png,jpeg", "max:3072"],
        ]);

        if (isset($input['image'])) {
            if (isset($product->image)) {
                Storage::disk('public')->delete($product->getRawOriginal('image'));
            }

            $image = $input['image'];
            $imagePath = $image->store('products', 'public');
            $input['image'] = $imagePath;
        }

        $product->update($input);

        return to_route('dashboard.products.index')->with('success', __(key: 'site.updated_successfully'));

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(product $product)
    {
        Storage::disk('public')->delete($product->getRawOriginal('image'));

        $product->delete();

        return to_route('dashboard.products.index')->with('success', __(key: 'site.deleted_successfully'));


    }
}
