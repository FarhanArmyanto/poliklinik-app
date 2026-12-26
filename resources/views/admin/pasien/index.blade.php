<x-layouts.app title="Manajemen Pasien">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Manajemen Pasien</h3>
        <div>
            <a href="{{ route('admin.export.excel', 'pasien') }}" class="btn btn-success">Export Excel</a>
            <a href="{{ route('admin.export.pdf', 'pasien') }}" target="_blank" class="btn btn-danger">Export PDF</a>
        </div>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>No RM</th>
                <th>No HP</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pasiens as $pasien)
                <tr>
                    <td>{{ $pasien->nama }}</td>
                    <td>{{ $pasien->no_rm }}</td>
                    <td>{{ $pasien->no_hp }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-layouts.app>
