<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - {{ $salary->employee->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body class="bg-gray-100 p-10 print:bg-white print:p-0">
    <div class="max-w-2xl mx-auto bg-white p-8 shadow-lg print:shadow-none">
        <div class="text-center mb-8 border-b pb-4">
            <h1 class="text-2xl font-bold uppercase">Slip Gaji</h1>
            <p class="text-gray-600">Periode: {{ $salary->payment_date->format('F Y') }}</p>
        </div>

        <div class="mb-8">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Nama Karyawan</p>
                    <p class="font-semibold">{{ $salary->employee->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Jabatan</p>
                    <p class="font-semibold">{{ $salary->employee->position }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Departemen</p>
                    <p class="font-semibold">{{ $salary->employee->department->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Tanggal Pembayaran</p>
                    <p class="font-semibold">{{ $salary->payment_date->format('d F Y') }}</p>
                </div>
            </div>
        </div>

        <div class="border-t border-b py-4 mb-4">
            <h3 class="font-bold mb-4">Rincian</h3>
            <div class="flex justify-between mb-2">
                <span>Gaji Pokok</span>
                <span>Rp {{ number_format($salary->basic_salary, 2, ',', '.') }}</span>
            </div>
            <div class="flex justify-between mb-2 text-green-600">
                <span>Tunjangan</span>
                <span>+ Rp {{ number_format($salary->allowances, 2, ',', '.') }}</span>
            </div>
            <div class="flex justify-between mb-2 text-red-600">
                <span>Potongan</span>
                <span>- Rp {{ number_format($salary->deductions, 2, ',', '.') }}</span>
            </div>
        </div>

        <div class="flex justify-between text-xl font-bold border-t pt-4">
            <span>Total Diterima</span>
            <span>Rp {{ number_format($salary->total, 2, ',', '.') }}</span>
        </div>

        <div class="mt-12 text-center text-sm text-gray-500 no-print">
            <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700">Print Slip</button>
        </div>
    </div>
</body>
</html>
