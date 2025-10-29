<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Mahasiswa</title>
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
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #1e4b7a;
            color: white;
        }
        tr:hover {
            background-color: #f1f5ff;
        }
        a, button {
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 4px;
            color: white;
        }
        .btn-add {
            background-color: #2d6cdf;
        }
        .btn-edit {
            background-color: #f0ad4e;
        }
        .btn-delete {
            background-color: #d9534f;
            border: none;
        }
        .message {
            padding: 10px;
            background: #dff0d8;
            color: #3c763d;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>
<body>
    <div class="top-bar">
        <h1>📚 Daftar Mahasiswa</h1>
        <a href="{{ route('mahasiswa.create') }}" class="btn-add">+ Tambah Mahasiswa</a>
    </div>

    @if(session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    <table>
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Program Studi</th>
            <th>Aksi</th>
        </tr>
        @forelse($mahasiswas as $index => $m)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $m->nim }}</td>
            <td>{{ $m->nama }}</td>
            <td>{{ $m->prodi->nama }}</td>
            <td>
                <a href="{{ route('mahasiswa.edit', $m->id) }}" class="btn-edit">Edit</a>
                <form action="{{ route('mahasiswa.destroy', $m->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn-delete" onclick="return confirm('Hapus data ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="text-align:center;">Belum ada data mahasiswa.</td>
        </tr>
        @endforelse
    </table>
</body>
</html>
