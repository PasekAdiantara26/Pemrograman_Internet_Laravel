<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tambah Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 20px;
        }
        h1 {
            color: #1e4b7a;
            border-bottom: 3px solid #1e4b7a;
            padding-bottom: 5px;
        }
        form {
            background: white;
            padding: 20px;
            border-radius: 8px;
            width: 400px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            font-weight: bold;
            margin-top: 10px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 4px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .btn {
            padding: 8px 16px;
            border: none;
            color: white;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-save {
            background-color: #2d6cdf;
        }
        .btn-back {
            background-color: #6c757d;
            text-decoration: none;
            padding: 8px 16px;
            display: inline-block;
            border-radius: 4px;
        }
        ul {
            color: red;
        }
    </style>
</head>
<body>
    <h1>Tambah Mahasiswa</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('mahasiswa.store') }}">
        @csrf
        <label>NIM</label>
        <input type="text" name="nim" value="{{ old('nim') }}" required>

        <label>Nama Mahasiswa</label>
        <input type="text" name="nama" value="{{ old('nama') }}" required>

        <label>Program Studi</label>
        <select name="ide_prodi" required>
            <option value="">-- Pilih Program Studi --</option>
            @foreach($prodis as $p)
                <option value="{{ $p->id }}" {{ old('ide_prodi') == $p->id ? 'selected' : '' }}>
                    {{ $p->nama }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-save">Simpan</button>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-back">Kembali</a>
    </form>
</body>
</html>
