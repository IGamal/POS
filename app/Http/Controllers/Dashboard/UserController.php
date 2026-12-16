<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\user;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:read_users', only: ['index']),
            new Middleware('permission:create_users', only: ['create', 'store']),
            new Middleware('permission:update_users', only: ['edit', 'update']),
            new Middleware('permission:delete_users', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->search)
        {
            $users = User::where('name','like','%'.$request->search.'%')->paginate(10);
        }else {
            $users = User::paginate(10);
        }

        return view('dashboard.users.index',compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();

        return view('dashboard.users.create',compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $input = $request->validate([
            'name' => ['string','required'],
            'email' => ['email','required',Rule::unique('users')],
            'password' => ['required','confirmed'],
            "image" => ["image","mimes:jpg,png,jpeg","max:3072"],
        ]);

        if (isset($input['image']))
        {
            $image = $input['image'];
            $imagePath = $image->store('users', 'public');
            $input['image'] = $imagePath;
        }

        $user = User::create($input);

        $user->syncRoles($request->role);

        return to_route('dashboard.users.index')->with('success', __(key:'site.added_successfully'));

        }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(user $user)
    {
        $roles = Role::all();

        return view('dashboard.users.edit',compact('user','roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, user $user)
    {
        $input = $request->validate([
            'name' => ['string','required'],
            'email' => ['email', 'required', Rule::unique('users')->ignore($user->id)],
            "image" => ["image","mimes:jpg,png,jpeg","max:3072"],
        ]);

        if (isset($input['image']))
        {
            if(isset($user->image)) { Storage::disk('public')->delete($user->getRawOriginal('image'));}

            $image = $input['image'];
            $imagePath = $image->store('users', 'public');
            $input['image'] = $imagePath;
        }

        $user->update($input);

        $user->syncRoles($request->role);

        return to_route('dashboard.users.index')->with('success', __(key:'site.updated_successfully'));

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(user $user)
    {
        Storage::disk('public')->delete($user->getRawOriginal('image')) ;

        $user->delete();

        return to_route('dashboard.users.index')->with('success', __(key:'site.deleted_successfully'));

    }
}
