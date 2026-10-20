<x-layouts.app title="Edit Poli">

<form action="{{ route('admin.poli.update', $poli->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nama Poli</label>
        <input type="text"
               name="nama_poli"
               class="form-control"
               value="{{ $poli->nama_poli }}"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Keterangan</label>
        <textarea name="keterangan" class="form-control">{{ $poli->keterangan }}</textarea>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('admin.poli.index') }}" class="btn btn-secondary">Kembali</a>
</form>

</x-layouts.app>
