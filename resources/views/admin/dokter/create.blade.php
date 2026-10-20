<x-layouts.app title="Tambah Dokter">

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Tambah Dokter</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.dokter.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Dokter</label>
                <input type="text" name="nama_dokter" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Spesialis</label>
                <input type="text" name="spesialis" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Poli</label>
                <select name="poli_id" class="form-control" required>
                    <option value="">-- Pilih Poli --</option>
                    @foreach ($polis as $poli)
                        <option value="{{ $poli->id }}">{{ $poli->nama_poli }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">No HP</label>
                <input type="text" name="no_hp" class="form-control">
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.dokter.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>

</x-layouts.app>
