<div class="vertical-menu">

    <!-- LOGO -->
    <div class="navbar-brand-box">
        <a href="index.html" class="logo logo-dark">
            <span class="logo-sm">
                <img src="assets/images/icds.jpeg" alt="logo-sm-dark" height="24">
            </span>
            <span class="logo-lg">
                <img src="assets/images/icds.jpeg" alt="logo-dark" height="22">
            </span>
        </a>

        <a href="" class="logo logo-light">
            <span class="logo-sm">
                <img src="assets/images/icds.jpg" alt="logo-sm-light" height="24">
            </span>
            <span class="logo-lg">
                <img src="assets/images/icds.jpg" alt="logo-light" height="45">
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
                            <h6 class="mb-1 fw-medium user-name-text"> <?= $_SESSION['type'] ?? ''; ?> Panel</h6>
                            <!-- <p class="font-size-13 text-muted user-name-sub-text mb-0"> Directorate Panel</p> -->
                        </div>

                    </span>
                </button>

            </div>
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title">Menu</li>
                <li><a href="index.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Dashboard</span></a>
                </li>

                <!-- <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-stack-fill"></i>
                        <span>Our Staff</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li><a href="our_dpo.php" class="text-warning"><small>&bull; Our Districts</small></a></li>
                        <li><a href="our_cdpo.php" class="text-warning"><small>&bull; Our Projects </small></a></li>
                        <li><a href="our_sector.php" class="text-warning"><small>&bull; Our Sectors</small></a></li>
                        <li><a href="our_awc.php" class="text-warning"><small>&bull; Our AW Centers</small></a></li>
                        <li><a href="our_aww.php" class="text-warning"><small>&bull; Our Workers</small></a></li>
                        <li><a href="our_aww_awh.php" class="text-warning"><small>&bull; Center /
                                    Worker</small></a></li>
                    </ul>
                </li>
                <li><a href="mahalaxmi.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Mahalaxmi
                            Beneficiary <i class="ri-arrow-right-fill"></i></span></a></li> -->



                <!-- <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-stack-fill"></i>
                        <span>Activity (Mahalakshmi)</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li><a href="stock_mahalakshmi_null.php" class="text-warning"><small>&bull; Inactive Sectors</small></a></li>
                        <li><a href="stock_mahalakshmi_nullp.php" class="text-warning"><small>&bull; Inactive Projects</small></a></li>
                    </ul>
                </li> -->



                <!-- <li><a href="awc_merit.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>AWW Merit <i
                                class="ri-arrow-right-fill"></i></span></a></li> -->

                <!-- <li><a href="awc_cat_merit.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>AWW Category wise by Divsion<i class="ri-arrow-right-fill"></i></span></a></li> -->

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-stack-fill"></i>
                        <small>AWW to Supervisor Selection 2025-26</small>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <!-- <li><a href="awc_cat_merit_per.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Percentage wise initial list sent for verification <i class="ri-arrow-right-fill"></i></span></a></li> -->
                        <li><a href="awc_cat_merit_div.php"
                                class="waves-effect"><i class="ri-dashboard-line"></i><span>All AWW Eligible for Supervisor <i class="ri-arrow-right-fill"></i></span></a>
                        </li>
                        <li><a href="awc_merit_final_cdpo_per.php"
                                class="waves-effect"><i class="ri-dashboard-line"></i><span>Merit list Displayed in CDPO ID<i class="ri-arrow-right-fill"></i></span></a>
                        </li>
                        <li><a href="aww_cdpo_verify_merit.php"
                                class="waves-effect"><i class="ri-dashboard-line"></i><span>Comparative Merit Chart<i class="ri-arrow-right-fill"></i></span></a>
                        </li>
                        <li><a href="aww_dir_final_merit.php"
                                class="waves-effect"><i class="ri-dashboard-line"></i><span>Interim Merit List<i class="ri-arrow-right-fill"></i></span></a>
                        </li>
                        <li><a href="aww_objection_answer.php"
                                class="waves-effect"><i class="ri-dashboard-line"></i><span>AWW Objections <i class="ri-arrow-right-fill"></i></span></a>
                        </li>

                    </ul>
                </li>

                <!-- <br>
                
                
                <br><br> -->

                <li><a href="add_vacancy_aw.php"
                        class="waves-effect"><i class="ri-dashboard-line"></i><span>Add Vacancy Details<i class="ri-arrow-right-fill"></i></span></a>
                </li>

                <!-- <li><a href="awc_merit_final_cdpo_div.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>AWW Merit list for CDPO by Division<i class="ri-arrow-right-fill"></i></span></a></li> -->

                <br><br>

                <!-- <li><a href="aww_row_eligible.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>AWW Eligible With Add Row <i class="ri-arrow-right-fill"></i></span></a></li>
<li><a href="aww_final_merit.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Final Merit<i class="ri-arrow-right-fill"></i></span></a></li> -->

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-stack-fill"></i>
                        <small>By AWC Code</small>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li><a href="view_form_awc.php"
                                class="waves-effect"><i class="ri-dashboard-line"></i><span>Worker By AWC Code <i class="ri-arrow-right-fill"></i></span></a>
                        </li>
                        <li><a href="view_form_awh.php"
                                class="waves-effect"><i class="ri-dashboard-line"></i><span>Helper By AWC Code <i class="ri-arrow-right-fill"></i></span></a>
                        </li>
                    </ul>
                </li>


                <br>

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-stack-fill"></i>
                        <span>AWW Request</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li><a href="aww_request_log.php" class="text-warning"><small>&bull; Pending</small></a></li>
                        <li><a href="aww_request_log_app.php" class="text-warning"><small>&bull; Approved</small></a>
                        </li>
                    </ul>
                </li>

                <br>
                <li><a href="aww_denied_promotion.php"
                        class="waves-effect"><i class="ri-dashboard-line"></i><span>Denied To Promotion<i class="ri-arrow-right-fill"></i></span></a>
                </li>
                <li><a href="awc_code_stats.php"
                        class="waves-effect"><i class="ri-dashboard-line"></i><span>AWC Code Stats<i class="ri-arrow-right-fill"></i></span></a>
                </li>

                <!-- <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-stack-fill"></i>
                        <span>Stock Manager</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li><a href="stock_mahalakshmi.php" class="text-warning"><small>&bull; Mahalakshmi
                                    Kit</small></a></li>
                        <li><a href="stock_anchal.php" class="text-warning"><small>&bull; Anchal Amrit</small></a></li>
                        <li><a href="stock_bal.php" class="text-warning"><small>&bull; Bal Poshan</small></a></li>
                        <li><a href="stock_mahila.php" class="text-warning"><small>&bull; Mahila Poshan</small></a></li>
                    </ul>
                </li> -->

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
            <a class="dropdown-item" href="pages-profile.html"><i
                    class="mdi mdi-account-circle text-muted font-size-16 align-middle me-1"></i> <span
                    class="align-middle">Profile</span></a>
            <a class="dropdown-item" href="apps-chat.html"><i
                    class="mdi mdi-message-text-outline text-muted font-size-16 align-middle me-1"></i> <span
                    class="align-middle">Messages</span></a>
            <a class="dropdown-item" href="pages-faq.html"><i
                    class="mdi mdi-lifebuoy text-muted font-size-16 align-middle me-1"></i> <span
                    class="align-middle">Help</span></a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="pages-profile.html"><i
                    class="mdi mdi-wallet text-muted font-size-16 align-middle me-1"></i> <span
                    class="align-middle">Balance : <b>$5971.67</b></span></a>
            <a class="dropdown-item" href="#"><span class="badge bg-primary mt-1 float-end">New</span><i
                    class="mdi mdi-cog-outline text-muted font-size-16 align-middle me-1"></i> <span
                    class="align-middle">Settings</span></a>
            <a class="dropdown-item" href="auth-lock-screen.html"><i
                    class="mdi mdi-lock text-muted font-size-16 align-middle me-1"></i> <span class="align-middle">Lock
                    screen</span></a>
        </div>
    </div>

</div>