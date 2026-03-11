<style>
    .blinking {
        color: #dc3545;
        font-weight: bold;
        animation: blinker 1s linear infinite;
    }

    @keyframes blinker {
        50% {
            opacity: 0;
        }
    }
</style>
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
                            <h6 class="mb-1 fw-medium user-name-text"> <?= $_SESSION['type'] ?? ''; ?> Panel</h6>
                            <p class="font-size-13 text-muted user-name-sub-text mb-0"> <?= $_SESSION['project_name'] ?>
                            </p>
                            <p class="font-size-13 text-muted user-name-sub-text mb-0"> (<?= $_SESSION['district'] ?>)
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
                <li class="menu-title">Menu</li>
                <li><a href="index.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Dashboard</span></a>
                </li>
                <!-- <li><a href="our_cdpo.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Our Projects  <i class="ri-arrow-right-fill"></i></span></a></li> -->
                <li><a href="our_sector.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Our Sectors <i
                                class="ri-arrow-right-fill"></i></span></a></li>
                <li><a href="our_awc.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Our AW Centers <i
                                class="ri-arrow-right-fill"></i></span></a></li>

                <li><a href="our_aww.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Our Workers <i class="ri-arrow-right-fill"></i></span></a></li>
                <li><a href="our_awh.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Our Helpers <i class="ri-arrow-right-fill"></i></span></a></li>
                <li><a href="awc_merit_final.php" class="waves-effect blinking"><i class="ri-dashboard-line"></i><span>AWW to Supervisor Selection 2025-26  <i class="ri-arrow-right-fill"></i></span></a></li>
                <!--<li><a href="mahalaxmi.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Mahalaxmi Beneficiary  <i class="ri-arrow-right-fill"></i></span></a></li>-->
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-stack-fill"></i>
                        <span>Report</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <!--<li><a href="stock_mahalakshmi.php" class="text-warning"><small>&bull; Stats</small></a></li>-->
                        <li><a href="report2.php" class="text-warning"><small>&bull; Tour/Visit Report</small></a></li>

                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-stack-fill"></i>
                        <span>Demand</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li><a href="demand_mahila_poshan_project.php" class="text-warning"><small>&bull; Mahila
                                    Poshan</small></a></li>
                        <li><a href="demand_bal_poshan_project.php" class="text-warning"><small>&bull; Bal
                                    Poshan</small></a></li>
                        <li><a href="demand_amrit_anchal_project.php" class="text-warning"><small>&bull; Anchal
                                    Amrit</small></a></li>
                        <li><a href="mahalaxmi_year.php" class="text-warning"><small>&bull; Mahalakshmi
                                    Kit</small></a></li>

                        <!-- <li><a href="stock_anchal.php" class="text-warning"><small>&bull; Anchal Amrit</small></a></li>
                        <li><a href="stock_bal.php" class="text-warning"><small>&bull; Bal Poshan</small></a></li>
                        -->
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-stack-fill"></i>
                        <span>Distribution</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <!--<li><a href="stock_mahalakshmi.php" class="text-warning"><small>&bull; Mahalakshmi Kit</small></a></li>-->
                        <li><a href="stock_anchal.php" class="text-warning"><small>&bull; Anchal Amrit</small></a></li>
                        <li><a href="stock_bal.php" class="text-warning"><small>&bull; Bal Poshan</small></a></li>
                        <li><a href="stock_mahila.php" class="text-warning"><small>&bull; Mahila Poshan</small></a></li>
                        <li><a href="stock_mahalakshmi.php" class="text-warning"><small>&bull; Mahalakshmi Kit</small></a></li>
                    </ul>
                </li>
                <li><a href="our_ben_req.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Mahalaxmi Requests <i class="ri-arrow-right-fill"></i></span></a></li>
                <li><a href="maha_ben.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Mahalaxmi Beneficiary <i class="ri-arrow-right-fill"></i></span></a></li>

                <!-- <li><a href="nnm_reports.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>NNM Log <i
                                class="ri-arrow-right-fill"></i></span></a></li> -->
                <li><a href="employee_details_project.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Employee Details <i class="ri-arrow-right-fill"></i></span></a></li>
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

    </div>

</div>