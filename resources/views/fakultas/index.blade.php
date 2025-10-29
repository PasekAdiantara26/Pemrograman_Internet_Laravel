<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Daftar Fakultas</title>
  <style>
    body {font-family: Arial; background:#f4f6f8; padding:20px;}
    table {width:100%; border-collapse:collapse; background:white; box-shadow:0 0 6px #ccc;}
    th, td {padding:10px; border-bottom:1px solid #ddd;}
    th {background:#004080; color:white;}
    tr:hover {background:#f9f9f9;}
    .btn {padding:6px 12px; border-radius:4px; text-decoration:none; color:white;}
    .btn-add {background:#28a745;}
    .btn-edit {background:#ffc107; color:black;}
    .btn-delete {background:#dc3545; border:none; cursor:pointer;}
    .alert {padding:10px; background:#e0ffe0; border:1px solid #7fd77f; color:#2e7d32; border-radius:5px;}
  </style>
</head>
<body>
  <h2>📘 Daftar Fakultas</h2>
  <a href="{{ route('fakultas.create') }}" class="btn btn-add">+ Tambah Fakultas</a>
  <br><br>

  @if(session('success'))
    <div class="alert">{{ session('success') }}</div>
  @endif

  <table>
    <tr>
      <th>No</th>
      <th>Nama Fakultas</th>
      <th>Aksi</th>
    </tr>

    @foreach($fakultas as $index => $f)
    <tr>
      <td>{{ $index + 1 }}</td>
      <td>{{ $f->nama }}</td>
      <td>
        <a href="{{ route('fakultas.edit', $f->id) }}" class="btn btn-edit">Edit</a>
        <form action="{{ route('fakultas.destroy', $f->id) }}" method="POST" style="display:inline;">
          @csrf
          @method('DELETE')
          <button class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus fakultas ini?')">Hapus</button>
        </form>
      </td>
    </tr>
    @endforeach

    @if($fakultas->isEmpty())
    <tr><td colspan="3" style="text-align:center;color:gray;">Belum ada data fakultas.</td></tr>
    @endif
  </table>
</body>
</html>
