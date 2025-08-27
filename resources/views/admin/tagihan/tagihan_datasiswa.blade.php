<div class="card-header py-3">
    <h5>DATA TAGIHAN SPP SISWA {{ strtoupper($periode) }}</h5>
</div>
<div class="card-body">
    <table class="table table-sm">
        <tr>
            <td rowspan="8" width="100">
                <img src="{{ \Storage::url($siswa->foto ?? 'images/no-image.jpg') }}" alt="{{ $siswa->nama }}"
                    width="150">
            </td>
        </tr>
        <tr>
            <td width="120">NISN</td>
            <td>: {{ $siswa->nisn }}</td>
        </tr>
        <tr>
            <td>Nama</td>
            <td>: {{ $siswa->nama }}</td>
        </tr>
        <tr>
            <td>Nama Kelas</td>
            <td>: {{ $siswa->nama_kelas }}</td>
        </tr>
    </table>
</div>
