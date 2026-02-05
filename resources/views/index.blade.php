<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Perpustakaan</title>

    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">

    <style>
        body {
            background-color: #fffff0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /*navbar*/
        .navbar {
            background-color: #061932;
            padding: 12px 40px;
        }

        .navbar-brand {
            font-weight: 600;
            color: #fff !important;
            font-size: 25px;
        }

        .nav-link {
            color: #eaeaea !important;
            margin-left: 15px;
            font-weight:400 ;
        }

        .nav-link:hover {
            color: #abd0ff !important;
        }

        /*konten*/
        .container-content {
            padding: 30px 40px;
        }

        .page-title {
            font-weight: 600;
            margin-bottom: 20px;
            color: #212529;
        }

        .content {
            background-color: #ffffff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

    <!--navbar-->
    <nav class="navbar navbar-expand-lg">
        <a class="navbar-brand" href="/perpus">Perpustakaan</a>

        <div class="collapse navbar-collapse show">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/perpus">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="/perpus/siswa">Siswa</a></li>
                <li class="nav-item"><a class="nav-link" href="/perpus/penulis">Penulis</a></li>
                <li class="nav-item"><a class="nav-link" href="/perpus/penerbit">Penerbit</a></li>
                <li class="nav-item"><a class="nav-link" href="/perpus/buku">Buku</a></li>
                <li class="nav-item"><a class="nav-link" href="/perpus/petugas">Petugas</a></li>
                <li class="nav-item"><a class="nav-link" href="/perpus/pinjam">Pinjam</a></li>
            </ul>
        </div>
    </nav>

    <!--konten-->
    <div class="container-content">
        <div class="content">
            @yield('konten')
        </div>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
