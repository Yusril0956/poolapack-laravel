<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    halo {{ $nama }} ini hasilnya
    <p>rata rata nilai kamu adalah {{ $avg }}</p>
    <a href="{{ route('belajar.index') }}">kembali</a>
</body>

</html>
