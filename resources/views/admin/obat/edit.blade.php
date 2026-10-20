
<x-layouts.app title="Edit Obat">
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Edit Obat</h3>

            <a href="{{ route('admin.obat.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>

        <div class="card">
            <div class="card-body">

                <form action="{{ route('admin.obat.update', $obat->id) }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Nama Obat --}}
                    <div class="mb-3">
                        <label for="nama_obat" class="form-label">
                            Nama Obat
                        </label>

                        <input
                            type="text"
                            name="nama_obat"
                            id="nama_obat"
                            class="form-control @error('nama_obat') is-invalid @enderror"
                            value="{{ old('nama_obat', $obat->nama_obat) }}"
                            placeholder="Masukkan nama obat"
                            required
                        >

                        @error('nama_obat')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Stok --}}
                    <div class="mb-3">
                        <label for="stok" class="form-label">
                            Stok
                        </label>

                        <input
                            type="number"
                            name="stok"
                            id="stok"
                            class="form-control @error('stok') is-invalid @enderror"
                            value="{{ old('stok', $obat->stok) }}"
                            min="0"
                            placeholder="Masukkan stok obat"
                            required
                        >

                        @error('stok')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Satuan --}}
                    <div class="mb-3">
                        <label for="satuan" class="form-label">
                            Satuan
                        </label>

                        <input
                            type="text"
                            name="satuan"
                            id="satuan"
                            class="form-control @error('satuan') is-invalid @enderror"
                            value="{{ old('satuan', $obat->satuan) }}"
                            placeholder="Contoh: pcs, box, tablet"
                            required
                        >

                        @error('satuan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Harga --}}
                    <div class="mb-3">
                        <label for="harga" class="form-label">
                            Harga (Rp)
                        </label>

                        <input
                            type="number"
                            name="harga"
                            id="harga"
                            class="form-control @error('harga') is-invalid @enderror"
                            value="{{ old('harga', $obat->harga) }}"
                            min="0"
                            step="0.01"
                            placeholder="Masukkan harga obat"
                            required
                        >

                        @error('harga')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Tombol --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('admin.obat.index') }}"
                           class="btn btn-secondary">
                            Batal
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-layouts.app>
