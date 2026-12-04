@extends('backend.layouts.main')

@section('title', 'Manajemen Kategori')
@section('page-title', 'Manajemen Kategori')

@section('content')
<div class="card table-card">
    <div class="card-header-custom">
        <h5 class="mb-0">Daftar Kategori</h5>
        <a href="{{ route('backend.kategori.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Kategori
        </a>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Icon</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Total Sparepart</th>
                    <th class="pe-4 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $kategori)
                    <tr>
                        <td class="ps-4">
                            @if($kategori->icon)
                                <i class="bi {{ $kategori->icon }} fs-4 text-primary"></i>
                            @else
                                <i class="bi bi-tag fs-4 text-muted"></i>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $kategori->nama_kategori }}</td>
                        <td class="text-muted text-truncate" style="max-width: 250px;">
                            {{ $kategori->deskripsi ?? '-' }}
                        </td>
                        <td>
                            <span class="badge bg-secondary rounded-pill">{{ $kategori->spareparts_count }} Produk</span>
                        </td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('backend.kategori.edit', $kategori->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('backend.kategori.destroy', $kategori->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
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
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data kategori</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($kategoris->hasPages())
        <div class="card-footer bg-white border-top">
            {{ $kategoris->links() }}
        </div>
    @endif
</div>
@endsection
