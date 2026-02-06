<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Afacad:ital,wght@0,400..700;1,400..700&family=Host+Grotesk:ital,wght@0,300..800;1,300..800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('assets/backend/css/style1.css') }}">
</head>

<body class="body-exam">



    <div class="container exam">
        <div class="gambarimg">
            <img src="{{ asset('assets/img/nuslogoooo.png') }}" alt="">
        </div>
        <div class="tulisanlagi">
            National University of Singapore <br>
            Online Exam
        </div>
        <div class="tulisan">
            <h1>good luck and don't forget to pray</h1>
        </div>
        <div class="tombolbutton">
            <a href="{{ route('quiz') }}" class="btn btn-success">Mulai Ujian</a>
        </div>
    </div>

</body>

</html>