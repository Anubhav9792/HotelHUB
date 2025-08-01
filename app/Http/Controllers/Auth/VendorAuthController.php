<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\VendorUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class VendorAuthController extends Controller
{
    public function showRegister()
    {
        return view('vendor.user.auth.register');
    }

    public function register(Request $request)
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

        return redirect()->route('vendor.user.dashboards.index')->with('success', 'Registration successful!');
    }


    public function showLogin()
    {
        // dd("admin hai ", auth()->user());
        return view('vendor.user.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);

        $vendor = VendorUser::where('email', $request->login)
            ->orWhere('phone', $request->login)
            ->first();

        if ($vendor && Hash::check($request->password, $vendor->password)) {
            Auth::guard('vendor')->login($vendor);
            return redirect()->route('vendor.user.dashboards.index');
        } else {
              return back()->withErrors(['login' => 'Invalid email/phone or password']);
        }
        // $credentials = $request->only('login', 'password');
        // $admin = User::whereEmail($request->login)->first();
        // // dd($admin);
        // if($admin && Auth::guard('web')->attempt(['email'=> $request->login, 'password' => $request->password ])) {
        //     // dd("admin hai ", auth()->user()->login_type, auth()->user());
        //     // Auth::guard('web')->login($admin);
        //     return redirect()->route('vendor.user.dashboards.index');
        // }


    }

    public function logout()
    {
        Auth::guard('vendor')->logout();
        return redirect()->route('auth.vendor.login')->with('success', 'Logged out successfully.');
    }
}
