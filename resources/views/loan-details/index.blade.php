<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="min-h-screen bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl shadow p-6 mb-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Loan Details</h1>
                <div class="flex space-x-3">
                    <a href="{{ route('loan-details.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition duration-200">
                        Add New Loan
                    </a>
                    <a href="{{ route('login.destroy') }}" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition duration-200"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                </div>
            </div>

            @if(session('error'))
                <div class="bg-red-50 text-red-500 text-sm px-4 py-3 rounded-lg mb-5">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="bg-green-50 text-green-500 text-sm px-4 py-3 rounded-lg mb-5">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Process EMI Button -->
            <div class="mb-6">
                <button id="processEmiBtn" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition duration-200">
                    Process EMI Data
                </button>
            </div>

            @if($loanDetails->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client ID</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Number of Payments</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">First Payment Date</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Payment Date</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Loan Amount</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($loanDetails as $loan)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $loan->client_id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $loan->number_of_payments }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $loan->first_payment_date ? $loan->first_payment_date->format('d M Y') : 'N/A' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $loan->last_payment_date ? $loan->last_payment_date->format('d M Y') : 'N/A' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">₹{{ number_format($loan->loan_amount) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                                        <a href="{{ route('loan-details.show', $loan->id) }}" class="text-indigo-600 hover:text-indigo-900">View</a>
                                        <a href="{{ route('loan-details.edit', $loan->id) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                                        <form method="POST" action="{{ route('loan-details.destroy', $loan->id) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this loan detail?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                {{-- <div class="mt-6">
                    {{ $loanDetails->links() }}
                </div> --}}
            @else
                <div class="text-center py-8">
                    <p class="text-gray-500">No loan details found.</p>
                    <a href="{{ route('loan-details.create') }}" class="mt-4 inline-block bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition duration-200">
                        Add New Loan
                    </a>
                </div>
            @endif
        </div>
    </div>

    <form id="logout-form" action="{{ route('login.destroy') }}" method="POST" class="hidden">
        @csrf
    </form>

    <div id="emiModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-6xl max-h-[90vh] overflow-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold text-gray-800">EMI Details</h2>
                    <button id="closeModalBtn" class="text-gray-500 hover:text-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div id="emiLoading" class="text-center py-8 hidden">
                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-indigo-600"></div>
                    <p class="mt-2 text-gray-600">Processing EMI data...</p>
                </div>

                <div id="emiResults" class="hidden">
                    <div id="emiTableContainer" class="overflow-x-auto">
                        <!-- EMI data will be loaded here -->
                    </div>
                </div>

                <div id="errorMessage" class="hidden bg-red-50 text-red-500 text-sm px-4 py-3 rounded-lg mt-4"></div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const processEmiBtn = document.getElementById('processEmiBtn');
            const emiModal = document.getElementById('emiModal');
            const closeModalBtn = document.getElementById('closeModalBtn');
            const emiLoading = document.getElementById('emiLoading');
            const emiResults = document.getElementById('emiResults');
            const emiTableContainer = document.getElementById('emiTableContainer');
            const errorMessage = document.getElementById('errorMessage');

            processEmiBtn.addEventListener('click', function() {
                emiModal.classList.remove('hidden');
                emiLoading.classList.remove('hidden');
                emiResults.classList.add('hidden');
                errorMessage.classList.add('hidden');

                fetch('{{ route("process-emi") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    emiLoading.classList.add('hidden');

                    if (data.error) {
                        errorMessage.textContent = data.error;
                        errorMessage.classList.remove('hidden');
                    } else {
                        setTimeout(() => {
                            loadEmiData();
                        }, 500);
                    }
                })
                .catch(error => {
                    emiLoading.classList.add('hidden');
                    errorMessage.textContent = 'An error occurred: ' + error.message;
                    errorMessage.classList.remove('hidden');
                });
            });

            closeModalBtn.addEventListener('click', function() {
                emiModal.classList.add('hidden');
            });

            emiModal.addEventListener('click', function(event) {
                if (event.target === emiModal) {
                    emiModal.classList.add('hidden');
                }
            });

            function loadEmiData() {
                emiLoading.classList.remove('hidden');
                errorMessage.classList.add('hidden');

                fetch('{{ route("emi-data") }}', {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    emiLoading.classList.add('hidden');

                    if (data.error) {
                        errorMessage.textContent = data.error;
                        errorMessage.classList.remove('hidden');
                        emiResults.classList.add('hidden');
                    } else {
                        emiResults.classList.remove('hidden');

                        const tableHtml = generateEmiTable(data.emiData, data.monthColumns);
                        emiTableContainer.innerHTML = tableHtml;
                    }
                })
                .catch(error => {
                    emiLoading.classList.add('hidden');
                    errorMessage.textContent = 'An error occurred while loading EMI data: ' + error.message;
                    errorMessage.classList.remove('hidden');
                });
            }

            function generateEmiTable(emiData, monthColumns) {
                if (emiData.length === 0) {
                    return `
                        <div class="text-center py-8">
                            <div class="inline-block bg-yellow-100 text-yellow-800 px-4 py-2 rounded-lg">
                                No EMI data available
                            </div>
                            <p class="mt-4 text-gray-600">Process EMI data to generate the EMI breakdown table.</p>
                        </div>
                    `;
                }

                let tableHeader = '<thead class="bg-gray-50"><tr><th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client ID</th>';
                monthColumns.forEach(month => {
                    const [year, monthAbbr] = month.split('_');
                    const formattedMonth = monthAbbr + ' ' + year;
                    tableHeader += `<th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">${formattedMonth}</th>`;
                });
                tableHeader += '<th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">EMI per Month</th>';
                tableHeader += '</tr></thead>';

                let tableBody = '<tbody class="bg-white divide-y divide-gray-200">';
                emiData.forEach(row => {
                    tableBody += '<tr>';
                    tableBody += `<td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">${row.clientid}</td>`;

                    let clientMonthlyEmi = 0;
                    monthColumns.forEach(month => {
                        const amount = parseFloat(row[month] || 0).toFixed(2);
                        if (clientMonthlyEmi === 0 && parseFloat(amount) > 0) {
                            clientMonthlyEmi = parseFloat(amount);
                        }
                        tableBody += `<td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">₹${amount}</td>`;
                    });

                    tableBody += `<td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 font-semibold">₹${clientMonthlyEmi.toFixed(2)}</td>`;
                    tableBody += '</tr>';
                });


                let totalAllEmis = 0;
                emiData.forEach(row => {
                    monthColumns.forEach(month => {
                        if (parseFloat(row[month]) > 0) {
                            totalAllEmis += parseFloat(row[month]);
                            return;
                        }
                    });
                });

                let totalOfUniqueEmis = 0;
                emiData.forEach(row => {
                    for (let month of monthColumns) {
                        if (parseFloat(row[month] || 0) > 0) {
                            totalOfUniqueEmis += parseFloat(row[month]);
                            break; // Only count once per client
                        }
                    }
                });

                tableBody += '</tr>';

                tableBody += '</tbody>';

                return `<table class="min-w-full divide-y divide-gray-200">${tableHeader}${tableBody}</table>`;
            }
        });
    </script>
</body>
</html>
