<x-layouts.app title="Manajemen Dokter">
    <h3>Manajemen Dokter</h3>

    <div class="mb-3">
        <a href="{{ route('admin.export.excel', 'dokter') }}" class="btn btn-success">Export Excel</a>
        <a href="{{ route('admin.export.pdf', 'dokter') }}" target="_blank" class="btn btn-danger">Export PDF</a>
        <a href="{{ route('admin.dokter.create') }}" class="btn btn-primary">+ Tambah Dokter</a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Spesialis</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dokters as $dokter)
                <tr>
                    <td>{{ $dokter->nama_dokter }}</td>
                    <td>{{ $dokter->spesialis }}</td>
                    <td>
                        <a href="{{ route('admin.dokter.edit', $dokter->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.dokter.destroy', $dokter->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-layouts.app>
