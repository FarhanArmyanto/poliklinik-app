<x-layouts.app title="Dashboard Admin">

    <h1 class="mb-3">Dashboard Admin</h1>
    <p>Halo, selamat datang kembali 👋</p>

    <div class="row g-3">

        <div class="col-lg-3 col-6">
            <div class="card text-bg-info">
                <div class="card-body">
                    <h3>{{ $totalPoli ?? 0 }}</h3>
                    <p class="mb-0">Total Poli</p>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="card text-bg-success">
                <div class="card-body">
                    <h3>{{ $totalDokter ?? 0 }}</h3>
                    <p class="mb-0">Total Dokter</p>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="card text-bg-warning">
                <div class="card-body">
                    <h3>{{ $totalPasien ?? 0 }}</h3>
                    <p class="mb-0">Total Pasien</p>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="card text-bg-danger">
                <div class="card-body">
                    <h3>{{ $totalObat ?? 0 }}</h3>
                    <p class="mb-0">Total Obat</p>
                </div>
            </div>
        </div>

    </div>

</x-layouts.app>
