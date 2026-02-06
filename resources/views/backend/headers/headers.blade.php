<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <!-- Box Icons  -->
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="{{ asset('assets/backend/css/style.css') }}">



    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <div class="sidebar close">
        <!-- ========== Logo ============  -->
        <a href="#" class="logo-box">
            <img src="{{ asset('assets/backend/img/nuslogoooo.png') }}" alt="" class="bx bxl-xing logo-ukm ms-1">
            <div class="logo-name ">National <br> University of <br> Singapore</div>
        </a>

        <!-- ========== List ============  -->
        <ul class="sidebar-list">
            <!-- -------- Non Dropdown List Item ------- -->
            <li>
                <div class="title">
                    <a href="{{ route('dashboard') }}" class="link">
                        <i class='bx bx-grid-alt'></i>
                        <span class="name">Dashboard</span>
                    </a>
                    <!-- <i class='bx bxs-chevron-down'></i> -->
                </div>
                <div class="submenu">
                    <a href="{{ route('dashboard') }}" class="link submenu-title">Dashboard</a>
                    <!-- submenu links here  -->
                </div>
            </li>

            <li class="dropdown">
                <div class="title">
                    <a href="#" class="link">
                        <i class="bi bi-person-square"></i>
                        <span class="name">Admission of <br> new students</span>
                    </a>
                    <i class='bx bxs-chevron-down'></i>
                </div>
                <div class="submenu">
                    @if (isset($resultQuiz) && $resultQuiz->status == 'Lulus')
                    <a href="" class="link">Result Exam</a>
                    @else
                    <span href="" class="link  disabled" aria-disabled="true">Result Exam</span>
                    @endif
                    <a href="" class="link">Registrant Data</a>
                    <a href="#" class="link">exam information</a>
                    <a href="#" class="link">Other Information</a>
                </div>
            </li>
            <li style="margin-top: 280px;">
                <div class="title">
                    <a href="#" class="link">
                        <i class="bi bi-box-arrow-left"></i>
                        <span class="name">Logout</span>
                    </a>
                    <!-- <i class='bx bxs-chevron-down'></i> -->
                </div>
                <div class="submenu">
                    <a href="#" class="link submenu-title">Logout</a>
                    <!-- submenu links here  -->
                </div>
            </li>
        </ul>
    </div>

    <!-- ============= Home Section =============== -->
    <section class="home">
        <div class="toggle-sidebar">
            <i class='bx bx-menu'></i>
        </div>
        <div class="people">
            <div class="gambar d-flex align-items-center">
                <img src="{{ asset('assets/backend/img/person.png') }}" alt="">
                <p class="ms-2 mt-3">{{ Auth::user()->name }}</p>
            </div>
        </div>
    </section>




    @yield('content')


    <!-- Link JS -->
    <script src="{{ asset('assets/backend/js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>


</html>
