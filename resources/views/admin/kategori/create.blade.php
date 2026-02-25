<!DOCTYPE html>
<html>
<head>
    <title>Edit Kategori</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .wrapper {
            max-width: 500px;
            margin: 70px auto;
            background: #ffffff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #444;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 14px;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        input[type="text"]:focus,
        textarea:focus {
            border-color: #3498db;
            box-shadow: 0 0 6px rgba(52,152,219,0.3);
            outline: none;
        }

        textarea {
            min-height: 110px;
            resize: none;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background: #2980b9;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 18px;
            text-decoration: none;
            color: #555;
            font-size: 14px;
        }

        .back:hover {
            color: #000;
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .wrapper {
                margin: 30px 15px;
                padding: 25px;
            }
        }
    </style>
</head>
<body>

<div class="wrapper">
    <h1>Edit Kategori</h1>

    <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" value="{{ $kategori->nama_kategori }}" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi">{{ $kategori->deskripsi }}</textarea>

        <button type="submit" class="btn">Update</button>
    </form>

    <a href="{{ route('kategori.index') }}" class="back">← Kembali</a>
</div>

</body>
</html>