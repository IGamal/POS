<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Validation\Rule;

class ClientController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:read_clients', only: ['index']),
            new Middleware('permission:create_clients', only: ['create', 'store']),
            new Middleware('permission:update_clients', only: ['edit', 'update']),
            new Middleware('permission:delete_clients', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->search)
        {
            $clients = Client::where('name','like','%'.$request->search.'%')->paginate(10);
        }else {
            $clients = Client::paginate(10);
        }

        return view('dashboard.clients.index',compact('clients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.clients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $input = $request->validate([
            'name' => ['string','required'],
            'phone'   => ['required', 'array','min:1'],
            'phone.0' => ['required'],
            'phone.*' => [
                'distinct',
                function ($attribute, $value, $fail) {
                    $val = trim($value);

                    if (!empty($val)) {
                        $exists = Client::where('phone', 'like', '%"' . $val . '"%')
                            ->orWhereJsonContains('phone', $val)
                            ->exists();

                        if ($exists) {
                            $fail(__('site.phone_already_exists', ['phone' => $val]));
                        }
                    }
                },
            ],
            'address' => ['required'],
        ]);

        $input['phone'] = array_filter($request->phone);

        Client::create($input);

        return to_route('dashboard.clients.index')->with('success', __(key:'site.added_successfully'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(client $client)
    {
        return view('dashboard.clients.edit',compact('client'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, client $client)
    {
        $input = $request->validate([
            'name' => ['string','required'],
            'phone'   => ['required', 'array','min:1'],
            'phone.0' => ['required'],
            'phone.*' => [
                'distinct',
                function ($attribute, $value, $fail) use ($client) {
                    $val = trim($value);

                    if (!empty($val)) {
                        $exists = Client::where('id', '!=', $client->id)
                            ->where(function ($query) use ($val) {
                                $query->where('phone', 'like', '%"' . $val . '"%')
                                    ->orWhereJsonContains('phone', $val);
                            })->exists();

                        if ($exists) {
                            $fail(__('site.phone_already_exists', ['phone' => $val]));
                        }
                    }
                },
            ],
            'address' => ['required'],
        ]);

        $input['phone'] = array_filter($request->phone);

        $client->update($input);

        return to_route('dashboard.clients.index')->with('success', __(key:'site.updated_successfully'));

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(client $client)
    {
        $client->delete();

        return to_route('dashboard.clients.index')->with('success', __(key:'site.deleted_successfully'));

    }
}
