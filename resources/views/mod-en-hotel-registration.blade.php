@extends('layouts.default')

@section('content')


    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f6f6f6;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        .left {
            flex: 1;
            background: url('/images/hotel-bg.jpg') no-repeat center center;
            background-size: cover;
            border-top-left-radius: 20px;
            border-bottom-left-radius: 20px;
        }

        .right {
            flex: 1;
            background-color: #a03800;
            padding: 60px 40px;
            color: white;
            border-top-right-radius: 20px;
            border-bottom-right-radius: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        h2 {
            margin-bottom: 10px;
            font-size: 32px;
        }

        form {
            width: 100%;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px 14px;
            margin-bottom: 20px;
            border-radius: 6px;
            border: none;
            font-size: 15px;
        }

        .form-row {
            display: flex;
            gap: 20px;
        }

        .form-row > div {
            flex: 1;
        }

        button {
            padding: 12px 24px;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            background-color: #fff;
            color: #a03800;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #f3f3f3;
        }

        @media(max-width: 768px) {
            .container {
                flex-direction: column;
            }

            .left, .right {
                border-radius: 0;
            }

            .right {
                padding: 40px 20px;
            }
        }
    </style>
   <div class="container">
    <div class="left"></div>

    <div class="right">
        <h2>Vendor Registration</h2>
        <form action="{{ route('vendor.register.submit') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <label for="property_name">Hotel/Property Name</label>
            <input type="text" name="property_name" required>

            <label for="owner_name">Owner/Manager Name</label>
            <input type="text" name="owner_name" required>

            <div class="form-row">
                <div>
                    <label for="phone">Phone</label>
                    <input type="tel" name="phone" required>
                </div>
                <div>
                    <label for="email">Email</label>
                    <input type="email" name="email" required>
                </div>
            </div>

            <label for="property_type">Property Type</label>
            <select name="property_type" required>
                <option value="">Select</option>
                <option value="hotel">Hotel</option>
                <option value="guest_house">Guest House</option>
                <option value="resort">Resort</option>
                <option value="apartment">Service Apartment</option>
            </select>

            <label for="room_count">Total Rooms</label>
            <input type="number" name="room_count" min="1" required>

            <label for="address">Address</label>
            <textarea name="address" rows="2" required></textarea>

            <div class="form-row">
                <div><label>City</label><input type="text" name="city" required></div>
                <div><label>State</label><input type="text" name="state" required></div>
                <div><label>Pincode</label><input type="text" name="pincode" required></div>
            </div>

            <div class="form-row">
                <div><label>PAN Number</label><input type="text" name="pan_number"></div>
                <div><label>GST Number</label><input type="text" name="gst_number"></div>
            </div>

            <label>Bank Account Holder</label>
            <input type="text" name="account_holder">

            <div class="form-row">
                <div><label>Bank Name</label><input type="text" name="bank_name"></div>
                <div><label>Account Number</label><input type="text" name="account_number"></div>
            </div>

            <label>IFSC Code</label>
            <input type="text" name="ifsc_code">

            <label>Property Images</label>
            <input type="file" name="property_images[]" multiple>

            <label>PAN Card</label>
            <input type="file" name="pan_card">

            <label>GST Certificate</label>
            <input type="file" name="gst_certificate">

            <div>
                <input type="checkbox" name="terms" required> I agree to terms & conditions
            </div>

            <button type="submit">Submit</button>
        </form>
    </div>
</div>

@endsection
