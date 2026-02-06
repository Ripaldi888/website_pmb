@extends('headers.headers')

@section('content')

<div class="admission">
    <div class="content">
        <h1>Admission</h1>
    </div>
</div>


<div class="programmes container">
    <div class="row programmes1">
        <div class="programmes2">
            <h1>Programmes</h1>
            <p>At NUS, we believe that knowledge and research can, and should, be used to improve lives. To empower our students, we've pioneered some of the most innovative programmes available today. <br> <br>
                Choose from our wide-ranging multi-disciplinary curricula, including over 70 joint, concurrent and double degree programmes established with the world’s leading universities.</p>
        </div>
    </div>
</div>



<div class="undergraduate container">
    <div class="row undergraduate1">
        <div class="undergraduate2">
            <h1>EXPLORE OUR UNDERGRADUATE PROGRAMMES
            </h1>
            <p>Our programmes are organised to offer deep knowledge in various subject matters. But we also give you the freedom to go interdisciplinary or multidisciplinary – and even encourage it. Unleash your imagination and thirst for learning.</p>
        </div>
        <div class="undergraduate3 col-md-3 d-flex justify-content-center flex-column">
            <img src="{{ asset('assets/img/business-(1).jpg') }}" alt="">
            <div class="undergraduate4">
            <p>NUS Business School</p>
        </div>
        </div>
        <div class="undergraduate3 col-md-3 d-flex justify-content-center flex-column">
            <img src="{{ asset('assets/img/computing-(1).jpg') }}" alt="">
            <div class="undergraduate4">
            <p>School Of Computing</p>
        </div>
        </div>
        <div class="undergraduate3 col-md-3 d-flex justify-content-center flex-column">
            <img src="{{ asset('assets/img/dentistry-(1).jpg') }}" alt="">
            <div class="undergraduate4">
            <p>Faculty Of Dentistry</p>
        </div>
        </div>
        <div class="undergraduate3 col-md-3 d-flex justify-content-center flex-column">
            <img src="{{ asset('assets/img/cde-(2).jpg') }}" alt="">
            <div class="undergraduate4">
            <p>College of Design & <br> Engineering</p>
        </div>
        </div>
        <div class="undergraduate3 col-md-3 d-flex justify-content-center flex-column">
            <img src="{{ asset('assets/img/medicine-(3).jpg') }}" alt="">
            <div class="undergraduate4">
            <p>Yong Loo Lin <br> School of Medicine</p>
        </div>
        </div>
        <div class="undergraduate3 col-md-3 d-flex justify-content-center flex-column">
            <img src="{{ asset('assets/img/nus-college-(2).jpg') }}" alt="">
            <div class="undergraduate4">
            <p>NUS College</p>
        </div>
        </div>
        <div class="undergraduate3 col-md-3 d-flex justify-content-center flex-column">
            <img src="{{ asset('assets/img/music-(1).jpg') }}" alt="">
            <div class="undergraduate4">
            <p>Yong Siew Toh <br> Conservatory of Music</p>
        </div>
        </div>
        <div class="undergraduate3 col-md-3 d-flex justify-content-center flex-column">
            <img src="{{ asset('assets/img/pharmacy-(2).png')  }}" alt="">
            <div class="undergraduate4">
            <p>Pharmacy</p>
        </div>
        </div>
        <div class="undergraduate3 col-md-3 d-flex justify-content-center flex-column">
            <img src="{{ asset('assets/img/chs2-(2).png') }}" alt="">
            <div class="undergraduate4">
            <p>College of Humanities & Sciences</p>
        </div>
        </div>
        <div class="undergraduate3 col-md-3 d-flex justify-content-center flex-column">
            <img src="{{ asset('assets/img/nursing.png') }}" alt="">
            <div class="undergraduate4">
            <p>Alice Lee Centre of Nursing Studies</p>
        </div>
        </div>
    </div>
</div>


{{-- <div class="procedure container">
    <div class="row procedure1">
        <div class="procedure3">
            <h1>Registration Procedure NUS
            </h1>
        </div>
        <div class="col-md-12 procedure2">
                <h1>01</h1>
                <p>Create Account in Registration at Website</p>
        </div>
        <div class="col-md-12 procedure2">
                <h1>02</h1>
                <p>Enter email and password</p>
        </div>
        <div class="col-md-12 procedure2">
                <h1>03</h1>
                <p>Wait for account clarification</p>
        </div>
        <div class="col-md-12 procedure2">
                <h1>04</h1>
                <p>Login using the account provided</p>
        </div>
        <div class="col-md-12 procedure2">
                <h1>05</h1>
                <p>Complete online exams with above average scores</p>
        </div>
        <div class="col-md-12 procedure2">
                <h1>06</h1>
                <p>If you have finished the exam, please fill in the registration form completely and correctly.</p>
        </div>

</div>
</div> --}}



<div class="procedure container">
    <div class="procedure1 row">
        <div class="procedure3">
            <h1>Registration Procedure NUS
            </h1>
        </div>
        <div class="procedure4 col-md-4">
            <i class="bi bi-1-circle-fill"></i>
                <h1>Online <br> Registration</h1>
                <ul>
                <li><p>Create Account in Registration at Website</p></li>
                <li><p>Register with Email</p></li>
            </ul>
        </div>
        <div class="procedure4 col-md-4">
            <i class="bi bi-2-circle-fill"></i>
                <h1>Account <br> Verification</h1>
                <ul>
                <li><p>Wait for account clarification</p></li>
            </ul>
        </div>
        <div class="procedure4 col-md-4">
            <i class="bi bi-3-circle-fill"></i>
                <h1>Login <br> Using Account</h1>
                <ul>
                <li><p>Login Using the Account Provided</p></li>
            </ul>
        </div>
        <div class="procedure4 col-md-4">
            <i class="bi bi-4-circle-fill"></i>
                <h1>Online <br> Exam</h1>
                <ul>
                <li><p>Complete Online Exams With Above Average Scores</p></li>
            </ul>
        </div>
        <div class="procedure4 col-md-4">
            <i class="bi bi-5-circle-fill"></i>
                <h1>Registration <br> Form</h1>
                <ul>
                <li><p>Complete Registration Form</p></li>
                <li><p>Fill in Registration Form Completely and Correctly</p></li>
            </ul>
        </div>
        <div class="procedure4 col-md-4">
            <i class="bi bi-6-circle-fill"></i>
                <h1>Re-registration</h1>
                <ul>
                <li><p>Re-register by going directly to NUS</p></li>
                <li><p>Finish</p></li>
            </ul>
        </div>
    </div>
</div>


@endsection