@extends('backend.layouts.main')

@section('title', 'Edit Merek Motor')
@section('page-title', 'Edit Merek Motor')

@section('content')
<div class="row">
    <div class="col-md-8 col-lg-6">
        <div class="card table-card">
            <div class="card-header-custom">
                <h5 class="mb-0">Form Edit Merek Motor</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('backend.merek-motor.update', $merek->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Nama Merek <span class="text-danger">*</span></label>
                        <input type="text" name="nama_merek" class="form-control @error('nama_merek') is-invalid @enderror" value="{{ old('nama_merek', $merek->nama_merek) }}" required>
                        @error('nama_merek')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">Update</button>
                        <a href="{{ route('backend.merek-motor.index') }}" class="btn btn-light border px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
