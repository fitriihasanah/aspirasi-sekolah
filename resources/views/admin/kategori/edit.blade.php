<!DOCTYPE html>
<html>
<head>
    <title>Detail Aspirasi</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f1f3f6;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            max-width: 900px;
            margin: 40px auto;
        }

        .card {
            background: #ffffff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        h3 {
            margin-bottom: 15px;
            color: #444;
        }

        .info p {
            margin: 8px 0;
            color: #555;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .dikirim {
            background-color: #ffe082;
            color: #8a6d1d;
        }

        .diproses {
            background-color: #64b5f6;
            color: #0d47a1;
        }

        .selesai {
            background-color: #81c784;
            color: #1b5e20;
        }

        ul {
            padding-left: 20px;
        }

        ul li {
            margin-bottom: 10px;
            color: #555;
        }

        .empty {
            color: #888;
            font-style: italic;
        }

        .btn {
            display: inline-block;
            margin-top: 15px;
            padding: 8px 15px;
            background-color: #4a69bd;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: #1e3799;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Detail Aspirasi</h1>

    <div class="card">
        <h3>{{ $aspirasi->judul }}</h3>

        <div class="info">
            <p><strong>Kategori:</strong> 
                {{ optional($aspirasi->kategori)->nama_kategori ?? 'Kategori tidak ditemukan' }}
            </p>

            <p><strong>Isi Aspirasi:</strong><br>
                {{ $aspirasi->isi }}
            </p>

            <p>
                <strong>Status:</strong>
                <span class="badge {{ $aspirasi->status }}">
                    {{ $aspirasi->status }}
                </span>
            </p>

            <p><strong>Dikirim pada:</strong> 
                {{ $aspirasi->created_at->format('d M Y H:i') }}
            </p>
        </div>
    </div>

    <div class="card">
        <h3>Feedback dari Admin</h3>

        @if($aspirasi->feedback->count() > 0)
            <ul>
                @foreach($aspirasi->feedback as $fb)
                    <li>
                        <strong>{{ $fb->created_at->format('d M Y H:i') }}</strong><br>
                        {{ $fb->isi_feedback }}
                    </li>
                @endforeach
            </ul>
        @else
            <p class="empty">Belum ada feedback dari admin.</p>
        @endif
    </div>

    <div class="card">
        <h3>Progress Update</h3>

        @if($aspirasi->progress->count() > 0)
            <ul>
                @foreach($aspirasi->progress as $p)
                    <li>
                        <strong>{{ $p->created_at->format('d M Y H:i') }}</strong><br>
                        {{ $p->keterangan }}
                    </li>
                @endforeach
            </ul>
        @else
            <p class="empty">Belum ada update progres.</p>
        @endif
    </div>

    <a href="{{ route('siswa.dashboard') }}" class="btn">
        Kembali ke Dashboard
    </a>

</div>

</body>
</html>