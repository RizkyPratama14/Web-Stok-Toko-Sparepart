@extends('backend.layouts.main')

@section('title', 'Manajemen Supplier')
@section('page-title', 'Supplier')

@section('content')
<div class="card table-card">
    <div class="card-header-custom">
        <h5 class="mb-0">Daftar Supplier</h5>
        <a href="{{ route('backend.supplier.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Supplier
        </a>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Nama Supplier</th>
                    <th>Kontak Person</th>
                    <th>No. Telepon</th>
                    <th>Kota</th>
                    <th>Total Produk</th>
                    <th class="pe-4 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suppliers as $supplier)
                    <tr>
                        <td class="ps-4 fw-semibold text-primary">{{ $supplier->nama_supplier }}</td>
                        <td>{{ $supplier->kontak_person }}</td>
                        <td>{{ $supplier->no_telp }}</td>
                        <td>{{ $supplier->kota }}</td>
                        <td>
                            <span class="badge bg-secondary rounded-pill">{{ $supplier->spareparts_count }}</span>
                        </td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('backend.supplier.edit', $supplier->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('backend.supplier.destroy', $supplier->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data supplier</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($suppliers->hasPages())
        <div class="card-footer bg-white border-top">
            {{ $suppliers->links() }}
        </div>
    @endif
</div>
@endsection
