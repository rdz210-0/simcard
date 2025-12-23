@extends('layouts.admin')

@section('page-title', 'Edit Produk')

@section('content')
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav class="d-flex align-items-center gap-2 small text-secondary mb-2">
                <a href="{{ route('admin.products.index') }}" class="text-decoration-none text-secondary">Kelola Produk</a>
                <span>/</span>
                <span class="text-dark">Edit Produk</span>
            </nav>
            <h4 class="fw-bold mb-0">Edit Produk</h4>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-3 border p-4">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @if($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row g-4">
                <!-- Left Column -->
                <div class="col-lg-8">
                    <!-- Basic Info -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">Informasi Produk</h6>

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                name="name" value="{{ old('name', $product->name) }}"
                                placeholder="Contoh: Telkomsel Internet Sakti 15GB" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="operator" class="form-label">Operator <span class="text-danger">*</span></label>
                                <select class="form-select @error('operator') is-invalid @enderror" id="operator"
                                    name="operator" required>
                                    <option value="">Pilih Operator</option>
                                    <option value="Telkomsel" {{ old('operator', $product->operator) == 'Telkomsel' ? 'selected' : '' }}>Telkomsel</option>
                                    <option value="Indosat" {{ old('operator', $product->operator) == 'Indosat' ? 'selected' : '' }}>Indosat</option>
                                    <option value="XL Axiata" {{ old('operator', $product->operator) == 'XL Axiata' ? 'selected' : '' }}>XL Axiata</option>
                                    <option value="Smartfren" {{ old('operator', $product->operator) == 'Smartfren' ? 'selected' : '' }}>Smartfren</option>
                                    <option value="Axis" {{ old('operator', $product->operator) == 'Axis' ? 'selected' : '' }}>Axis</option>
                                    <option value="Tri" {{ old('operator', $product->operator) == 'Tri' ? 'selected' : '' }}>
                                        Tri (3)</option>
                                </select>
                                @error('operator')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="base_price" class="form-label">Harga B2B (Rp) <span
                                        class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('base_price') is-invalid @enderror"
                                    id="base_price" name="base_price" value="{{ old('base_price', $product->base_price) }}"
                                    placeholder="35500" required>
                                @error('base_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label for="stock" class="form-label">Stok <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('stock') is-invalid @enderror" id="stock"
                                    name="stock" value="{{ old('stock', $product->stock) }}" placeholder="100" required>
                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="min_order_default" class="form-label">Minimal Order <span
                                        class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('min_order_default') is-invalid @enderror"
                                    id="min_order_default" name="min_order_default"
                                    value="{{ old('min_order_default', $product->min_order_default) }}" placeholder="10"
                                    required>
                                @error('min_order_default')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                                name="description" rows="4"
                                placeholder="Deskripsi produk...">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-lg-4">
                    <!-- Thumbnail -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">Gambar Produk</h6>

                        <div class="border rounded-3 p-4 text-center bg-light">
                            <div id="imagePreview" class="{{ $product->thumbnail ? '' : 'd-none' }} mb-3">
                                <img id="previewImg" src="{{ $product->thumbnail ? $product->thumbnail->file_path : '' }}"
                                    alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                            </div>
                            <div id="uploadPlaceholder" class="{{ $product->thumbnail ? 'd-none' : '' }}">
                                <span class="material-symbols-outlined text-secondary mb-2"
                                    style="font-size: 48px;">cloud_upload</span>
                                <p class="text-secondary small mb-2">Klik atau drag file ke sini</p>
                                <p class="text-secondary mb-0" style="font-size: 12px;">PNG, JPG, GIF max 2MB</p>
                            </div>
                            <input type="file" class="form-control mt-3 @error('thumbnail') is-invalid @enderror"
                                id="thumbnail" name="thumbnail" accept="image/*" onchange="previewImage(this)">
                            @error('thumbnail')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <p class="text-secondary mt-2 mb-0" style="font-size: 12px;">Kosongkan jika tidak ingin mengubah
                                gambar</p>
                        </div>
                    </div>

                    <!-- Info -->
                    <div class="bg-light rounded-3 p-3">
                        <h6 class="fw-bold mb-3 small">Informasi</h6>
                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-secondary">SKU</span>
                            <span class="fw-medium">{{ $product->slug }}</span>
                        </div>
                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-secondary">Dibuat</span>
                            <span class="fw-medium">{{ $product->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between small">
                            <span class="text-secondary">Diperbarui</span>
                            <span class="fw-medium">{{ $product->updated_at->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="d-flex gap-2 pt-4 border-top mt-4">
                <button type="submit" class="btn btn-primary px-4">
                    <span class="material-symbols-outlined me-1" style="font-size: 18px;">save</span>
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-light px-4">Batal</a>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        function previewImage(input) {
            const preview = document.getElementById('previewImg');
            const previewDiv = document.getElementById('imagePreview');
            const placeholder = document.getElementById('uploadPlaceholder');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    previewDiv.classList.remove('d-none');
                    placeholder.classList.add('d-none');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection