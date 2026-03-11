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

    <button type="button" class="btn btn-sm px-3 font-size-24 header-item waves-effect vertical-menu-btn"
        id="vertical-menu-btn">
        <i class="ri-menu-2-line align-middle"></i>
    </button>

    <div data-simplebar class="vertical-scroll">

        <!--- Sidemenu -->
        <div id="sidebar-menu">

            <div class="dropdown mx-3 sidebar-user user-dropdown select-dropdown">
                <button type="button" class="btn btn-light w-100 waves-effect waves-light border-0"
                    id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-xs rounded-circle flex-shrink-0">
                                <div
                                    class="avatar-title border bg-light text-primary rounded-circle text-uppercase user-sort-name">
                                    <?= $_SESSION['name'][0] ?? ''; ?>
                                </div>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-2 text-start">
                            <h6 class="mb-1 fw-medium user-name-text">आंगनवाड़ी केंद्र पैनल</h6>
                            <p class="font-size-13 text-muted user-name-sub-text mb-0"> <?= $_SESSION['awc'] ?></p>
                            <p class="font-size-13 text-muted user-name-sub-text mb-0"> (<?= $_SESSION['awc_code'] ?>)
                            </p>
                        </div>

                    </span>
                </button>

            </div>
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
            <li class="menu-title">Profile</li>
                <li><a href="profile.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Change Password</span></a>
                </li>
                <li class="menu-title">मेन्यू</li>
                <li><a href="index.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>डैशबोर्ड</span></a>
                </li>
                
                <li><a href="aww_request.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Request (अनुरोध)</span></a>
                </li>
        <!--        <li><a href="profile.php" class="waves-effect">-->
        <!--                <i class="ri-group-2-line"></i>-->
        <!--                <span>स्थापना</span><br>-->
        <!--                <small>कार्यकत्री/ सहायिका की जानकारी </small>-->
        <!--            </a></li>-->
        <!--        <li><a href="" class="waves-effect">-->
        <!--                <i class="ri-building-line"></i>-->
        <!--                <span><small>आंगनबाडी केंद्र की जानकारी </small></span>-->

        <!--            </a></li>-->
        <!--        <li><a href="" class="waves-effect">-->
        <!--                <i class="ri-list-unordered"></i>-->
        <!--                <span><small>योजनाए </small></span>-->

        <!--            </a></li>-->

        <!--  <li class="sub-menu">-->
        <!--  <a href="javascript:;">-->
        <!--    <i class="fa fa-user"></i>-->
        <!--    <span>सर्वे <i class="fa fa-arrow-down"></i></span>-->
        <!--  </a>-->
        <!--  <ul class="sub">-->
        <!--    <li><a href="">किशोरी</a></li>-->
        <!--    <li><a href="">गर्भवती स्त्री</a></li>-->
        <!--    <li><a href="">प्रसव के बाद</a></li>-->
        <!--  </ul>-->
        <!--</li>-->

                <li class="sub-menu">
                    <a href="">
                        <span style="color:white">
                            <small>For Help <br>
                            <u>call : 9259553906</u><br>
                            <b>तकनीकी विभाग</b></small></span>
                    </a>
                </li>
                <li class="sub-menu">
                    <a href="">
                        <span style="color:white">
                            <small>
                                <?php
                                $sector = $_SESSION['sector'];
                                $sqli = "SELECT sector_incharge, incharge_mob FROM sector_login WHERE sector='$sector'";
                                $resulti = mysqli_query($con, $sqli) or die("Error: database not connected 122");
                                while ($rowi = mysqli_fetch_assoc($resulti)) {
                                    $sector_incharge = $rowi['sector_incharge'];
                                    $incharge_mob = $rowi['incharge_mob'];
                                }
                                ?>
                                <b>सुपरवाइजर का नाम- <?= $sector_incharge; ?></b> <br>
                                <u>call : <?= $incharge_mob; ?></u><br>
                            </small></span>
                    </a>
                </li>

            </ul>

        </div>
        <!-- Sidebar -->
    </div>

    <div class="dropdown px-3 sidebar-user sidebar-user-info">
        <button type="button" class="btn w-100 px-0 border-0" id="page-header-user-dropdown" data-bs-toggle="dropdown"
            aria-haspopup="true" aria-expanded="false">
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
            <!-- <a class="dropdown-item" href="profile.php"><i class="mdi mdi-account-circle text-muted font-size-16 align-middle me-1"></i> <span class="align-middle">Profile</span></a> -->
            <!-- <a class="dropdown-item" href="apps-chat.html"><i class="mdi mdi-message-text-outline text-muted font-size-16 align-middle me-1"></i> <span class="align-middle">Messages</span></a>
            <a class="dropdown-item" href="pages-faq.html"><i class="mdi mdi-lifebuoy text-muted font-size-16 align-middle me-1"></i> <span class="align-middle">Help</span></a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="pages-profile.html"><i class="mdi mdi-wallet text-muted font-size-16 align-middle me-1"></i> <span class="align-middle">Balance : <b>$5971.67</b></span></a>
            <a class="dropdown-item" href="#"><span class="badge bg-primary mt-1 float-end">New</span><i class="mdi mdi-cog-outline text-muted font-size-16 align-middle me-1"></i> <span class="align-middle">Settings</span></a>
            <a class="dropdown-item" href="auth-lock-screen.html"><i class="mdi mdi-lock text-muted font-size-16 align-middle me-1"></i> <span class="align-middle">Lock screen</span></a> -->
        </div>
    </div>

</div>