<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - {{ $salary->employee->name }}</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; border: 1px solid #ccc; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        .row { display: flex; justify-content: space-between; margin-bottom: 10px; }
        .label { font-weight: bold; }
        .total { border-top: 2px solid #333; padding-top: 10px; font-size: 1.2em; font-weight: bold; }
        @media print {
            body { padding: 0; }
            .container { border: none; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>SLIP GAJI</h1>
            <p>Periode: {{ $salary->payment_date->format('F Y') }}</p>
        </div>

        <div class="row">
            <span class="label">Nama Karyawan:</span>
            <span>{{ $salary->employee->name }}</span>
        </div>
        <div class="row">
            <span class="label">Jabatan:</span>
            <span>{{ $salary->employee->position }}</span>
        </div>
        <div class="row">
            <span class="label">Departemen:</span>
            <span>{{ $salary->employee->department->name ?? '-' }}</span>
        </div>

        <hr>

        <div class="row">
            <span class="label">Gaji Pokok:</span>
            <span>Rp {{ number_format($salary->basic_salary, 0, ',', '.') }}</span>
        </div>
        <div class="row">
            <span class="label">Tunjangan:</span>
            <span>Rp {{ number_format($salary->allowances, 0, ',', '.') }}</span>
        </div>
        <div class="row">
            <span class="label">Potongan:</span>
            <span>(Rp {{ number_format($salary->deductions, 0, ',', '.') }})</span>
        </div>

        <div class="row total">
            <span class="label">Total Diterima:</span>
            <span>Rp {{ number_format($salary->total, 0, ',', '.') }}</span>
        </div>

        <div style="margin-top: 50px; text-align: right;">
            <p>Dicetak pada: {{ now()->format('d M Y') }}</p>
            <br><br><br>
            <p>(Admin Keuangan)</p>
        </div>
    </div>
    <script>
        window.onload = function() { window.print(); }
    </script>
</body>
</html>
