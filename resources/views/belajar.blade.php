<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>hitung rata rata nilai</h1>
    <form action="{{ route('belajar.hitung') }}" method="post">
        @csrf
        <label>nama</label>
        <input type="text" name="nama" id="">
        </br>
        <label>nilai 1</label>
        <input type="number" name="nilai1" id="">
        </br>
        <label>nilai 2</label>
        <input type="number" name="nilai2" id="">
        </br>
        <label>nilai 3</label>
        <input type="number" name="nilai3" id="">
        </br>
        <button type="submit">hitung</button>
    </form>

    </br>
    <table>
        <thead>
            <tr>
                <th>nama</th>
                <th>nilai1</th>
                <th>nilai2</th>
                <th>nilai3</th>
                <th>rata2</th>
            </tr>
        </thead>
        <tbody>

        </tbody>
    </table>
</body>

</html>
