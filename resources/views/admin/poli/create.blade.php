<x-layouts.app title="Tambah Poli">

<form action="{{ route('admin.poli.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Poli</label>
        <input type="text" name="nama_poli" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Keterangan</label>
        <textarea name="keterangan" class="form-control"></textarea>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.poli.index') }}" class="btn btn-secondary">Kembali</a>
</form>

</x-layouts.app>
