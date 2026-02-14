<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Loan Detail</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="min-h-screen bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl shadow p-6 mb-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Edit Loan Detail</h1>
                <a href="{{ route('loan-details.index') }}" class="text-indigo-600 hover:text-indigo-900">Back to List</a>
            </div>

            @if(session('error'))
                <div class="bg-red-50 text-red-500 text-sm px-4 py-3 rounded-lg mb-5">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('loan-details.update', $loanDetail->id) }}">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="client_id" class="block text-sm font-medium text-gray-700 mb-1">Client ID</label>
                        <input type="number" name="client_id" id="client_id" value="{{ old('client_id', $loanDetail->client_id) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        @error('client_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="number_of_payments" class="block text-sm font-medium text-gray-700 mb-1">Number of Payments</label>
                        <input type="number" name="number_of_payments" id="number_of_payments" value="{{ old('number_of_payments', $loanDetail->number_of_payments) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        @error('number_of_payments')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="first_payment_date" class="block text-sm font-medium text-gray-700 mb-1">First Payment Date</label>
                        <input type="date" name="first_payment_date" id="first_payment_date" value="{{ old('first_payment_date', $loanDetail->first_payment_date ? $loanDetail->first_payment_date->format('Y-m-d') : '') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        @error('first_payment_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="last_payment_date" class="block text-sm font-medium text-gray-700 mb-1">Last Payment Date</label>
                        <input type="date" name="last_payment_date" id="last_payment_date" value="{{ old('last_payment_date', $loanDetail->last_payment_date ? $loanDetail->last_payment_date->format('Y-m-d') : '') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        @error('last_payment_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="loan_amount" class="block text-sm font-medium text-gray-700 mb-1">Loan Amount</label>
                        <input type="number" step="0.01" name="loan_amount" id="loan_amount" value="{{ old('loan_amount', $loanDetail->loan_amount) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        @error('loan_amount')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition duration-200">
                        Update Loan Detail
                    </button>
                    <a href="{{ route('loan-details.index') }}" class="ml-2 bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition duration-200">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>