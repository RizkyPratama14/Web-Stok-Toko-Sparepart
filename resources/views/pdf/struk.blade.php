<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran #{{ $transaksi->no_transaksi }}</title>
    <style>
        body { font-family: 'Times New Roman', Courier, monospace; font-size: 12px; color: #000; margin: 0; padding: 10px; width: 300px; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        hr { border: 0; border-top: 1px dashed #000; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; padding: 2px 0; }
        .item-name { margin-bottom: 2px; }
    </style>
</head>
<body>
    <div class="text-center">
        <h2 style="margin: 0;">TAMA TECH PARTS</h2>
        <p style="margin: 5px 0;">Jl. By Pass KM 21, Kota Padang<br>Telp: +62 831 8240 3001</p>
    </div>
    <hr>
    <table>
        <tr>
            <td>No</td>
            <td>: {{ $transaksi->no_transaksi }}</td>
        </tr>
        <tr>
            <td>Tgl</td>
            <td>: {{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td>: {{ substr(optional($transaksi->user)->name ?? 'Sistem', 0, 15) }}</td>
        </tr>
    </table>
    <hr>
    <table>
        @foreach($transaksi->detailTransaksis as $detail)
        <tr>
            <td colspan="3" class="item-name">{{ $detail->sparepart->nama_part }}</td>
        </tr>
        <tr>
            <td width="20%">{{ $detail->jumlah }}x</td>
            <td width="40%">{{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
            <td width="40%" class="text-right">{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>
    <hr>
    <table>
        <tr>
            <td>Total</td>
            <td class="text-right">{{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
        </tr>
        @if($transaksi->diskon > 0)
        <tr>
            <td>Diskon</td>
            <td class="text-right">-{{ number_format($transaksi->diskon, 0, ',', '.') }}</td>
        </tr>
        @endif
        <tr>
            <td class="fw-bold" style="font-size: 14px;">Grand Total</td>
            <td class="fw-bold text-right" style="font-size: 14px;">{{ number_format($transaksi->grand_total, 0, ',', '.') }}</td>
        </tr>
    </table>
    <hr>
    <div class="text-center">
        <p style="margin: 5px 0;">Metode: {{ strtoupper($transaksi->metode_bayar) }}</p>
        <p style="margin-top: 15px;">Terima Kasih<br>Barang yang sudah dibeli<br>tidak dapat ditukar/dikembalikan</p>
    </div>
</body>
</html>
