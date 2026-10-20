
<x-layouts.app title="Manajemen Obat">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Manajemen Obat</h3>

        <a href="{{ route('admin.obat.create') }}"
           class="btn btn-primary">
            + Tambah Obat
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Nama Obat</th>
                <th>Stok</th>
                <th>Satuan</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($obats as $obat)
                <tr>
                    <td>{{ $obat->nama_obat }}</td>
                    <td>{{ $obat->stok }}</td>
                    <td>{{ $obat->satuan }}</td>
                    <td>Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('admin.obat.edit', $obat->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">
                        Belum ada data obat. Silakan tambahkan obat baru.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layouts.app>
