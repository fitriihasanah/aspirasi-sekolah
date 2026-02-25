<!DOCTYPE html>
<html>
<head>
    <title>Kelola Kategori</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #eef2f3, #dfe9f3);
            margin: 0;
            padding: 0;
        }

        .wrapper {
            width: 95%;
            max-width: 1050px;
            margin: 60px auto;
            background: #ffffff;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
        }

        h1 {
            margin-bottom: 25px;
            color: #2d3436;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn-add {
            background: #6c5ce7;
            color: white;
            padding: 10px 18px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s ease;
        }

        .btn-add:hover {
            background: #4834d4;
            transform: translateY(-2px);
        }

        .alert {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 12px;
        }

        thead {
            background: #6c5ce7;
            color: white;
        }

        th, td {
            padding: 14px;
            text-align: left;
        }

        tbody tr {
            border-bottom: 1px solid #eee;
            transition: 0.3s;
        }

        tbody tr:hover {
            background: #f8f9ff;
        }

        .btn-edit {
            color: #0984e3;
            text-decoration: none;
            font-weight: 500;
            margin-right: 8px;
        }

        .btn-edit:hover {
            text-decoration: underline;
        }

        .btn-delete {
            background: #d63031;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-delete:hover {
            background: #b71c1c;
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            text-decoration: none;
            color: #636e72;
            transition: 0.3s;
        }

        .back-link:hover {
            color: #000;
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            th, td {
                padding: 10px;
                font-size: 13px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
    </style>
</head>
<body>

<div class="wrapper">

    <div class="header">
        <h1>Kelola Kategori</h1>
        <a href="{{ route('kategori.create') }}" class="btn-add">+ Tambah Kategori</a>
    </div>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kategori as $index => $k)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $k->nama_kategori }}</td>
                <td>{{ $k->deskripsi }}</td>
                <td>
                    <a href="{{ route('kategori.edit', $k->id) }}" class="btn-edit">Edit</a>

                    <form action="{{ route('kategori.destroy', $k->id) }}" 
                          method="POST" 
                          style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="btn-delete"
                                onclick="return confirm('Hapus kategori ini?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('admin.dashboard') }}" class="back-link">← Kembali ke Dashboard</a>

</div>

</body>
</html>