<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;
use App\Models\VendorUser;

class SettingController extends Controller
{
    public function index()
    {
        $user = Auth::guard('vendor')->user();
        return view('vendor.settings.profile', compact('user'));
    }

    // Update Profile and Password
    public function update(Request $request)
    {
        $user = Auth::guard('vendor')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:15',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|required_with:current_password|confirmed|min:6',
        ]);

        $user->name = $request->name;
        $user->phone = $request->phone;

        if ($request->hasFile('profile_image')) {
            $filename = time() . '.' . $request->profile_image->extension();
            $request->profile_image->storeAs('public/profile', $filename);
            $user->profile_image = $filename;
        }

        $passwordUpdated = false;
        if ($request->filled('current_password') && Hash::check($request->current_password, $user->password)) {
            $user->password = Hash::make($request->new_password);
            $passwordUpdated = true;
        } elseif ($request->filled('new_password')) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->save();

        $msg = $passwordUpdated ? 'Profile & Password updated successfully.' : 'Profile updated successfully.';
        return back()->with('success', $msg);
    }

    public function notifications()
    {
        $vendor = Auth::guard('vendor')->user();

        $notifications = Notification::where('vendor_id', $vendor->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('vendor.settings.notifications', compact('vendor', 'notifications'));
    }
    public function updateNotifications(Request $request)
    {
        $vendor = Auth::guard('vendor')->user();

        $vendor->email_notifications = $request->has('email_notifications');
        $vendor->sms_notifications = $request->has('sms_notifications');
        $vendor->save();

        return back()->with('success', true);
    }

    public function markAsRead($id)
    {
        $notification = Notification::where('id', $id)
            ->where('vendor_id', Auth::guard('vendor')->id())
            ->firstOrFail();

        $notification->is_read = true;
        $notification->save();

        return redirect()->back()->with('success', 'Notification marked as read.');
    }
    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->each(function ($notification) {
            $notification->markAsRead();
        });

        return redirect()->back()->with('success', 'All notifications marked as read.');
    }

    public function bank()
    {
        $vendor = Auth::guard('vendor')->user();
        return view('vendor.settings.payment', compact('vendor'));
    }

    // Update Bank Details
    public function updateBank(Request $request)
    {
        $vendor = Auth::guard('vendor')->user();

        $request->validate([
            'account_holder' => 'required|string|max:255',
            'account_number' => 'required|string|max:50',
            'ifsc_code' => 'required|string|max:20',
            'bank_name' => 'required|string|max:255',
        ]);

        $vendor->account_holder = $request->account_holder;
        $vendor->account_number = $request->account_number;
        $vendor->ifsc_code = $request->ifsc_code;
        $vendor->bank_name = $request->bank_name;
        $vendor->save();

        return back()->with('success', 'Bank details updated.');
    }
}
