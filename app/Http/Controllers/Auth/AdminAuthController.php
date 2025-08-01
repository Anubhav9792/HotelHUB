<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\VendorUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AdminAuthController extends Controller

{

    public function showLogin()
    {
        return view('vendor.user.auth.login');
    }


    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);

        $login = $request->login;
        $password = $request->password;

        $vendor = VendorUser::where('email', $login)
            ->orWhere('phone', $login)
            ->first();

        if ($vendor && Hash::check($password, $vendor->password)) {

            if (property_exists($vendor, 'is_approved') && !$vendor->is_approved) {
                return back()->withErrors(['login' => 'Your vendor account is pending admin approval.']);
            }

            Auth::guard('vendor')->login($vendor);
            return redirect()->route('dashboard')->with('success', 'Vendor logged in successfully.');
        }


        $admin = User::where('email', $login)->first();

        if ($admin && Hash::check($password, $admin->password)) {
            if ($admin->user_type === 'admin') {
                Auth::login($admin);
                return redirect()->route('dashboard')->with('success', 'Admin logged in successfully.');
            }

        }

        return back()->withErrors(['login' => 'Invalid credentials.']);
    }


    public function showRegister()
    {
        return view('vendor.user.auth.register');
    }

    public function registerVendor(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:vendor_users,email',
            'phone'    => 'required|digits:10|unique:vendor_users,phone',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $vendor = VendorUser::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),

        ]);

        Auth::guard('vendor')->login($vendor);

        return redirect()->route('dashboard')->with('success', 'Vendor registered successfully.');
    }

    public function logout(Request $request)
    {
        if (Auth::guard('vendor')->check()) {
            Auth::guard('vendor')->logout();
        }
        if (Auth::check()) {
            Auth::logout();
        }

        return redirect()->route('vendor.login')->with('success', 'Logged out successfully.');
    }
}
