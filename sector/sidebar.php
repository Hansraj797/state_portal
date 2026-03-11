<div class="vertical-menu">

    <!-- LOGO -->
    <div class="navbar-brand-box">
        <a href="index.php" class="logo logo-dark">
            <span class="logo-sm">
                <img src="assets/images/icds.jpeg" alt="logo-sm-dark" height="24">
            </span>
            <span class="logo-lg">
                <img src="assets/images/icds.jpeg" alt="logo-dark" height="22">
            </span>
        </a>

        <a href="" class="logo logo-light">
            <span class="logo-sm">
                <img src="assets/images/icds.jpeg" alt="logo-sm-light" height="24">
            </span>
            <span class="logo-lg">
                <img src="assets/images/icds.jpeg" alt="logo-light" height="45">
                <img src="assets/images/logo.png" alt="logo-light" height="45">
            </span>
        </a>
    </div>

    <button type="button" class="btn btn-sm px-3 font-size-24 header-item waves-effect vertical-menu-btn" id="vertical-menu-btn">
        <i class="ri-menu-2-line align-middle"></i>
    </button>

    <div data-simplebar class="vertical-scroll">

        <!--- Sidemenu -->
        <div id="sidebar-menu">

            <div class="dropdown mx-3 sidebar-user user-dropdown select-dropdown">
                <button type="button" class="btn btn-light w-100 waves-effect waves-light border-0" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-xs rounded-circle flex-shrink-0">
                                <div class="avatar-title border bg-light text-primary rounded-circle text-uppercase user-sort-name"><?= $_SESSION['name'][0] ?? ''; ?></div>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-2 text-start">
                            <h6 class="mb-1 fw-medium user-name-text"> <?= $_SESSION['type'] ?? ''; ?> पैनल</h6>
                            <p class="font-size-13 text-muted user-name-sub-text mb-0"> <?= $_SESSION['sector'] ?></p>
                            <p class="font-size-13 text-muted user-name-sub-text mb-0"> (<?= $_SESSION['district'] ?>)</p>
                        </div>

                    </span>
                </button>

            </div>
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title">Menu</li>
                <li><a href="index.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>डैशबोर्ड</span></a></li>
                <!-- <li><a href="our_cdpo.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Our Projects  <i class="ri-arrow-right-fill"></i></span></a></li> -->
                <!-- <li><a href="our_sector.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Our Sectors  <i class="ri-arrow-right-fill"></i></span></a></li> -->
                <li><a href="our_awc.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>हमारे आंगनवाड़ी केंद्र <i class="ri-arrow-right-fill"></i></span></a></li>

                <li><a href="our_aww.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>हमारे कार्यकर्ती <i class="ri-arrow-right-fill"></i></span></a></li>
                <li><a href="our_awh.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>हमारे सहायिका <i class="ri-arrow-right-fill"></i></span></a></li>
                <!-- <li><a href="our_ben.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Our Beneficiaries <i class="ri-arrow-right-fill"></i></span></a></li> -->
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-arrow-right-fill"></i>
                        <span>मांग दर्ज करें</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li><a href="demand_mahila_poshan_final.php" class="text-warning"><small>&bull; महिला पोषण</small> </a></li>
                        <li><a href="demand_bal_poshan.php" class="text-warning"><small>&bull; बाल पोषण</small></a></li>

                        <!--<li><a href="demand_mahalaxmi.php" class="text-warning"><small>&bull; महालक्ष्मी किट</small></a></li>-->
                        <li><a href="demand_anchal_amrit.php" class="text-warning"><small>&bull; अंचल अमृत</small></a></li>
                    </ul>
                </li>



                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-arrow-right-fill"></i>
                        <span>स्टॉक मैनेजर(वितरण)</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li><a href="distribution_mahila_posh_final.php" class="text-warning"><small>&bull;महिला पोषण</small></a></li>
                        <li><a href="distribution_bal_poshan.php" class="text-warning"><small>&bull; बाल पोषण</small></a></li>
                        <li><a href="our_ben_w.php" class="text-warning"><small>&bull; महालक्ष्मी किट</small></a></li>
                        <!-- <li><a href="anchal_amrit_stock.php" class="text-warning"><small>&bull; आंचल अमृत</small></a></li> -->



                    </ul>
                </li>
                <!--<li><a href="report.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>रिपोर्ट <i class="ri-arrow-right-fill"></i></span></a></li>-->
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-stack-fill"></i>
                        <span>यात्रा/भ्रमण लॉग </span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li><a href="report1.php" class="text-warning"><small>&bull; प्रस्तावित</small></a></li>
                        <li><a href="report2.php" class="text-warning"><small>&bull; वास्तविक</small></a></li>
                    </ul>
                </li>
                <li class="sub-menu">
                    <a href="">
                        <i class="fa fa-volume-control-phone"></i>
                        <span style="color:white">For Help <br>
                            <u>call : 76681 51041</u><br>
                            <b>तकनीकी विभाग</b></span>
                    </a>
                </li>


            </ul>

        </div>
        <!-- Sidebar -->
    </div>

    <div class="dropdown px-3 sidebar-user sidebar-user-info">
        <button type="button" class="btn w-100 px-0 border-0" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <span class="d-flex align-items-center">
                <div class="flex-shrink-0">

                </div>

                <div class="flex-grow-1 ms-2 text-start">
                    <span class="ms-1 fw-medium user-name-text"><?= $_SESSION['type'] ?? '' ?></span>
                </div>

                <div class="flex-shrink-0 text-end">
                    <i class="mdi mdi-dots-vertical font-size-16"></i>
                </div>
            </span>
        </button>
        <div class="dropdown-menu dropdown-menu-end">
            <!-- item-->
            <a class="dropdown-item" href="profile.php"><i class="mdi mdi-account-circle text-muted font-size-16 align-middle me-1"></i> <span class="align-middle">Profile</span></a>
            <!-- <a class="dropdown-item" href="apps-chat.html"><i class="mdi mdi-message-text-outline text-muted font-size-16 align-middle me-1"></i> <span class="align-middle">Messages</span></a>
            <a class="dropdown-item" href="pages-faq.html"><i class="mdi mdi-lifebuoy text-muted font-size-16 align-middle me-1"></i> <span class="align-middle">Help</span></a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="pages-profile.html"><i class="mdi mdi-wallet text-muted font-size-16 align-middle me-1"></i> <span class="align-middle">Balance : <b>$5971.67</b></span></a>
            <a class="dropdown-item" href="#"><span class="badge bg-primary mt-1 float-end">New</span><i class="mdi mdi-cog-outline text-muted font-size-16 align-middle me-1"></i> <span class="align-middle">Settings</span></a>
            <a class="dropdown-item" href="auth-lock-screen.html"><i class="mdi mdi-lock text-muted font-size-16 align-middle me-1"></i> <span class="align-middle">Lock screen</span></a> -->
        </div>
    </div>

</div>