<!doctype html>
<html lang="en">
<style>
    .gov-card {
        border-radius: 12px;
        background: linear-gradient(135deg, #6ba0aa, #0c768a);
        /* Navy Govt Theme */
        color: #ffffff;
        border-left: 6px solid #ff9933;
        /* Saffron Accent */
        transition: 0.3s ease-in-out;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .gov-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2);
    }

    .gov-title {
        font-size: 18px;
        font-weight: 600;
        text-align: center;
        margin-bottom: 15px;
        letter-spacing: 0.5px;
        border-bottom: 2px solid rgba(255, 255, 255, 0.3);
        padding-bottom: 8px;
        color: #ffffff;
    }

    .gov-link {
        display: block;
        padding: 9px 12px;
        margin-bottom: 8px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 500;
        color: #ffffff;
        background: rgba(255, 255, 255, 0.1);
        transition: 0.3s;
    }

    .gov-link:hover {
        background: #ff9933;
        /* Saffron hover */
        color: #000;
        padding-left: 18px;
    }

    .gov-icon {
        font-size: 38px;
        text-align: center;
        margin-bottom: 10px;
    }

    .gov-submenu .submenu {
        display: none;
        margin-top: 6px;
    }

    .gov-sublink {
        display: block;
        padding: 8px 14px;
        margin-bottom: 6px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        color: #ffffff;
        background: rgba(0, 0, 0, 0.25);
        transition: 0.3s;
    }

    .gov-sublink:hover {
        background: #ffd699;
        color: #000;
        padding-left: 20px;
    }

    .submenu-toggle {
        cursor: pointer;
    }

    .arrow {
        float: right;
        transition: 0.3s;
    }
</style>

<?php require 'head.php'; ?>
<?php require 'counter.php'; ?>

<body data-sidebar="colored">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>

        <!-- ========== Left Sidebar Start ========== -->
        <?php require 'sidebar.php'; ?>

        <!-- Left Sidebar End -->



        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-4 col-md-6">
                            <div class="card gov-card">
                                <div class="card-body text-center">

                                    <div class="gov-icon">
                                        🏛️
                                    </div>
                                    <p class="gov-title">Nanda Gaura Scheme (नंदा गौरा योजना)</p>
                                    <a href="#" class="gov-link">2025-26</a>
                                    <a href="#" class="gov-link">2024-25</a>
                                    <a href="#" class="gov-link">2023-24</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-xl-4 col-md-6">
                            <div class="card gov-card">
                                <div class="card-body text-center">
                                    <div class="gov-icon">
                                        🏛️
                                    </div>
                                    <p class="gov-title">CM Mahila Poshan Scheme (मुख्यमंत्री महिला पोषण योजना)</p>
                                    <a href="#" class="gov-link">District Wise (जिलेवार)</a>
                                    <a href="#" class="gov-link">Project wise (परियोजनावार)</a>
                                    <a href="#" class="gov-link">Sector Wise (क्षेत्रवार)</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-xl-4 col-md-6">
                            <div class="card gov-card">
                                <div class="card-body text-center">
                                    <div class="gov-icon">
                                        🏛️
                                    </div>
                                    <p class="gov-title">CM Bal Poshan Scheme (मुख्यमंत्री बाल पोषण योजना)</p>
                                    <a href="#" class="gov-link">District Wise (जिलेवार)</a>
                                    <a href="#" class="gov-link">Project wise (परियोजनावार)</a>
                                    <a href="#" class="gov-link">Sector Wise (क्षेत्रवार)</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-xl-4 col-md-6">
                            <div class="card gov-card">
                                <div class="card-body text-center">
                                    <div class="gov-icon">
                                        🏛️
                                    </div>
                                    <p class="gov-title">CM Amrit Anchal Scheme (मुख्यमंत्री अमृत आंचल योजना)</p>
                                    <a href="#" class="gov-link">District Wise (जिलेवार)</a>
                                    <a href="#" class="gov-link">Project wise (परियोजनावार)</a>
                                    <a href="#" class="gov-link">Sector Wise (क्षेत्रवार)</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-xl-4 col-md-6">
                            <div class="card gov-card">
                                <div class="card-body text-center">
                                    <div class="gov-icon">
                                        🏛️
                                    </div>
                                    <p class="gov-title">CM Mahalakshmi Scheme (मुख्यमंत्री महालक्ष्मी योजना)</p>
                                    <a href="#" class="gov-link">District Wise (जिलेवार)</a>
                                    <a href="#" class="gov-link">Project wise (परियोजनावार)</a>
                                    <a href="#" class="gov-link">Sector Wise (क्षेत्रवार)</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END ROW -->
                    <!-- END ROW -->

                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->
            <?php include 'footer.php'; ?>
        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    <!-- Right Sidebar -->
    <div class="right-bar">
        <div data-simplebar class="h-100">
            <div class="rightbar-title d-flex align-items-center px-3 py-4">

                <h5 class="m-0 me-2">Settings</h5>

                <a href="javascript:void(0);" class="right-bar-toggle ms-auto">
                    <i class="mdi mdi-close noti-icon"></i>
                </a>
            </div>

            <!-- Settings -->
            <hr class="mt-0" />
            <h6 class="text-center mb-0">Choose Layouts</h6>

            <div class="p-4">
                <div class="mb-2">
                    <img src="assets/images/layouts/layout-1.jpg" class="img-fluid img-thumbnail" alt="layout-1">
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input theme-choice" type="checkbox" id="light-mode-switch" checked>
                    <label class="form-check-label" for="light-mode-switch">Light Mode</label>
                </div>

                <div class="mb-2">
                    <img src="assets/images/layouts/layout-2.jpg" class="img-fluid img-thumbnail" alt="layout-2">
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input theme-choice" type="checkbox" id="dark-mode-switch" data-bsStyle="assets/css/bootstrap-dark.min.css" data-appStyle="assets/css/app-dark.min.html">
                    <label class="form-check-label" for="dark-mode-switch">Dark Mode</label>
                </div>

                <div class="mb-2">
                    <img src="assets/images/layouts/layout-3.jpg" class="img-fluid img-thumbnail" alt="layout-3">
                </div>
                <div class="form-check form-switch mb-5">
                    <input class="form-check-input theme-choice" type="checkbox" id="rtl-mode-switch" data-appStyle="assets/css/app-rtl.min.css">
                    <label class="form-check-label" for="rtl-mode-switch">RTL Mode</label>
                </div>


            </div>

        </div> <!-- end slimscroll-menu-->
    </div>
    <!-- /Right-bar -->

    <?php include 'bottom_links.php'; ?>
</body>

</html>