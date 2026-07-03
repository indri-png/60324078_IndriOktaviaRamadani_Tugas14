<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Laporan Transaksi
        </h2>
    </x-slot>

    <div class="container mt-4">

        <form method="GET" action="{{ route('transaksi.laporan') }}" class="row g-3 mb-4">

            <div class="col-md-3">
                <label>Dari</label>
                <input type="date"
                       name="dari"
                       class="form-control"
                       value="{{ request('dari') }}">
            </div>

            <div class="col-md-3">
                <label>Sampai</label>
                <input type="date"
                       name="sampai"
                       class="form-control"
                       value="{{ request('sampai') }}">
            </div>

            <div class="col-md-2">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="">Semua</option>
                    <option value="Dipinjam"
                        {{ request('status')=='Dipinjam' ? 'selected' : '' }}>
                        Dipinjam
                    </option>

                    <option value="Dikembalikan"
                        {{ request('status')=='Dikembalikan' ? 'selected' : '' }}>
                        Dikembalikan
                    </option>
                </select>
            </div>

            <div class="col-md-3">
                <label>Anggota</label>

                <select name="anggota_id" class="form-control">

                    <option value="">Semua Anggota</option>

                    @foreach($anggotas as $anggota)

                        <option
                            value="{{ $anggota->id }}"
                            {{ request('anggota_id')==$anggota->id ? 'selected' : '' }}>

                            {{ $anggota->nama }}

                        </option>

                    @endforeach

                </select>
            </div>

            <div class="col-md-1 d-flex align-items-end">
                <button class="btn btn-primary w-100">
                    Filter
                </button>
            </div>

        </form>
        <div class="mb-3">
            <a href="{{ route('transaksi.exportPdf', request()->query()) }}"
            class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf"></i>
                Export PDF
            </a>
        </div>

        <div class="card">
            <div class="card-body">

                <table class="table table-bordered">

                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Status</th>
                            <th>Denda</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($transaksis as $transaksi)

                            <tr>

                                <td>{{ $transaksi->kode_transaksi }}</td>

                                <td>{{ $transaksi->anggota->nama }}</td>

                                <td>{{ $transaksi->buku->judul }}</td>

                                <td>{{ $transaksi->status }}</td>

                                <td>
                                    Rp {{ number_format($transaksi->denda,0,',','.') }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="text-center">
                                    Tidak ada data
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

                <hr>

                <h5>Total Transaksi : {{ $totalTransaksi }}</h5>

                <h5>
                    Total Denda :
                    Rp {{ number_format($totalDenda,0,',','.') }}
                </h5>

            </div>
        </div>

    </div>
</x-app-layout>