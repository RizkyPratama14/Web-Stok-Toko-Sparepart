<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #dc2626; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { margin: 0; color: #dc2626; font-size: 24px; }
        .header p { margin: 5px 0 0 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f8f9fa; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .summary { float: right; width: 300px; }
        .summary table { border: none; }
        .summary th, .summary td { border: none; padding: 5px; }
        .summary th { text-align: right; }
        .summary .total { font-size: 16px; font-weight: bold; color: #dc2626; border-top: 2px solid #ddd; }
        .clear { clear: both; }
    </style>
</head>
<body>
    <div class="header">
        <h1>TAMA TECH PARTS</h1>
        <p>Jl. By Pass KM 21, Kota Padang</p>
        <p>Telp: +62 831 8240 3001 | Email: info@tamatech.com</p>
    </div>

    <h2 class="text-center">LAPORAN PENJUALAN</h2>
    <p class="text-center" style="margin-bottom: 20px;">Periode: {{ \Carbon\Carbon::parse($dari)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d F Y') }}</p>

    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="20%">No. Transaksi</th>
                <th width="15%">Tanggal</th>
                <th width="20%">Kasir</th>
                <th width="15%" class="text-center">Jml Item</th>
                <th width="25%" class="text-right">Grand Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksis as $index => $trx)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $trx->no_transaksi }}</td>
                <td>{{ \Carbon\Carbon::parse($trx->tanggal)->format('d/m/Y') }}</td>
                <td>{{ $trx->user->name }}</td>
                <td class="text-center">{{ $trx->detailTransaksis->sum('jumlah') }}</td>
                <td class="text-right">Rp {{ number_format($trx->grand_total, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada transaksi pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <table>
            <tr>
                <th>Total Transaksi:</th>
                <td class="text-right">{{ $totalTransaksi }}</td>
            </tr>
            <tr>
                <th>Total Item Terjual:</th>
                <td class="text-right">{{ $totalItem }}</td>
            </tr>
            <tr class="total">
                <th>Total Pendapatan:</th>
                <td class="text-right">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>
    <div class="clear"></div>

    <div style="margin-top: 50px; text-align: right; float: right; width: 200px;">
        <p>Jakarta, {{ \Carbon\Carbon::now()->format('d F Y') }}</p>
        <p style="margin-top: 70px;">( ........................................ )</p>
        <p style="text-align: center;">Administrator</p>
    </div>
</body>
</html>
