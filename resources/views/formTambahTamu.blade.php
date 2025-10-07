<!DOCTYPE html>
<html>
<head>
    <title>Form tambah tamu</title>
</head>
<body>
    <h2>Input Tamu</h2>
    <form action="/prosesTambah" method="post">
    @csrf
    <label for="">Nama:</label>
    <input type="text" name="nama"> <br><br>

    <label for="">Alamat:</label>
    <textarea name="alamat"></textarea> <br><br>

    <button type="submit">Kirim</button>

    </form>
</body>