<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Transaksi
        </h2>
    </x-slot>

    <div class="container mt-4">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card shadow">

            <div class="card-header bg-primary text-white">
                <h4>Detail Peminjaman Buku</h4>
            </div>

            <div class="card-body">
                @if(
                    $transaksi->status == 'Dipinjam' &&
                    \Carbon\Carbon::parse($transaksi->tanggal_kembali)->lt(now())
                )

                    @php
                        $hari = \Carbon\Carbon::parse($transaksi->tanggal_kembali)
                            ->startOfDay()
                            ->diffInDays(now()->startOfDay());
                    @endphp

                    <div class="alert alert-danger">
                        <h5>⚠️ Peringatan!</h5>

                        Buku ini sudah terlambat dikembalikan selama
                        <strong>{{ $hari }} hari</strong>.

                        <br>

                        Segera lakukan pengembalian agar denda tidak terus bertambah.
                    </div>

                @endif

                <table class="table table-bordered">

                    <tr>
                        <th width="30%">Kode Transaksi</th>
                        <td>{{ $transaksi->kode_transaksi }}</td>
                    </tr>

                    <tr>
                        <th>Nama Anggota</th>
                        <td>{{ $transaksi->anggota->nama }}</td>
                    </tr>

                    <tr>
                        <th>Judul Buku</th>
                        <td>{{ $transaksi->buku->judul }}</td>
                    </tr>

                    <tr>
                        <th>Tanggal Pinjam</th>
                        <td>{{ $transaksi->tanggal_pinjam->format('d-m-Y') }}</td>
                    </tr>

                    <tr>
                        <th>Batas Pengembalian</th>
                        <td>{{ $transaksi->tanggal_kembali->format('d-m-Y') }}</td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>{!! $transaksi->status_badge !!}</td>
                    </tr>
                    @if($transaksi->status == 'Dikembalikan')
                    
                    <tr>
                        <th>Tanggal Dikembalikan</th>
                        <td>
                            {{ $transaksi->tanggal_dikembalikan->format('d-m-Y') }}
                        </td>
                    </tr>

                    <tr>
                        <th>Total Denda</th>
                        <td>
                            <strong class="text-danger">
                                Rp {{ number_format($transaksi->denda, 0, ',', '.') }}
                            </strong>
                        </td>
                    </tr>

                    @endif

                </table>
                @if($transaksi->status == 'Dipinjam')

                <form action="{{ route('transaksi.kembalikan', $transaksi->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <button type="submit" class="btn btn-success">
                        📚 Kembalikan Buku
                    </button>

                </form>

                @endif

                <a href="{{ route('transaksi.index') }}" class="btn btn-secondary mt-2">
                    ← Kembali
                </a>

            </div>

        </div>

    </div>
</x-app-layout>