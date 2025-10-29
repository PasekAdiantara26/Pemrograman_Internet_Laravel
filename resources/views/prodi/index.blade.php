<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Daftar Program Studi</title>
  <style>
    body {font-family: Arial; background:#f4f6f8; padding:20px;}
    table {width:100%; border-collapse:collapse; background:white; box-shadow:0 0 6px #ccc;}
    th, td {padding:10px; border-bottom:1px solid #ddd;}
    th {background:#003366; color:white;}
    tr:hover {background:#f1f1f1;}
    .btn {padding:6px 12px; border-radius:4px; text-decoration:none; color:white;}
    .btn-add {background:#28a745;}
    .btn-edit {background:#ffc107; color:black;}
    .btn-delete {background:#dc3545; border:none; cursor:pointer;}
  </style>
</head>
<body>
  <h2>📘 Daftar Program Studi</h2>
  <a href="{{ route('prodi.create') }}" class="btn btn-add">+ Tambah Program Studi</a>
  <br><br>

  @if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
  @endif

  <table>
    <tr>
      <th>No</th>
      <th>Nama Prodi</th>
      <th>Fakultas</th>
      <th>Aksi</th>
    </tr>
    @foreach($prodis as $index => $p)
    <tr>
      <td>{{ $index + 1 }}</td>
      <td>{{ $p->nama }}</td>
      <td>{{ $p->fakultas->nama ?? '-' }}</td>
      <td>
        <a href="{{ route('prodi.edit', $p->id) }}" class="btn btn-edit">Edit</a>
        <form action="{{ route('prodi.destroy', $p->id) }}" method="POST" style="display:inline;">
          @csrf
          @method('DELETE')
          <button class="btn btn-delete" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
        </form>
      </td>
    </tr>
    @endforeach

    @if($prodis->isEmpty())
      <tr><td colspan="4" style="text-align:center;color:gray;">Belum ada data Prodi.</td></tr>
    @endif
  </table>
</body>
</html>
