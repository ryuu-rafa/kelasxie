<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Siswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f0f2f5;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #333;
            margin-bottom: 20px;
        }
        .detail-group {
            margin-bottom: 15px;
        }
        .detail-group label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }
        .button-group {
            margin-top: 20px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 4px;
            text-decoration: none;
            color: white;
            border: none;
            cursor: pointer;
            margin-right: 10px;
        }
        .btn-back {
            background-color: #6c757d;
        }
        .btn-edit {
            background-color: #0d6efd;
        }
        .btn-delete {
            background-color: #dc3545;
        }
        .btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Detail Siswa</h2>

        <div class="detail-group">
            <label>Nama:</label>
            <p>{{ $siswa->nama }}</p>
        </div>

        <div class="detail-group">
            <label>Kelas:</label>
            <p>{{ $siswa->kelas }}</p>
        </div>

        <div class="detail-group">
            <label>Jurusan:</label>
            <p>{{ $siswa->jurusan }}</p>
        </div>

        <div class="button-group">
            <a href="/siswa" class="btn btn-back">Kembali</a>
            <a href="/siswa/{{ $siswa->id }}/edit" class="btn btn-edit">Edit</a>
            <form action="/siswa/{{ $siswa->id }}" method="POST" style="display: inline;">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <input type="hidden" name="_method" value="DELETE">
                <button type="submit" class="btn btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
            </form>
        </div>
    </div>
</body>
</html>
