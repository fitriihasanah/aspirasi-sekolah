<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f1f5f9;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(90deg, #2563eb, #1e3a8a);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            font-weight: 600;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }

        .container {
            padding: 30px;
        }

        /* Card */
        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        h3 {
            margin-bottom: 15px;
            color: #1e293b;
        }

        /* Statistik */
        .stats {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .stat-box {
            flex: 1;
            min-width: 200px;
            background: #2563eb;
            color: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
        }

        .stat-box h2 {
            font-size: 28px;
        }

        /* Form */
        form input, form select {
            padding: 8px 10px;
            margin-right: 10px;
            margin-bottom: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        form button {
            padding: 8px 15px;
            background: #2563eb;
            border: none;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }

        form button:hover {
            background: #1e40af;
        }

        .reset-btn {
            text-decoration: none;
            margin-left: 10px;
            color: #dc2626;
            font-weight: 500;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table thead {
            background: #2563eb;
            color: white;
        }

        table th, table td {
            padding: 12px;
            text-align: center;
        }

        table tbody tr {
            border-bottom: 1px solid #eee;
        }

        table tbody tr:hover {
            background: #f8fafc;
        }

        .detail-btn {
            padding: 6px 10px;
            background: #22c55e;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
        }

        .detail-btn:hover {
            background: #16a34a;
        }

        .menu-admin a {
            display: inline-block;
            padding: 8px 15px;
            background: #0ea5e9;
            color: white;
            border-radius: 6px;
            text-decoration: none;
        }

        .menu-admin a:hover {
            background: #0284c7;
        }

        @media(max-width: 768px){
            .stats {
                flex-direction: column;
            }
        }

    </style>
</head>
<body>

    <div class="navbar">
        <h2>Admin Dashboard</h2>
        <div>
            {{ Auth::user()->name }} |
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Logout
            </a>
        </div>
    </div>

    <div class="container">

        <!-- Statistik -->
        <div class="stats">
            <div class="stat-box">
                <p>Total Aspirasi</p>
                <h2>{{ $aspirasi->count() }}</h2>
            </div>
            <div class="stat-box" style="background:#16a34a;">
                <p>Total Kategori</p>
                <h2>{{ $kategori->count() }}</h2>
            </div>
        </div>

        <!-- Filter -->
        <div class="card">
            <h3>Filter Aspirasi</h3>
            <form method="GET" action="{{ route('admin.dashboard') }}">

                <input type="date" name="tanggal" value="{{ request('tanggal') }}">

                <select name="kategori_id">
                    <option value="">Semua Kategori</option>
                    @foreach($kategori as $k)
                        <option value="{{ $k->id }}"
                            {{ request('kategori_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                <input type="text" name="nama_siswa"
                       value="{{ request('nama_siswa') }}"
                       placeholder="Cari nama siswa">

                <button type="submit">Filter</button>
                <a href="{{ route('admin.dashboard') }}" class="reset-btn">Reset</a>
            </form>
        </div>

        <!-- Table -->
        <div class="card">
            <h3>Daftar Aspirasi</h3>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Pengirim</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($aspirasi as $index => $a)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $a->judul }}</td>
                        <td>{{ $a->user->name ?? '-' }}</td>
                        <td>{{ $a->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $a->status }}</td>
                        <td>{{ $a->created_at->format('d-m-Y') }}</td>
                        <td>
                            <a href="{{ route('admin.aspirasi.detail', $a->id) }}"
                               class="detail-btn">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Tidak ada data ditemukan</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <!-- Menu -->
        <div class="card menu-admin">
            <h3>Menu Admin</h3>
            <a href="{{ route('kategori.index') }}">Kelola Kategori</a>
        </div>

    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>

</body>
</html>