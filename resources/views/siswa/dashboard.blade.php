<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Siswa</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    display: flex;
    min-height: 100vh;
    background: #f1f5f9;
}

/* Sidebar */
.sidebar {
    width: 230px;
    background: linear-gradient(180deg, #1e3a8a, #2563eb);
    color: white;
    padding: 25px 20px;
}

.sidebar h2 {
    margin-bottom: 30px;
    font-size: 20px;
}

.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 10px;
    transition: 0.3s;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.2);
}

/* Main */
.main {
    flex: 1;
    padding: 30px;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.header h1 {
    color: #1e293b;
}

.logout {
    text-decoration: none;
    color: #dc2626;
    font-weight: 500;
}

.logout:hover {
    text-decoration: underline;
}

/* Statistik */
.stats {
    display: flex;
    gap: 20px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.stat-card {
    flex: 1;
    min-width: 200px;
    background: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
}

.stat-card h3 {
    margin-bottom: 5px;
    color: #2563eb;
}

/* Table Card */
.card {
    background: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

thead {
    background: #2563eb;
    color: white;
}

th, td {
    padding: 12px;
    text-align: center;
}

tbody tr {
    border-bottom: 1px solid #eee;
}

tbody tr:hover {
    background: #f8fafc;
}

/* Status Badge */
.status {
    padding: 5px 10px;
    border-radius: 20px;
    color: white;
    font-size: 13px;
}

.dikirim { background: #64748b; }
.diproses { background: #f59e0b; }
.selesai { background: #16a34a; }

/* Button */
.btn {
    display: inline-block;
    padding: 8px 15px;
    background: #2563eb;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-size: 14px;
    margin-bottom: 15px;
    transition: 0.3s;
}

.btn:hover {
    background: #1e40af;
}

.detail-link {
    color: #2563eb;
    text-decoration: none;
    font-weight: 500;
}

.detail-link:hover {
    text-decoration: underline;
}

/* Responsive */
@media(max-width: 768px){
    body {
        flex-direction: column;
    }
    .sidebar {
        width: 100%;
    }
}
</style>
</head>
<body>

<div class="sidebar">
    <h2>Menu Siswa</h2>
    <a href="{{ route('siswa.dashboard') }}">Dashboard</a>
    <a href="{{ route('siswa.aspirasi.create') }}">Tambah Aspirasi</a>
</div>

<div class="main">

    <div class="header">
        <h1>Dashboard Siswa</h1>
        <div>
            {{ Auth::user()->name }} |
            <a href="{{ route('logout') }}" class="logout"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
               Logout
            </a>
        </div>
    </div>

    <div class="stats">
        <div class="stat-card">
            <h3>Total Aspirasi</h3>
            <p>{{ $aspirasi->count() }}</p>
        </div>
    </div>

    <a href="{{ route('siswa.aspirasi.create') }}" class="btn">
        + Tambah Aspirasi Baru
    </a>

    <div class="card">
        <h3>Daftar Aspirasi Anda</h3>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            @foreach($aspirasi as $index => $a)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $a->judul }}</td>
                    <td>{{ optional($a->kategori)->nama_kategori ?? 'Kategori tidak ditemukan' }}</td>
                    <td>
                        <span class="status {{ $a->status }}">
                            {{ ucfirst($a->status) }}
                        </span>
                    </td>
                    <td>{{ $a->created_at->format('d-m-Y') }}</td>
                    <td>
                        <a href="{{ route('siswa.aspirasi.detail', $a->id) }}" class="detail-link">
                            Detail
                        </a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

</div>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
@csrf
</form>

</body>
</html>