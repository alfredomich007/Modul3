<!DOCTYPE html>
<html>
<head>
    <title>Daftar Tamu</title>
</head>
<body>
    <h2>Daftar Buku Tamu</h2>

    @if(!empty($guests))
        <table border="1">
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Komentar</th>
                <th>Waktu</th>
            </tr>
            @foreach($guests as $guest)
            <tr>
                <td>{{ $guest['nama'] }}</td>
                <td>{{ $guest['email'] }}</td>
                <td>{{ $guest['komentar'] }}</td>
                <td>{{ $guest['waktu'] }}</td>
            </tr>
            @endforeach
        </table>
    @else
        <p>Belum ada data tamu.</p>
    @endif

    <br>
    <a href="/guestbook/create">Tambah Tamu</a>
</body>
</html>