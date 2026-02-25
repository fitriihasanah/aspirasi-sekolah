<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Aspirasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #a78bfa, #7c3aed);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .card {
            background: white;
            width: 480px;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            color: #5b21b6;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: 500;
            color: #444;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            border-radius: 10px;
            border: 1px solid #ddd;
            transition: 0.3s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #7c3aed;
            outline: none;
            box-shadow: 0 0 6px rgba(124,58,237,0.4);
        }

        textarea {
            resize: none;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            border-radius: 10px;
            border: none;
            background: #7c3aed;
            color: white;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #5b21b6;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 18px;
            text-decoration: none;
            color: #7c3aed;
            font-weight: 500;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media(max-width: 600px) {
            .card {
                width: 100%;
                padding: 25px;
            }
        }

    </style>
</head>
<body>

<div class="card">

    <h1>Tambah Aspirasi</h1>

    <form action="{{ route('siswa.aspirasi.store') }}" method="POST">
        @csrf

        <label>Kategori</label>
        <select name="kategori_id" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($kategori as $k)
                <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
            @endforeach
        </select>

        <label>Judul</label>
        <input type="text" name="judul" required>

        <label>Isi Aspirasi</label>
        <textarea name="isi" rows="5" required></textarea>

        <button type="submit">Kirim Aspirasi</button>
    </form>

    <a href="{{ route('siswa.dashboard') }}" class="back-link">
        ← Kembali ke Dashboard
    </a>

</div>

</body>
</html>