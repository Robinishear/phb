<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Dashboard - BYTI</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="../branch/css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

<body>  
<!-- Sidebar -->
<body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="dashboard.php">NCTU</a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#sidenavAccordion"><i class="fas fa-bars"></i></button>

            <!-- Navbar Search-->
            <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
                <div class="input-group">
                    <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" />
                    <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
                </div>
            </form>


            <!-- Navbar-->
                <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                    <li class="nav-item">
                        <a class="btn btn-outline-light" href="logout.php">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                        </a>
                    </li>
                </ul>

        </nav>


        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Admin Dashboard</div>
                            <a class="nav-link" href="../admin/dashboard.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            <a class="nav-link" href="profile.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                                Profile
                            </a>

                            <a class="nav-link" href="student-register.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                                Student Registration
                            </a>
                            <a class="nav-link" href="approve-certificate.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                                Approve Certificate
                            </a>
                            <a class="nav-link" href="student-list.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                                Student List
                            </a>
                            <a class="nav-link" href="view_branch.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                                Branch List
                            </a>
                            <a class="nav-link" href="approve_branch.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                                Branch Request
                            </a>
                           <!-- Add All Toogle Code 2025 --> 
                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseAddAll" aria-expanded="false" aria-controls="collapseAddAll">
                                    <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                                    Add All
                                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                </a>
                                <div class="collapse" id="collapseAddAll" aria-labelledby="headingAddAll" data-bs-parent="#sidenavAccordion">
                                    <nav class="sb-sidenav-menu-nested nav">
                                        <a class="nav-link" href="../admin/courses.php">Add Course</a>
                                        <a class="nav-link" href="../admin/session_add.php">Add Session</a>
                                        <a class="nav-link" href="../admin/qualification_add.php">Add Education</a>
                                        <a class="nav-link" href="../admin/duration_add.php">Add Duration</a>
                                        <a class="nav-link" href="../admin/location_add.php">Add Location</a>
                                        <a class="nav-link" href="question.php">Add Question</a>
                                        <a class="nav-link" href="../admin/suggestion.php">Add Suggestion</a>
                                        <a class="nav-link" href="../admin/omr.php">Add OMR Sheet</a>         
                                    </nav>
                            </div>

                            <a class="nav-link" href="../admin/notice.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                                Notice Board
                            </a>

                            <!-- Website Toogle Code 2025 -->
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseWebsite" aria-expanded="false" aria-controls="collapseWebsite">
                                <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                                Website
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseWebsite" aria-labelledby="headingWebsite" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="f-header.php">Header</a>
                                    <a class="nav-link" href="f-banner.php">Banner</a>
                                    <a class="nav-link" href="f-about.php">About</a>
                                    <a class="nav-link" href="f-vc-message.php">Vice President</a>
                                    <a class="nav-link" href="f-about.php">About</a>
                                    <a class="nav-link" href="f-news.php">News</a>
                                     
                                    <a class="nav-link" href="f-footer.php">Footer</a>
                                </nav>
                            </div> 
                            
                            <a class="nav-link" href="../admin/changePassword.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                                Change Password
                            </a>

                             
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Developed by:</div>
                        Masud Rana - 01924252627
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>


<script src="../branch/js/scripts.js"></script>



<script>
        window.addEventListener('DOMContentLoaded', event => {
        const sidebarToggle = document.body.querySelector('#sidebarToggle');
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', event => {
                event.preventDefault();
                document.body.classList.toggle('sb-sidenav-toggled');
            });
        }
    });

</script>
