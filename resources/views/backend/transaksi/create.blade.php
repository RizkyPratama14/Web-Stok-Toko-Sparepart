@extends('backend.layouts.main')

@section('title', 'Point of Sale')
@section('page-title', 'Point of Sale (POS)')

@section('content')
<form action="{{ route('backend.transaksi.store') }}" method="POST" id="formTransaksi">
    @csrf
    
    <div class="row g-4">
        {{-- Area Kiri: Pilihan Produk & Keranjang --}}
        <div class="col-lg-8">
            <div class="card table-card mb-4 h-100">
                <div class="card-header-custom bg-light">
                    <h5 class="mb-0"><i class="bi bi-cart-fill text-primary me-2"></i> Keranjang Belanja</h5>
                </div>
                
                <div class="card-body p-4">
                    {{-- Form Tambah Produk --}}
                    <div class="row g-2 mb-4 align-items-end">
                        <div class="col-md-7">
                            <label class="form-label fw-semibold small">Pilih Produk</label>
                            <select id="selectProduk" class="form-select">
                                <option value="">-- Pilih Sparepart --</option>
                                @foreach($spareparts as $part)
                                    <option value="{{ $part->id }}" 
                                            data-nama="{{ $part->nama_part }}" 
                                            data-kode="{{ $part->kode_part }}"
                                            data-harga="{{ $part->harga_jual }}"
                                            data-stok="{{ $part->stok }}">
                                        {{ $part->kode_part }} - {{ $part->nama_part }} (Stok: {{ $part->stok }} | Rp {{ number_format($part->harga_jual, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">Jumlah</label>
                            <input type="number" id="inputJumlah" class="form-control" value="1" min="1">
                        </div>
                        <div class="col-md-2">
                            <button type="button" id="btnTambah" class="btn btn-primary w-100">Tambah</button>
                        </div>
                    </div>

                    {{-- Tabel Keranjang --}}
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0" id="tabelKeranjang">
                            <thead class="bg-light">
                                <tr>
                                    <th>Produk</th>
                                    <th width="15%">Harga</th>
                                    <th width="15%">Jumlah</th>
                                    <th width="20%">Subtotal</th>
                                    <th width="10%" class="text-center"><i class="bi bi-trash"></i></th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Item akan ditambahkan di sini via JS --}}
                                <tr id="rowKosong">
                                    <td colspan="5" class="text-center text-muted py-4">Keranjang masih kosong</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Area Kanan: Ringkasan & Pembayaran --}}
        <div class="col-lg-4">
            <div class="card table-card">
                <div class="card-header-custom bg-dark text-white">
                    <h5 class="mb-0">Ringkasan Pembayaran</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small mb-1">No. Transaksi</label>
                        <input type="text" name="no_transaksi" class="form-control fw-bold" value="{{ $noTransaksi }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small mb-1">Kasir</label>
                        <input type="text" class="form-control bg-light" value="{{ auth()->user()->name }}" readonly>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total Harga</span>
                        <span class="fw-bold" id="textTotalHarga">Rp 0</span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small mb-1">Diskon (Rp)</label>
                        <input type="number" name="diskon" id="inputDiskon" class="form-control" value="0" min="0">
                    </div>

                    <div class="p-3 bg-primary bg-opacity-10 border border-primary rounded-3 mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-primary">GRAND TOTAL</span>
                            <span class="fw-bold fs-4 text-primary" id="textGrandTotal">Rp 0</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Metode Pembayaran <span class="text-danger">*</span></label>
                        <select name="metode_bayar" class="form-select" required>
                            <option value="tunai">Tunai / Cash</option>
                            <option value="transfer">Transfer Bank</option>
                            <option value="qris">QRIS</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Catatan</label>
                        <textarea name="catatan" class="form-control" rows="2" placeholder="Opsional"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold" id="btnSimpan" disabled>PROSES TRANSAKSI</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    let keranjang = [];
    
    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID').format(angka);
    }

    function renderKeranjang() {
        const tbody = document.querySelector('#tabelKeranjang tbody');
        tbody.innerHTML = '';
        
        let totalHarga = 0;

        if (keranjang.length === 0) {
            tbody.innerHTML = '<tr id="rowKosong"><td colspan="5" class="text-center text-muted py-4">Keranjang masih kosong</td></tr>';
            document.getElementById('btnSimpan').disabled = true;
        } else {
            document.getElementById('btnSimpan').disabled = false;
            keranjang.forEach((item, index) => {
                totalHarga += item.subtotal;
                
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>
                        <div class="fw-semibold">${item.nama}</div>
                        <small class="text-muted">${item.kode}</small>
                        <input type="hidden" name="items[${index}][sparepart_id]" value="${item.id}">
                        <input type="hidden" name="items[${index}][jumlah]" value="${item.jumlah}">
                    </td>
                    <td>Rp ${formatRupiah(item.harga)}</td>
                    <td>${item.jumlah}</td>
                    <td class="fw-bold">Rp ${formatRupiah(item.subtotal)}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-danger btn-hapus" data-index="${index}">
                            <i class="bi bi-x"></i>
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        // Update Total
        document.getElementById('textTotalHarga').textContent = 'Rp ' + formatRupiah(totalHarga);
        hitungGrandTotal(totalHarga);

        // Event listener hapus
        document.querySelectorAll('.btn-hapus').forEach(btn => {
            btn.addEventListener('click', function() {
                const index = this.getAttribute('data-index');
                keranjang.splice(index, 1);
                renderKeranjang();
            });
        });
    }

    function hitungGrandTotal(totalHarga = null) {
        if (totalHarga === null) {
            totalHarga = keranjang.reduce((sum, item) => sum + item.subtotal, 0);
        }
        let diskon = parseInt(document.getElementById('inputDiskon').value) || 0;
        let grandTotal = totalHarga - diskon;
        if(grandTotal < 0) grandTotal = 0;
        
        document.getElementById('textGrandTotal').textContent = 'Rp ' + formatRupiah(grandTotal);
    }

    document.getElementById('btnTambah').addEventListener('click', function() {
        const select = document.getElementById('selectProduk');
        const jumlah = parseInt(document.getElementById('inputJumlah').value);
        
        if (!select.value) {
            alert('Pilih produk terlebih dahulu!');
            return;
        }
        if (jumlah < 1) {
            alert('Jumlah minimal 1!');
            return;
        }

        const option = select.options[select.selectedIndex];
        const stok = parseInt(option.getAttribute('data-stok'));
        const harga = parseInt(option.getAttribute('data-harga'));
        const id = select.value;

        // Cek apakah produk sudah ada di keranjang
        const indexAda = keranjang.findIndex(item => item.id === id);
        let totalJumlahReq = jumlah;
        
        if (indexAda !== -1) {
            totalJumlahReq += keranjang[indexAda].jumlah;
        }

        if (totalJumlahReq > stok) {
            alert('Stok tidak mencukupi! Sisa stok: ' + stok);
            return;
        }

        if (indexAda !== -1) {
            keranjang[indexAda].jumlah = totalJumlahReq;
            keranjang[indexAda].subtotal = keranjang[indexAda].jumlah * harga;
        } else {
            keranjang.push({
                id: id,
                kode: option.getAttribute('data-kode'),
                nama: option.getAttribute('data-nama'),
                harga: harga,
                jumlah: jumlah,
                subtotal: jumlah * harga
            });
        }

        // Reset input
        select.value = '';
        document.getElementById('inputJumlah').value = 1;
        
        renderKeranjang();
    });

    document.getElementById('inputDiskon').addEventListener('input', () => hitungGrandTotal());
</script>
@endpush
