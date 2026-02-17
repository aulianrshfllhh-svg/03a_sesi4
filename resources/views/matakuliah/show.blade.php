<div class="container mt-5">
    <h3>Daftar Mahasiswa di MK: {{ $mk->nama_mk }}</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama Mahasiswa</th>
                <th>Kelas</th>
            </tr>
        </thead>
        <tbody>
            {{-- Pastikan memanggil $mk->mahasiswas --}}
            @forelse($mk->mahasiswas as $mhs)
                <tr>
                    <td>{{ $mhs->nim }}</td>
                    <td>{{ $mhs->nama }}</td>
                    <td>{{ $mhs->kelas }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">Belum ada mahasiswa yang mengambil MK ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <a href="{{ route('matakuliah.index') }}" class="btn btn-secondary">Kembali</a>
</div>