<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payslip - {{ $employee->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body class="bg-gray-50 p-10 print:bg-white print:p-0">
    <div class="max-w-2xl mx-auto bg-white p-8 shadow-lg rounded-lg border border-gray-200 print:shadow-none print:border-none print:max-w-none">
        <div class="flex justify-between items-center mb-8 border-b pb-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Slip Gaji</h1>
                <p class="text-gray-500">{{ $salary->payment_date->format('F Y') }}</p>
            </div>
            <div class="text-right">
                <h2 class="text-xl font-bold text-gray-800">{{ config('app.name') }}</h2>
                <p class="text-sm text-gray-500">Confidential</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6 mb-8">
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Karyawan</h3>
                <p class="text-lg font-medium text-gray-900">{{ $employee->name }}</p>
                <p class="text-gray-600">{{ $employee->email }}</p>
                <p class="text-gray-600">{{ $employee->position }}</p>
                <p class="text-gray-600">{{ $employee->department->name }}</p>
            </div>
            <div class="text-right">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Detail Pembayaran</h3>
                <p class="text-gray-600">Tanggal: {{ $salary->payment_date->format('d M Y') }}</p>
                <p class="text-gray-600">Status: <span class="capitalize {{ $salary->status === 'paid' ? 'text-green-600 font-bold' : 'text-yellow-600' }}">{{ $salary->status }}</span></p>
                <p class="text-gray-600">Tipe: <span class="capitalize">{{ $salary->type }}</span></p>
            </div>
        </div>

        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Rincian Gaji</h3>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">Gaji Pokok</span>
                    <span class="font-medium text-gray-900">IDR {{ number_format($salary->basic_salary, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Tunjangan (Allowances)</span>
                    <span class="font-medium text-green-600">+ IDR {{ number_format($salary->allowances, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Potongan (Deductions)</span>
                    <span class="font-medium text-red-600">- IDR {{ number_format($salary->deductions, 2) }}</span>
                </div>
            </div>
            <div class="border-t mt-4 pt-4 flex justify-between items-center">
                <span class="text-lg font-bold text-gray-800">Total Diterima</span>
                <span class="text-2xl font-bold text-gray-900">IDR {{ number_format($salary->total, 2) }}</span>
            </div>
        </div>

        <div class="mt-12 text-center no-print">
            <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-150 ease-in-out">
                Cetak Slip Gaji
            </button>
        </div>
    </div>
</body>
</html>
