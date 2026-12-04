@extends('backend.layouts.main')

@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')

@section('content')
<div class="card table-card">
    <div class="card-header-custom">
        <h5 class="mb-0">Daftar Pengguna</h5>
        <a href="{{ route('backend.user.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-person-plus"></i> Tambah User
        </a>
    </div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th class="ps-4">No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Tanggal Daftar</th>
                    <th class="pe-4 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td class="ps-4">{{ $loop->iteration + $users->firstItem() - 1 }}</td>
                        <td class="fw-semibold">
                            <i class="bi bi-person-circle text-muted me-2 fs-5"></i>
                            {{ $user->name }}
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->role === 'admin')
                                <span class="badge bg-danger rounded-pill px-3">Admin</span>
                            @elseif($user->role === 'staf')
                                <span class="badge bg-primary rounded-pill px-3">Kasir/Staf</span>
                            @else
                                <span class="badge bg-secondary rounded-pill px-3">Pelanggan</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}</td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('backend.user.edit', $user->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('backend.user.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data user</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
        <div class="card-footer bg-white border-top">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
