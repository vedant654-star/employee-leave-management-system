<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function  showRegisterForm()
    {
        $roles = Role::all();
        return view('auth.register', compact('roles'));
    }

    public function register(Request $request)
{
    $data = $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'password' => 'required|confirmed',
        'role_id' => 'required|exists:roles,id'
    ]);

    // Hash the password before creating the user
    $data['password'] = bcrypt($data['password']);

    // Create the user
    $user = User::create($data);

    if ($user) {
        return redirect()->route('login');
    }
}

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials =  $request->validate([
             'email' => 'required|email',
             'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            return redirect()->route('dashboard');
        }
    }

    public function dashboardPage()
    {
        $user = Auth::user();

        // Fetch the role name directly using the role_id from the users table
        $role = Role::find($user->role_id);
        $roleName = $role ? $role->name : '';

        if (strcasecmp($roleName, 'Admin') === 0) {
            return redirect('/admin/dashboard');
        } elseif (strcasecmp($roleName, 'Manager') === 0) {
            return redirect('/manager/dashboard');
        } elseif (strcasecmp($roleName, 'Employee') === 0) {
            return redirect('/employee/dashboard');
        }

        // Fallback if no valid role is matched
        return redirect('/');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }


}
