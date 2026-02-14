<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan Detail - {{ $loanDetail->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl shadow p-6 mb-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Loan Detail #{{ $loanDetail->id }}</h1>
                <div class="flex space-x-4">
                    <a href="{{ route('loan-details.index') }}" class="text-sm text-indigo-500 hover:underline">← Back to Loans</a>
                    <a href="{{ route('login.destroy') }}" class="text-sm text-red-500 hover:underline"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="border border-gray-200 rounded-lg p-4">
                    <h2 class="text-lg font-semibold text-gray-700 mb-3">Basic Information</h2>

                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-500">Client ID</p>
                            <p class="font-medium">{{ $loanDetail->client_id }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Number of Payments</p>
                            <p class="font-medium">{{ $loanDetail->number_of_payments }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Loan Amount</p>
                            <p class="font-medium">₹{{ number_format($loanDetail->loan_amount) }}</p>
                        </div>
                    </div>
                </div>

                <div class="border border-gray-200 rounded-lg p-4">
                    <h2 class="text-lg font-semibold text-gray-700 mb-3">Payment Schedule</h2>

                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-500">First Payment Date</p>
                            <p class="font-medium">{{ $loanDetail->first_payment_date ? $loanDetail->first_payment_date->format('d M Y') : 'N/A' }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Last Payment Date</p>
                            <p class="font-medium">{{ $loanDetail->last_payment_date ? $loanDetail->last_payment_date->format('d M Y') : 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex space-x-3">
                <a href="{{ route('loan-details.edit', $loanDetail->id) }}" class="inline-block bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg transition">
                    Edit
                </a>
                <form method="POST" action="{{ route('loan-details.destroy', $loanDetail->id) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this loan detail?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-4 rounded-lg transition">
                        Delete
                    </button>
                </form>
                <a href="{{ route('loan-details.index') }}" class="inline-block bg-indigo-500 hover:bg-indigo-600 text-white font-medium py-2 px-4 rounded-lg transition">
                    Back to Loan List
                </a>
            </div>
        </div>
    </div>

    <form id="logout-form" action="{{ route('login.destroy') }}" method="POST" class="hidden">
        @csrf
    </form>
</body>
</html>
