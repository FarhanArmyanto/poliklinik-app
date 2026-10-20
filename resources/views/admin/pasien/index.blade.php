<x-layouts.app title="Manajemen Pasien">
    <h3>Manajemen Pasien</h3>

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
