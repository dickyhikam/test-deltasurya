<!DOCTYPE html>
<html>

<head>
    <title>Resi Pembayaran</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 1px dashed #ccc;
            padding-bottom: 10px;
        }

        .header h2 {
            margin: 0;
            color: #000;
        }

        .info-table {
            width: 100%;
            margin-bottom: 15px;
        }

        .info-table td {
            padding: 2px 0;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .items-table th {
            border-bottom: 1px solid #000;
            text-align: left;
            padding: 5px 0;
        }

        .items-table td {
            padding: 5px 0;
            border-bottom: 1px solid #eee;
        }

        .total-section {
            text-align: right;
            margin-top: 10px;
            font-size: 14px;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 10px;
            color: #777;
        }

        .badge-paid {
            border: 1px solid #28a745;
            color: #28a745;
            padding: 5px 10px;
            border-radius: 5px;
            text-transform: uppercase;
            font-weight: bold;
            display: inline-block;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>KLINIK DELTA SURYA</h2>
        <p>Jl. Pahlawan No. 123, Sidoarjo</p>
        <p>Telp: (031) 8961278</p>
    </div>

    <table class="info-table">
        <tr>
            <td width="100">No. Resep</td>
            <td>: #RSP-{{ $examination->id }}</td>
            <td width="80" align="right">Tanggal</td>
            <td align="right">: {{ $examination->updated_at->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td>Pasien</td>
            <td>: <strong>{{ $examination->patient_name }}</strong></td>
            <td align="right">Dokter</td>
            <td align="right">: {{ $examination->user->name ?? '-' }}</td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>Nama Obat</th>
                <th align="center">Qty</th>
                <th align="right">Harga</th>
                <th align="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($examination->prescriptionDetails as $detail)
            <tr>
                <td>{{ $detail->medicine->name ?? 'Obat Dihapus' }}</td>
                <td align="center">{{ $detail->quantity }}</td>
                <td align="right">{{ number_format($detail->price_at_time, 0, ',', '.') }}</td>
                <td align="right">{{ number_format($detail->quantity * $detail->price_at_time, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-section">
        <h3>TOTAL: Rp {{ number_format($total, 0, ',', '.') }}</h3>
        <div class="badge-paid">LUNAS</div>
    </div>

    <div class="footer">
        <p>Terima kasih atas kepercayaan Anda.</p>
        <p>Semoga Lekas Sembuh.</p>
        <p><i>Dicetak oleh: {{ auth()->user()->name }} pada {{ now()->format('d/m/Y H:i') }}</i></p>
    </div>
</body>

</html>