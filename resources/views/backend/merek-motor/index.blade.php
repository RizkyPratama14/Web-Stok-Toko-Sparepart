@extends('backend.layouts.main')

@section('title', 'Manajemen Merek Motor')
@section('page-title', 'Merek Motor')

@section('content')
<div class="card table-card">
    <div class="card-header-custom">
        <h5 class="mb-0">Daftar Merek Motor</h5>
        <a href="{{ route('backend.merek-motor.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Merek
        </a>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">No</th>
                    <th>Nama Merek</th>
                    <th>Total Sparepart</th>
                    <th class="pe-4 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mereks as $merek)
                    <tr>
                        <td class="ps-4">{{ $loop->iteration + $mereks->firstItem() - 1 }}</td>
                        <td class="fw-semibold">{{ $merek->nama_merek }}</td>
                        <td>
                            <span class="badge bg-secondary rounded-pill">{{ $merek->spareparts_count }} Produk</span>
                        </td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('backend.merek-motor.edit', $merek->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('backend.merek-motor.destroy', $merek->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus merek ini?')">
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
                        <td colspan="4" class="text-center text-muted py-4">Belum ada data merek motor</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($mereks->hasPages())
        <div class="card-footer bg-white border-top">
            {{ $mereks->links() }}
        </div>
    @endif
</div>
@endsection
