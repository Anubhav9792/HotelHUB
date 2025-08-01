@extends('vendor.user.layouts.vertical', ['title' => 'Bank Details'])

@section('content')
<style>
    .text-white {
    --bs-text-opacity: 1;
    color: rgb(189 43 43) !important;
}
</style>
<script src="//unpkg.com/alpinejs" defer></script>

<div x-data="{ loading: false, success: false }" class="max-w-3xl mx-auto p-6 mt-8 bg-white shadow-xl rounded-2xl border border-gray-200">

    <h2 class="text-3xl font-bold text-gray-800 mb-6">🏦 Bank Details</h2>


    <template x-if="success">
        <div class="flex items-start justify-between bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-6 relative">
            <span>✅ Bank details updated successfully!</span>
            <button @click="success = false" class="text-green-700 hover:text-green-900 text-xl font-bold leading-none ml-4">&times;</button>
        </div>
    </template>

    <form
        @submit.prevent="loading = true; success = false; $el.submit();"
        method="POST"
        action="{{ route('vendor.settings.payment.update') }}"
    >
        @csrf

        <div class="grid grid-cols-1 gap-6">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Holder Name</label>
                <input
                    type="text"
                    name="account_holder_name"
                    value="{{ old('account_holder_name', $vendor->account_holder_name) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"
                    required
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                <input
                    type="text"
                    name="bank_name"
                    value="{{ old('bank_name', $vendor->bank_name) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"
                    required
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input
                    type="text"
                    name="account_number"
                    value="{{ old('account_number', $vendor->account_number) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"
                    required
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">IFSC Code</label>
                <input
                    type="text"
                    name="ifsc_code"
                    value="{{ old('ifsc_code', $vendor->ifsc_code) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"
                    required
                >
            </div>
        </div>

        <div class="mt-8">
            <button
                type="submit"
                class="inline-flex items-center bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2 rounded-lg shadow-sm transition duration-300 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                x-bind:disabled="loading"
            >

                <svg
                    x-show="loading"
                    class="animate-spin h-5 w-5 mr-2 text-white"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 24 24"
                >
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
                <span x-text="loading ? 'Saving...' : 'Save Bank Details'"></span>
            </button>
        </div>
    </form>
</div>
@endsection
