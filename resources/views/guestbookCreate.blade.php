<!DOCTYPE html>
<html>
<head>
    <title>Form Buku Tamu</title>
    <style>
        form {
            max-width: 500px;
            margin: 20px 0;
        }
        label {
            display: block;
            margin-top: 10px;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }
        button {
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h2>Isi Buku Tamu</h2>
    <form action="/guestbookCreate" method="POST">
        @csrf
        <div>
            <label for="nama">Nama:</label>
            <input type="text" id="nama" name="nama" required>
        </div>

        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div>
            <label for="komentar">Komentar:</label>
            <textarea id="komentar" name="komentar" rows="4" required></textarea>
        </div>

        <button type="submit">Simpan</button>
    </form>
    
    <br>
    <a href="/guestbook">← Kembali ke Daftar Tamu</a>
</body>
</html>