<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
<<<<<<< HEAD
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
=======
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
use Illuminate\Support\Facades\Redirect;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
<<<<<<< HEAD
        $users = User::orderByRaw("FIELD(role, 'admin', 'author', 'viewer')")->orderBy('created_at', 'desc')->paginate(10);
        return view('users.index', ['users' => $users]);
=======
        $users = User::all();

        return view('users.index', [
            'users' => $users
        ]);
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
<<<<<<< HEAD
        return view('users.create');
=======
        return view('users.register');
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        User::create($request->all());
<<<<<<< HEAD
        return redirect()->route('admin.users.index')->with('success', 'Người dùng đã được tạo');
=======

>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
<<<<<<< HEAD
//        return view('users.show', ['user' => $user]);
=======
        //
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
<<<<<<< HEAD
        return view('users.edit', ['user' => $user]);
=======
        //
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
<<<<<<< HEAD
        $user->update($request->all());
        return redirect()->route('admin.users.index')->with('success', 'Người dùng đã được cập nhật');
=======
        //
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
<<<<<<< HEAD
        return redirect()->route('admin.users.index')->with('success', 'Người dùng đã được xóa');
    }

    public function adminsLogin() {
        return view('admins.login');
    }

    public function adminsLoginProcess (Request $request) {
        if(Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();
            if($user->role == 'admin' || $user->role == 'author' ) {
                $request->session()->regenerate();
                return Redirect::route('admin.categories.index');
            } else {
                return Redirect::back();
            }
        }
=======

        return Redirect::route('users.index');
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }
}
