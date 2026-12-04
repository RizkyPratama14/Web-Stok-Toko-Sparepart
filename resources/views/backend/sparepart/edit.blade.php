@extends('backend.layouts.main')

@section('title', 'Edit Sparepart')
@section('page-title', 'Edit Sparepart')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card table-card">
            <div class="card-header-custom">
                <h5 class="mb-0">Form Edit Sparepart</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('backend.sparepart.update', $sparepart->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <h6 class="fw-bold mb-3 text-primary border-bottom pb-2">Informasi Produk</h6>
                            
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Kode Part <span class="text-danger">*</span></label>
                                    <input type="text" name="kode_part" class="form-control text-uppercase @error('kode_part') is-invalid @enderror" value="{{ old('kode_part', $sparepart->kode_part) }}" required>
                                    @error('kode_part')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold">Nama Sparepart <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_part" class="form-control @error('nama_part') is-invalid @enderror" value="{{ old('nama_part', $sparepart->nama_part) }}" required>
                                    @error('nama_part')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                                    <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach($kategoris as $kategori)
                                            <option value="{{ $kategori->id }}" {{ old('kategori_id', $sparepart->kategori_id) == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                                        @endforeach
                                    </select>
                                    @error('kategori_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Merek Motor <span class="text-danger">*</span></label>
                                    <select name="merek_motor_id" class="form-select @error('merek_motor_id') is-invalid @enderror" required>
                                        <option value="">-- Pilih Merek --</option>
                                        @foreach($mereks as $merek)
                                            <option value="{{ $merek->id }}" {{ old('merek_motor_id', $sparepart->merek_motor_id) == $merek->id ? 'selected' : '' }}>{{ $merek->nama_merek }}</option>
                                        @endforeach
                                    </select>
                                    @error('merek_motor_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Supplier <span class="text-danger">*</span></label>
                                    <select name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror" required>
                                        <option value="">-- Pilih Supplier --</option>
                                        @foreach($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}" {{ old('supplier_id', $sparepart->supplier_id) == $supplier->id ? 'selected' : '' }}>{{ $supplier->nama_supplier }}</option>
                                        @endforeach
                                    </select>
                                    @error('supplier_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Deskripsi Produk</label>
                                <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="4">{{ old('deskripsi', $sparepart->deskripsi) }}</textarea>
                                @error('deskripsi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <h6 class="fw-bold mb-3 text-primary border-bottom pb-2">Harga & Stok</h6>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Harga Beli <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="harga_beli" class="form-control @error('harga_beli') is-invalid @enderror" value="{{ old('harga_beli', $sparepart->harga_beli) }}" required min="0">
                                </div>
                                @error('harga_beli')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Harga Jual <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="harga_jual" class="form-control @error('harga_jual') is-invalid @enderror" value="{{ old('harga_jual', $sparepart->harga_jual) }}" required min="0">
                                </div>
                                @error('harga_jual')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="form-label fw-semibold">Stok Saat Ini <span class="text-danger">*</span></label>
                                    <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror" value="{{ old('stok', $sparepart->stok) }}" required min="0">
                                    <small class="text-muted" style="font-size: 11px;">Stok log akan otomatis tercatat jika diubah.</small>
                                    @error('stok')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-semibold">Stok Min. <span class="text-danger">*</span></label>
                                    <input type="number" name="stok_minimum" class="form-control @error('stok_minimum') is-invalid @enderror" value="{{ old('stok_minimum', $sparepart->stok_minimum) }}" required min="0">
                                    @error('stok_minimum')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="aktif" {{ old('status', $sparepart->status) == 'aktif' ? 'selected' : '' }}>Aktif (Ditampilkan)</option>
                                    <option value="nonaktif" {{ old('status', $sparepart->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif (Disembunyikan)</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Gambar Produk</label>
                                <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*" id="imageInput">
                                <small class="text-muted d-block mt-1">Kosongkan jika tidak ingin mengubah gambar. Maksimal 2MB (JPG, PNG, WEBP).</small>
                                <div class="mt-2 text-center bg-light border rounded p-2" style="min-height: 120px; display: flex; align-items: center; justify-content: center;">
                                    @if($sparepart->gambar)
                                        <img id="imagePreview" src="{{ asset($sparepart->gambar) }}" alt="Preview" style="max-width: 100%; max-height: 150px;">
                                        <span id="imagePlaceholder" class="text-muted small" style="display: none;">Preview Gambar</span>
                                    @else
                                        <img id="imagePreview" src="#" alt="Preview" style="max-width: 100%; max-height: 150px; display: none;">
                                        <span id="imagePlaceholder" class="text-muted small">Preview Gambar</span>
                                    @endif
                                </div>
                                @error('gambar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('backend.sparepart.index') }}" class="btn btn-light border px-4">Batal</a>
                        <button type="submit" class="btn btn-primary px-5">Update Sparepart</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Image Preview
    document.getElementById('imageInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').src = e.target.result;
                document.getElementById('imagePreview').style.display = 'block';
                document.getElementById('imagePlaceholder').style.display = 'none';
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
