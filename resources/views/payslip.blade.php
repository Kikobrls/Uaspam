<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payslip #{{ $salary->id }} - {{ $salary->employee->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
            body { -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body class="bg-gray-100 p-8 print:bg-white print:p-0">

    <div class="max-w-2xl mx-auto bg-white p-8 shadow-lg print:shadow-none print:w-full">
        <div class="flex justify-between items-center mb-8 border-b pb-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">PAYSLIP</h1>
                <p class="text-gray-500">ID: #{{ $salary->id }}</p>
            </div>
            <div class="text-right">
                <h2 class="text-xl font-bold">{{ config('app.name') }}</h2>
                <p class="text-gray-600">{{ $salary->payment_date->format('F Y') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-8 mb-8">
            <div>
                <h3 class="font-bold text-gray-700 uppercase text-xs mb-2">Employee Details</h3>
                <p class="font-bold">{{ $salary->employee->name }}</p>
                <p class="text-gray-600">{{ $salary->employee->position }}</p>
                <p class="text-gray-600">{{ $salary->employee->department->name ?? 'N/A' }}</p>
            </div>
            <div class="text-right">
                <h3 class="font-bold text-gray-700 uppercase text-xs mb-2">Payment Details</h3>
                <p>Date: {{ $salary->payment_date->format('d M Y') }}</p>
                <p>Status: <span class="capitalize px-2 py-1 rounded text-xs {{ $salary->status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">{{ $salary->status }}</span></p>
            </div>
        </div>

        <table class="w-full mb-8">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="text-left py-2 px-2">Description</th>
                    <th class="text-right py-2 px-2">Amount (IDR)</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b border-gray-100">
                    <td class="py-2 px-2">Basic Salary</td>
                    <td class="text-right py-2 px-2">{{ number_format($salary->basic_salary, 2) }}</td>
                </tr>
                <tr class="border-b border-gray-100">
                    <td class="py-2 px-2">Allowances</td>
                    <td class="text-right py-2 px-2 text-green-600">+ {{ number_format($salary->allowances, 2) }}</td>
                </tr>
                <tr class="border-b border-gray-100">
                    <td class="py-2 px-2">Deductions</td>
                    <td class="text-right py-2 px-2 text-red-600">- {{ number_format($salary->deductions, 2) }}</td>
                </tr>
            </tbody>
            <tfoot>
                <tr class="font-bold text-lg border-t-2 border-gray-300">
                    <td class="py-4 px-2">Total Net Pay</td>
                    <td class="text-right py-4 px-2">{{ number_format($salary->total, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="text-center text-gray-500 text-sm mt-12 print:hidden">
            <button onclick="window.print()" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">Print Payslip</button>
        </div>
    </div>

</body>
</html>
