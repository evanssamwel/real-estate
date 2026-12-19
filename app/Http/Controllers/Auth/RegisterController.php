<?php

namespace App\Http\Controllers\Auth;

use App\User;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    use RegistersUsers;

    /**
     * Redirect newly registered users directly to their role dashboard.
     *
     * @return string
     */
    protected function redirectTo()
    {
        if (Auth::check() && Auth::user()->role) {
            if (Auth::user()->role->id == 1) {
                return route('admin.dashboard');
            }
            if (Auth::user()->role->id == 2) {
                return route('agent.dashboard');
            }
            return route('user.dashboard');
        }

        return route('home');
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);
    }

    /**
     * Create a new user instance after a valid registration with a guaranteed unique username.
     *
     * @param  array  $data
     * @return \App\User
     */
    protected function create(array $data)
    {
        $base = str_slug(strtok(trim($data['name']), ' ')) ?: 'member';
        $username = $base;
        $counter = 2;
        while (User::where('username', $username)->exists()) {
            $username = $base . '-' . $counter;
            $counter++;
        }

        $roleid = isset($data['agent']) ? 2 : 3;

        return User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'username' => $username,
            'role_id'  => $roleid,
        ]);
    }
}
