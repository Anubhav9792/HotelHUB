<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VendorController extends Controller
{
    public function showForm()
    {
        return view('vendor.register');
    }

    public function submitForm(Request $request)
    {
        $request->validate([
            'property_name' => 'required|string',
            'owner_name' => 'required|string',
            'phone' => 'required|digits:10',
            'email' => 'required|email',
            'property_type' => 'required',
            'room_count' => 'required|integer|min:1',
            'address' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'pincode' => 'required|string',
            'terms' => 'accepted',
            'property_images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'pan_card' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'gst_certificate' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);


        $propertyImages = [];
        if ($request->hasFile('property_images')) {
            foreach ($request->file('property_images') as $image) {
                $propertyImages[] = $image->store('vendor/property_images', 'public');
            }
        }

        $panCardPath = $request->hasFile('pan_card') ? $request->file('pan_card')->store('vendor/pan_card', 'public') : null;
        $gstPath = $request->hasFile('gst_certificate') ? $request->file('gst_certificate')->store('vendor/gst_cert', 'public') : null;

        Vendor::create([
            'property_name' => $request->property_name,
            'owner_name' => $request->owner_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'property_type' => $request->property_type,
            'room_count' => $request->room_count,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'pincode' => $request->pincode,
            'pan_number' => $request->pan_number,
            'gst_number' => $request->gst_number,
            'account_holder' => $request->account_holder,
            'bank_name' => $request->bank_name,
            'account_number' => $request->account_number,
            'ifsc_code' => $request->ifsc_code,
            'property_images' => $propertyImages,
            'pan_card' => $panCardPath,
            'gst_certificate' => $gstPath,
        ]);

        return back()->with('success', 'Vendor registration submitted successfully!');
    }
}
