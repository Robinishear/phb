<!-- Google Fonts (Hind Siliguri) -->
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@500&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Hind Siliguri', sans-serif;
    }

    .apply-section {
        position: relative;
        padding: 50px 0;
        background-color: blue;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }

    /* Overlay */
    .apply-section::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        width: 100%;
        background-color: #EFF6FF; /* Hints of transparency */
        z-index: 1;
    }

    .apply-section .container-fluid {
        position: relative;
        z-index: 2;
    }

    .apply-section .col-custom {
        padding: 30px;
        border-radius: 10px;
        color: #fff;
        margin-bottom: 30px;
        margin: 0 15px;
    }

    .bg-indigo {
        background-color: #3f51b5;
    }

    .bg-green {
        background-color: #4caf50;
    }

    .bg-orange {
        background-color: #ff9800;
    }

    .apply-section a.btn {
        margin-top: 10px;
    }

    @media (max-width: 767.98px) {
        .apply-section .col-custom {
            margin: 15px auto;
        }
    }
</style>

<div class="text-center apply-section">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <!-- Column 1 -->
            <div class="col-lg-3 col-md-5 col-sm-10 col-custom bg-indigo">
                <h4>Register Your Institute</h4>
                <p>Join our system as an institute and offer courses to students.</p>
                <a href="registration.php" class="btn btn-light px-4 py-2">Apply Institute</a>
            </div>

            <!-- Column 2 -->
            <div class="col-lg-3 col-md-5 col-sm-10 col-custom bg-green">
                <h4>Student Result</h4>
                <p>Any student can check their exam results directly.</p>
                <a href="student-result.php" class="btn btn-light px-4 py-2">Student Result</a>
            </div>

            <!-- Column 3 -->
            <div class="col-lg-3 col-md-5 col-sm-10 col-custom bg-orange">
                <h4>Search Courses</h4>
                <p>Find your preferred course online and see the details easily.</p>
                <a href="courses.php" class="btn btn-light px-4 py-2">Browse Courses</a>
            </div>
        </div>
    </div>
</div>
