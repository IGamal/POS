<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Client;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $orders = Order::when($request->search, function ($query) use ($request) {
            return $query->whereHas('client', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        })->latest()->paginate(10);


        return view('dashboard.orders.index',compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Client $client)
    {
        $categories = Category::all();
        $products = Product::all();
        $orders = $client->orders()->latest()->paginate(5);

        return view('dashboard.clients.orders.create',compact('categories','products','client','orders'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request,Client $client)
    {
        $input = $request->validate([
            'products' => ['required','array'],
        ]);

        $order = $client->orders()->create();

        $order->products()->attach($request->products);

        $total_price = 0;

        foreach ($request->products as $id => $quantity) {

            $product = Product::findOrFail($id);
            $total_price += $product->sale_price * $quantity['quantity'];

            $product->update([
                'stock' => $product->stock - $quantity['quantity'],
            ]);

        }

        $order->update(['total_price' => $total_price]);

        return to_route('dashboard.orders.index')->with('success',__('site.added.successfully'));
    }
    /**
     * Display the specified resource.
     */
    public function show(Client $client, Order $order)
    {
        $products = $order->products;

        return view('dashboard.orders._products', compact('order', 'products'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client,Order $order)
    {
        $categories = Category::all();
        $orders = $client->orders()->latest()->paginate(5);
        return view('dashboard.clients.orders.edit',compact('order','orders','client','categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,Client $client, Order $order)
    {
        $input = $request->validate([
            'products' => ['required','array'],
        ]);

        foreach ($order->products as $product)
        {
            $product->update(['stock' => $product->stock + $product->pivot->quantity ]);
        }

        $order->delete();

        $order = $client->orders()->create();

        $order->products()->attach($request->products);

        $total_price = 0;

        foreach ($request->products as $id => $quantity) {

            $product = Product::findOrFail($id);
            $total_price += $product->sale_price * $quantity['quantity'];

            $product->update([
                'stock' => $product->stock - $quantity['quantity'],
            ]);

        }

        $order->update(['total_price' => $total_price]);

        return to_route('dashboard.orders.index')->with('success',__('site.updated.successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client,Order $order)
    {
        foreach ($order->products as $product)
        {
            $product->update(['stock' => $product->stock + $product->pivot->quantity ]);
        }

        $order->delete();

        return to_route('dashboard.orders.index')
            ->with('success', __('site.deleted_successfully'));

    }
}
