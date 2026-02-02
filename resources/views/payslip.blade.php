<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payslip #{{ $salary->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body class="bg-gray-100 p-10 print:p-0 print:bg-white">
    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg overflow-hidden print:shadow-none">
        <div class="px-8 py-6 border-b border-gray-200">
            <h1 class="text-3xl font-bold text-gray-800">Slip Gaji</h1>
            <p class="text-gray-500">Periode: {{ $salary->payment_date->format('F Y') }}</p>
        </div>

        <div class="px-8 py-6">
            <div class="grid grid-cols-2 gap-4 mb-8">
                <div>
                    <p class="text-sm text-gray-500 font-bold uppercase">Karyawan</p>
                    <p class="text-lg font-semibold">{{ $salary->employee->name }}</p>
                    <p class="text-gray-600">{{ $salary->employee->position }}</p>
                    <p class="text-gray-600">{{ $salary->employee->department->name }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500 font-bold uppercase">Status</p>
                    <span class="inline-block px-3 py-1 text-sm font-semibold rounded-full
                        {{ $salary->status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ ucfirst($salary->status) }}
                    </span>
                    <p class="mt-2 text-sm text-gray-500">Tanggal: {{ $salary->payment_date->format('d M Y') }}</p>
                </div>
            </div>

            <table class="w-full mb-8">
                <thead>
                    <tr class="border-b border-gray-300">
                        <th class="text-left py-2">Deskripsi</th>
                        <th class="text-right py-2">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="py-2">Gaji Pokok</td>
                        <td class="text-right py-2">Rp {{ number_format($salary->basic_salary, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="py-2">Tunjangan</td>
                        <td class="text-right py-2 text-green-600">+ Rp {{ number_format($salary->allowances, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="py-2">Potongan</td>
                        <td class="text-right py-2 text-red-600">- Rp {{ number_format($salary->deductions, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-gray-800 font-bold text-lg">
                        <td class="py-4">Total Diterima</td>
                        <td class="text-right py-4">Rp {{ number_format($salary->total, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>

            <div class="text-center mt-10">
                <p class="text-sm text-gray-500">Ini adalah dokumen yang dihasilkan komputer dan tidak memerlukan tanda tangan.</p>
            </div>
        </div>

        <div class="bg-gray-50 px-8 py-4 border-t border-gray-200 text-right no-print">
            <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Cetak PDF
            </button>
        </div>
    </div>
</body>
</html>
