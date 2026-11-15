<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Page</title>
</head>
<body>
    <form action="{{ route('auth.add') }}" method="post">
        @csrf
        <label for="nama">Nama: </label>
        <input type="text" name="nama">

        <label for="nim">NIM: </label>
        <input type="number" name="nim">

        <label for="kampus">Kampus: </label>
        <input type="text" name="kampus">

        <label for="divisi">Divisi: </label>
        <input type="text" name="divisi">

        <label for="no_hp">No.Hp: </label>
        <input type="text" name="no_hp">

        <label for="detail">Detail: </label>
        <input type="text" name="detail">

        <button type="submit">Daftar!</button>
    </form>
</body>
</html>