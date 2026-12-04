@extends('backend.layouts.main')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center mb-3">
                <div class="stat-icon text-primary" style="background: rgba(220,38,38,0.1);">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div class="ms-3">
                    <div class="stat-label">Total Produk Aktif</div>
                    <div class="stat-value">{{ number_format($totalProduk, 0, ',', '.') }}</div>
                </div>
            </div>
            <a href="{{ route('backend.sparepart.index') }}" class="text-decoration-none small text-primary fw-semibold">Kelola Produk <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center mb-3">
                <div class="stat-icon text-success" style="background: rgba(22,163,74,0.1);">
                    <i class="bi bi-cart-check"></i>
                </div>
                <div class="ms-3">
                    <div class="stat-label">Transaksi Hari Ini</div>
                    <div class="stat-value">{{ $transaksiHariIni }}</div>
                </div>
            </div>
            <a href="{{ route('backend.transaksi.index') }}" class="text-decoration-none small text-success fw-semibold">Lihat Transaksi <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center mb-3">
                <div class="stat-icon text-info" style="background: rgba(6,182,212,0.1);">
                    <i class="bi bi-cash-coin"></i>
                </div>
                <div class="ms-3">
                    <div class="stat-label">Pendapatan Bulan Ini</div>
                    <div class="stat-value text-truncate" style="max-width: 150px; font-size: 20px;">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</div>
                </div>
            </div>
            @can('isAdmin')
            <a href="{{ route('backend.report.penjualan') }}" class="text-decoration-none small text-info fw-semibold">Laporan Penjualan <i class="bi bi-arrow-right"></i></a>
            @endcan
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card {{ $stokKritis > 0 ? 'border-danger' : '' }}">
            <div class="d-flex align-items-center mb-3">
                <div class="stat-icon {{ $stokKritis > 0 ? 'text-danger' : 'text-warning' }}" style="background: {{ $stokKritis > 0 ? 'rgba(220,38,38,0.1)' : 'rgba(245,158,11,0.1)' }};">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div class="ms-3">
                    <div class="stat-label">Stok Kritis</div>
                    <div class="stat-value {{ $stokKritis > 0 ? 'text-danger' : '' }}">{{ $stokKritis }}</div>
                </div>
            </div>
            <a href="{{ route('backend.stok.index') }}" class="text-decoration-none small {{ $stokKritis > 0 ? 'text-danger' : 'text-warning' }} fw-semibold">Cek Stok <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card table-card h-100">
            <div class="card-header-custom">
                <h5 class="mb-0">Grafik Penjualan (6 Bulan Terakhir)</h5>
            </div>
            <div class="card-body p-4">
                <canvas id="salesChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card table-card h-100">
            <div class="card-header-custom">
                <h5 class="mb-0">Top 5 Produk Terlaris</h5>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($produkTerlaris as $produk)
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <div>
                                <h6 class="mb-1 text-truncate" style="max-width: 200px;">{{ $produk->nama_part }}</h6>
                            </div>
                            <span class="badge bg-primary rounded-pill">{{ $produk->total_terjual }} Terjual</span>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted p-4">
                            Belum ada data penjualan
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card table-card h-100">
            <div class="card-header-custom">
                <h5 class="mb-0">Transaksi Terbaru</h5>
                <a href="{{ route('backend.transaksi.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">No. Transaksi</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="pe-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksiTerbaru as $trx)
                            <tr>
                                <td class="ps-4 fw-semibold text-primary">{{ $trx->no_transaksi }}</td>
                                <td>{{ \Carbon\Carbon::parse($trx->tanggal)->format('d M Y') }}</td>
                                <td>{{ optional($trx->user)->name ?? 'Sistem / Terhapus' }}</td>
                                <td>Rp {{ number_format($trx->grand_total, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge badge-{{ $trx->status }} rounded-pill px-3">{{ ucfirst($trx->status) }}</span>
                                </td>
                                <td class="pe-4 text-center">
                                    <a href="{{ route('backend.transaksi.show', $trx->id) }}" class="btn btn-sm btn-light border" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada transaksi</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($stokKritisList->count() > 0)
    <div class="col-lg-4">
        <div class="card table-card border-danger h-100">
            <div class="card-header-custom border-danger text-danger bg-danger bg-opacity-10">
                <h5 class="mb-0"><i class="bi bi-exclamation-circle-fill me-2"></i> Peringatan Stok</h5>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @foreach($stokKritisList as $item)
                        <div class="list-group-item p-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h6 class="mb-0 text-truncate" style="max-width: 180px;">{{ $item->nama_part }}</h6>
                                <span class="badge bg-danger">Sisa: {{ $item->stok }}</span>
                            </div>
                            <small class="text-muted">Min. Stok: {{ $item->stok_minimum }} | Kode: {{ $item->kode_part }}</small>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer bg-white border-top text-center p-3">
                <a href="{{ route('backend.stok.index') }}" class="btn btn-sm btn-danger">Tambah Stok Sekarang</a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Data untuk Chart
    const salesData = @json($penjualanBulanan);
    
    // Bulan Names
    const monthNames = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
    
    const labels = salesData.map(item => monthNames[item.bulan - 1] + ' ' + item.tahun);
    const data = salesData.map(item => item.total);

    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: data,
                borderColor: '#DC2626', // var(--primary-red)
                backgroundColor: 'rgba(220, 38, 38, 0.1)',
                borderWidth: 3,
                pointBackgroundColor: '#DC2626',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) { label += ': '; }
                            if (context.parsed.y !== null) {
                                label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(context.parsed.y);
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0, 0, 0, 0.05)', drawBorder: false },
                    ticks: {
                        callback: function(value) {
                            if (value >= 1000000) {
                                return 'Rp ' + (value / 1000000) + ' Jt';
                            } else if (value >= 1000) {
                                return 'Rp ' + (value / 1000) + ' Rb';
                            }
                            return 'Rp ' + value;
                        }
                    }
                },
                x: { grid: { display: false, drawBorder: false } }
            }
        }
    });
</script>
@endpush
