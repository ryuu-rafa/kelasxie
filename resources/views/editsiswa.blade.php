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
    <h1>Edit Data Siswa</h1>
    </center>
    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="nama">Nama:</label><br>
        <input type="text" id="nama" name="nama" value="{{ $siswa->nama }}"><br><br>
        <label for="kelas">Kelas:</label><br>
        <input type="text" id="kelas" name="kelas" value="{{ $siswa->kelas }}"><br><br>
        <label for="jurusan">Jurusan:</label><br>
        <input type="text" id="jurusan" name="jurusan" value="{{ $siswa->jurusan }}"><br><br>
        <input type="submit" value="Update">
    </form>

</body>
</html>
