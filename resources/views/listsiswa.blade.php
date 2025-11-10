<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <center>
    <h1>List Data Siswa</h1>
    </center>
    <center><a href="{{ route('siswa.create') }}">Tambah Data Siswa</a></center>
    <center>
    <table border="1" cellpadding="10" cellspacing="1">
        <thead></thead>
            <tr>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th>Detail</th>
                <th>Edit</th>
                <th>Hapus</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($siswa as $listsiswa)
            <tr>
                <td>{{ $listsiswa->nama }}</td>
                <td>{{ $listsiswa->kelas }}</td>
                <td>{{ $listsiswa->jurusan }}</td>
                <td><a href="{{ route('siswa.show', $listsiswa->id) }}">Lihat detail</a></td>
                <td><a href="{{ route('siswa.edit', $listsiswa->id) }}" class="action-link" style="color: blue;">Edit</a></td>

                <form action="{{ route('siswa.destroy', $listsiswa->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                    @csrf
                    @method('DELETE')
                    <td><button type="submit" class="action-link" style="color: maroon;">Hapus</button></td>

            </tr>
            @endforeach
        </tbody>
    </table>
    </center>

</body>
</html>
