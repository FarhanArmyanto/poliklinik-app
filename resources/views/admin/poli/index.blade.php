<x-layouts.app title="Manajemen Poli">

<a href="{{ route('admin.poli.create') }}" class="btn btn-primary mb-3">
    + Tambah Poli
</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <tr>
        <th>No</th>
        <th>Nama Poli</th>
        <th>Keterangan</th>
        <th>Aksi</th>
    </tr>

    @foreach ($polis as $poli)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $poli->nama_poli }}</td>
        <td>{{ $poli->keterangan }}</td>
        <td>
            <a href="{{ route('admin.poli.edit', $poli->id) }}" class="btn btn-warning btn-sm">
                Edit
            </a>

            <form action="{{ route('admin.poli.destroy', $poli->id) }}"
                  method="POST"
                  class="d-inline"
                  onsubmit="return confirm('Hapus poli ini?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

</x-layouts.app>
