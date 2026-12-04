<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Sparepart;
use App\Models\StokLog;
use App\Models\User;
use Carbon\Carbon;

class TransaksiSeeder extends Seeder
{
    public function run(): void
    {
        $kasir = User::where('role', 'staf')->first();
        if (!$kasir) return;

        $spareparts = Sparepart::where('status', 'aktif')->get();
        if ($spareparts->count() < 2) return;

        // Buat 10 transaksi dalam 3 bulan terakhir
        for ($i = 1; $i <= 10; $i++) {
            $tanggal = Carbon::now()->subDays(rand(1, 90));
            $noTransaksi = 'TRX-' . $tanggal->format('Ymd') . '-' . str_pad($i, 3, '0', STR_PAD_LEFT);
            
            $part1 = $spareparts->random();
            $part2 = $spareparts->except($part1->id)->random();

            $qty1 = rand(1, 3);
            $qty2 = rand(1, 2);

            $subtotal1 = $part1->harga_jual * $qty1;
            $subtotal2 = $part2->harga_jual * $qty2;

            $totalHarga = $subtotal1 + $subtotal2;
            $diskon = rand(0, 1) ? 10000 : 0;
            $grandTotal = $totalHarga - $diskon;

            $transaksi = Transaksi::create([
                'no_transaksi' => $noTransaksi,
                'user_id' => $kasir->id,
                'tanggal' => $tanggal,
                'total_harga' => $totalHarga,
                'diskon' => $diskon,
                'grand_total' => $grandTotal,
                'metode_bayar' => rand(0, 1) ? 'tunai' : 'transfer',
                'status' => 'selesai',
                'catatan' => 'Transaksi dummy seeder',
                'created_at' => $tanggal,
                'updated_at' => $tanggal,
            ]);

            // Detail 1
            DetailTransaksi::create([
                'transaksi_id' => $transaksi->id,
                'sparepart_id' => $part1->id,
                'jumlah' => $qty1,
                'harga_satuan' => $part1->harga_jual,
                'subtotal' => $subtotal1,
            ]);

            // Detail 2
            DetailTransaksi::create([
                'transaksi_id' => $transaksi->id,
                'sparepart_id' => $part2->id,
                'jumlah' => $qty2,
                'harga_satuan' => $part2->harga_jual,
                'subtotal' => $subtotal2,
            ]);

            // Stok log (tidak perlu update stok karena ini dummy dan stok awal seeder sudah fix)
            StokLog::create([
                'sparepart_id' => $part1->id,
                'tipe' => 'keluar',
                'jumlah' => $qty1,
                'stok_sebelum' => $part1->stok + $qty1,
                'stok_sesudah' => $part1->stok,
                'keterangan' => 'Penjualan: ' . $noTransaksi,
                'user_id' => $kasir->id,
                'created_at' => $tanggal,
                'updated_at' => $tanggal,
            ]);

            StokLog::create([
                'sparepart_id' => $part2->id,
                'tipe' => 'keluar',
                'jumlah' => $qty2,
                'stok_sebelum' => $part2->stok + $qty2,
                'stok_sesudah' => $part2->stok,
                'keterangan' => 'Penjualan: ' . $noTransaksi,
                'user_id' => $kasir->id,
                'created_at' => $tanggal,
                'updated_at' => $tanggal,
            ]);
        }
    }
}
