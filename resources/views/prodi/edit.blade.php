<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Program Studi</title>
  <style>
    body {font-family: Arial; background:#f4f6f8; padding:20px;}
    form {background:white; padding:20px; border-radius:8px; width:350px; box-shadow:0 0 6px #ccc;}
    label {display:block; margin-bottom:8px;}
    input, select {width:100%; padding:8px; margin-bottom:10px;}
    .btn {padding:8px 16px; border:none; border-radius:4px; color:white;}
    .btn-update {background:#ffc107;}
    .btn-back {background:#6c757d;}
  </style>
</head>
<body>
  <h2>Edit Program Studi</h2>
  <form action="{{ route('prodi.update', $prodi->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Nama Program Studi</label>
    <input type="text" name="nama" value="{{ $prodi->nama }}" required>

    <label>Pilih Fakultas</label>
    <select name="ide_fakultas" required>
      @foreach($fakultas as $f)
        <option value="{{ $f->id }}" {{ $prodi->ide_fakultas == $f->id ? 'selected' : '' }}>
          {{ $f->nama }}
        </option>
      @endforeach
    </select>

    <button type="submit" class="btn btn-update">Update</button>
    <a href="{{ route('prodi.index') }}" class="btn btn-back">Kembali</a>
  </form>
</body>
</html>
