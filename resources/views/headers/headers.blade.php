<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NUS</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css" integrity="sha512-17EgCFERpgZKcm0j0fEq1YCJuyAWdz9KUtv1EjVuaOz8pDnh/0nZxmU6BBXwaaxqoi9PQXnRWqlcDB027hgv9A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css" integrity="sha512-yHknP1/AwR+yx26cB1y0cjvQUMvEa2PFzt1c9LlS4pRQ5NOTZFWbhBig+X9G9eYW/8m0/4OXNx8pxJ6z57x0dw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <div class="header">
        <div class="logo">
            <div>
                <img src="{{ asset('assets/img/nus_logo_full-horizontal-removebg-preview.png') }}" alt="">
            </div>
        </div>
            <nav class="navbar">
                <ul>
                    <li><a href="/home">Home</a></li>
                    <li><a href="/about">About Us</a></li>
                    <li><a href="/visimisi">Vision&Mision</a></li>
                    <li><a href="/facilities">Facilities</a></li>
                    <li><a href="/admission">Admisiion</a> </li>
                    <li><a href="/register">SignUp</a></li>
                </ul>
            </nav>
    </div>

    @yield('content')



        <footer>
            <div class="footer">
                <div class="row university">
                    <div class="col-md-4 university1">
                        <img src="{{ asset('assets/img/shield.png') }}" alt="">
                        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Ipsum repudiandae nam repellendus voluptate at voluptatem tempora accusamus, officiis magni quo saepe, </p>
                        <div class="social-media">
                            <i class="bi bi-instagram"></i>
                            <i class="bi bi-facebook"></i>
                            <i class="bi bi-twitter"></i>
                            <i class="bi bi-youtube"></i>
                        </div>
                    </div>
                    <div class="col-md-4 university1">
                        <h1>Navigation</h1>
                        <ul>
                            <li><a href="/home">Home</a></li>
                            <li><a href="/about">About Us</a></li>
                            <li><a href="/visimisi">Vision&Mision</a></li>
                            <li><a href="/facilities">Facilities</a></li>
                            <li><a href="/admission">Admisiion</a> </li>
                            <li><a href="/register">SignUp</a></li>
                        </ul>
                    </div>
                    <div class="col-md-4 university1">
                        <h1>Contact Us</h1>
                        <p><i class="bi bi-geo-alt-fill">Address : 
                            3rd Storey, Unit 03-03
                            Shaw Foundation Alumni House
                            11 Kent Ridge Drive
                            Singapore 119244</i></p>
                            <p><i class="bi bi-telephone-fill">Phone : +65 6516 6666</i></p>
                        <p><i class="bi bi-envelope-fill">Email : ces@nus.edu.sg.</i></p>
                        {{-- <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.7966756223514!2d103.77381897460074!3d1.2966425986910455!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31da1a56784202d9%3A0x488d08d6c1f88d6b!2sUniversitas%20Nasional%20Singapura!5e0!3m2!1sid!2sid!4v1736474318856!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe> --}}
                    </div>
                </div>
            </div>
            <div class="copyright">
                <p>Copyright &copy; National University of Singapore  All Rights Reserved. Website developed dy Muhamad Ripaldi 2025</p>
             </div>
        </footer>


    




    



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js" integrity="sha512-HGOnQO9+SP1V92SrtZfjqxxtLmVzqZpjFFekvzZVWoiASSQgSr4cw9Kqd2+l8Llp4Gm0G8GIFJ4ddwZilcdb8A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> 
<script type="text/javascript" src="//code.jquery.com/jquery-1.11.0.min.js"></script>
<script type="text/javascript" src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

<script>
$('.slick-bg').slick({
  dots: true,
  infinite: true,
  speed: 500,
  fade: true,
  cssEase: 'linear',
  autoplay: true,        
  autoplaySpeed: 5000    
});


$('.slick-artikel').slick({
  dots: true,
  infinite: true,
  slidesToShow: 3,
  slidesToScroll: 3,
  
});

</script>
</body>
</html>