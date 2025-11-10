<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Input Data Siswa</h1>
    <form action="{{ route('siswa.store') }}" method="POST">
        @csrf
        <div>
            <label for="nama">Nama:</label>
            <input type="text" id="nama" name="nama" placeholder="Masukkan nama siswa...">
        </div>
        <div>
            <label for="kelas">Kelas:</label>
            <input type="text" id="kelas" name="kelas" placeholder="Masukkan kelas siswa...">
        </div>
        <div>
            <label for="jurusan">Jurusan:</label>
            <input type="text" id="jurusan" name="jurusan" placeholder="Masukkan jurusan siswa...">
        </div>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>
