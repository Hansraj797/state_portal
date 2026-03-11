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

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-stack-fill"></i>
                        <span>Our Staff</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li><a href="our_dpo.php" class="text-warning"><small>&bull; Our Districts</small></a></li>
                        <li><a href="our_cdpo.php" class="text-warning"><small>&bull; Our Projects </small></a></li>
                        <li><a href="our_sector.php" class="text-warning"><small>&bull; Our Sectors</small></a></li>
                        <li><a href="our_awc.php" class="text-warning"><small>&bull; Our AW Centers</small></a></li>
                        <li><a href="our_aww_old.php" class="text-warning"><small>&bull; Our Old Workers</small></a></li>
                        <li><a href="our_aww.php" class="text-warning"><small>&bull; Our Workers</small></a></li>
                        <li><a href="our_awh.php" class="text-warning"><small>&bull; Our Helpers</small></a></li>
                        <li><a href="awc_merit.php" class="text-warning"><small>&bull; Merit List</small></a></li>
                        <li><a href="our_aww_awh.php" class="text-warning"><small>&bull; Center /
                                    Worker</small></a></li>
                    </ul>
                </li>
                <li><a href="mahalaxmi.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Mahalaxmi
                            Beneficiary <i class="ri-arrow-right-fill"></i></span></a></li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-stack-fill"></i>
                        <span>Reports</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li><a href="report.php" class="text-warning"><small>&bull; Static Stats</small></a></li>
                        <li><a href="report_maha.php" class="text-warning"><small>&bull; Mahalakshmi
                                    month-wise</small></a></li>
                    </ul>
                </li>
                <li><a href="report1.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Tour/visit Log <i
                                class="ri-arrow-right-fill"></i></span></a></li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-stack-fill"></i>
                        <span>Stock Manager</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li><a href="stock_mahalakshmi.php" class="text-warning"><small>&bull; Mahalakshmi
                                    Kit</small></a></li>
                        <!--  <li><a href="stock_anchal.php" class="text-warning"><small>&bull; Anchal Amrit</small></a></li>
                        <li><a href="stock_bal.php" class="text-warning"><small>&bull; Bal Poshan</small></a></li>
                        <li><a href="stock_mahila.php" class="text-warning"><small>&bull; Mahila Poshan</small></a></li> --->

                    </ul>
                </li>
                <!------#####----custom code ------#########----------->
                <!--<li>-->
                <!--    <a href="javascript: void(0);" class="has-arrow waves-effect">-->
                <!--        <i class="ri-stack-fill"></i>-->
                <!--        <span>Demand Log</span>-->
                <!--    </a>-->
                <!--    <ul class="sub-menu" aria-expanded="true">-->
                <!--        <li><a href="demand_mahila_poshan_dir.php" class="text-warning"><small>&bull; Mahila Poshan</small></a></li>-->
                <!--        <li><a href="demand_bal_poshan_dir.php" class="text-warning"><small>&bull; Bal Poshan</small></a></li>-->
                <!--        <li><a href="#" class="text-warning"><small>&bull; Mahalaxmi</small></a></li>-->

                <!--    </ul>-->
                <!--</li>-->
                <!----#######------ End of Custom Code ------######------
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-stack-fill"></i>
                        <span>Anchal Amrit Demand</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li><a href="demand_anchal.php" class="text-warning"><small>&bull; District-wise Report</small></a></li>
                        <li><a href="demand_anchal_pro.php" class="text-warning"><small>&bull; Project-wise Report</small></a></li>
                        <li><a href="demand_anchal_sec.php" class="text-warning"><small>&bull; Sector-wise Report</small></a></li>

                    </ul>
                </li> 
               <!--- -------->
                <!---- Custom Code Hansraj----------->
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-stack-fill"></i>
                        <span>Demand Reports</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li><a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="ri-stack-fill"></i>
                                <span>Mahila Poshan</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="true">
                                <li><a href="mahila_poshan_demand_dist.php" class="text-warning"><small>&bull; District
                                            wise</small></a>
                                </li>
                                <li><a href="mahila_poshan_demand_proj.php" class="text-warning"><small>&bull; Project
                                            wise</small></a>
                                </li>
                                <li><a href="mahila_poshan_demand_sector.php" class="text-warning"><small>&bull; Sector
                                            wise</small></a>
                                </li>
                            </ul>
                        </li>
                        <li><a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="ri-stack-fill"></i>
                                <span>Bal Poshan</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="true">
                                <li><a href="b_p_demand_dist.php" class="text-warning"><small>&bull; District
                                            wise</small></a>
                                </li>
                                <li><a href="b_p_demand_proj.php" class="text-warning"><small>&bull; Project
                                            wise</small></a>
                                </li>
                                <li><a href="b_p_demand_sector.php" class="text-warning"><small>&bull; Sector
                                            wise</small></a>
                                </li>
                            </ul>
                        </li>
                        <li><a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="ri-stack-fill"></i>
                                <span>Amrit Anchal</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="true">
                                <li><a href="demand_anchal_dist.php" class="text-warning"><small>&bull; District
                                            wise</small></a></li>
                                <li><a href="demand_anchal_proj.php" class="text-warning"><small>&bull; Project
                                            wise</small></a></li>
                                <li><a href="demand_anchal_sec.php" class="text-warning"><small>&bull; Sector
                                            wise</small></a></li>
                            </ul>
                        </li>
                        <li><a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="ri-stack-fill"></i>
                                <span>Mahalaxmi Kit</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="true">
                                <li><a href="demand_kit_district.php" class="text-warning"><small>&bull; District
                                            wise</small></a>
                                </li>
                                <li><a href="demand_kit_project.php" class="text-warning"><small>&bull; Project
                                            wise</small></a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-stack-fill"></i>
                        <span>Distribution Reports</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li><a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="ri-stack-fill"></i>
                                <span>Mahila Poshan</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="true">
                                <li><a href="mahila_poshan_demand_dist.php" class="text-warning"><small>&bull; District
                                            wise</small></a>
                                </li>
                                <li><a href="mahila_poshan_demand_proj.php" class="text-warning"><small>&bull; Project
                                            wise</small></a>
                                </li>
                                <li><a href="mahila_poshan_demand_sector.php" class="text-warning"><small>&bull; Sector
                                            wise</small></a>
                                </li>
                            </ul>
                        </li>
                        <li><a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="ri-stack-fill"></i>
                                <span>Bal Poshan</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="true">
                                <li><a href="b_p_demand_dist.php" class="text-warning"><small>&bull; District
                                            wise</small></a>
                                </li>
                                <li><a href="b_p_demand_proj.php" class="text-warning"><small>&bull; Project
                                            wise</small></a>
                                </li>
                                <li><a href="b_p_demand_sector.php" class="text-warning"><small>&bull; Sector
                                            wise</small></a>
                                </li>
                            </ul>
                        </li>
                        <li><a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="ri-stack-fill"></i>
                                <span>Amrit Anchal</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="true">
                                <li><a href="demand_anchal_dist.php" class="text-warning"><small>&bull; District
                                            wise</small></a></li>
                                <li><a href="demand_anchal_proj.php" class="text-warning"><small>&bull; Project
                                            wise</small></a></li>
                                <li><a href="demand_anchal_sec.php" class="text-warning"><small>&bull; Sector
                                            wise</small></a></li>
                            </ul>
                        </li>
                        <li><a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="ri-stack-fill"></i>
                                <span>Mahalaxmi Kit</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="true">
                                <li><a href="demand_kit_district.php" class="text-warning"><small>&bull; District
                                            wise</small></a>
                                </li>
                                <li><a href="demand_kit_project.php" class="text-warning"><small>&bull; Project
                                            wise</small></a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <!---- End of custom code ----------->

                <li><a href="nnm_reports.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>NNM <i
                                class="ri-arrow-right-fill"></i></span></a></li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-stack-fill"></i>
                        <span>Employees Salary</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li><a href="employees_salary_report.php" class="text-warning"><small>&bull; Salary
                                    Report</small></a></li>
                        <li><a href="salary_report_district.php" class="text-warning"><small>&bull; District
                                    Report</small></a></li>
                        <li><a href="salary_report_project.php" class="text-warning"><small>&bull; Project
                                    Report</small></a></li>
                        <li><a href="emp_sal_rqst_proj.php" class="text-warning"><small>&bull; Request from
                                    Project</small></a></li>
                        <li><a href="emp_sal_rqst_dist.php" class="text-warning"><small>&bull; Request from
                                    District</small></a></li>
                    </ul>
                </li>
                <br>
                <br>
                <br>
                <br>
                <br>
                <!-- <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-stack-fill"></i>
                        <span>Establishment</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li><a href="employees_salary_report.php" class="text-warning"><small>&bull; आंगनवाड़ी कार्यकर्त्री</small></a></li>
                        <li><a href="salary_report_district.php" class="text-warning"><small>&bull; सुपरवाइजर (परिवेक्षिका)</small></a></li>
                        <li><a href="salary_report_project.php" class="text-warning"><small>&bull; Project
                                    Report</small></a></li>
                        <li><a href="emp_sal_rqst_proj.php" class="text-warning"><small>&bull; Request from
                                    Project</small></a></li>
                        <li><a href="emp_sal_rqst_dist.php" class="text-warning"><small>&bull; Request from
                                    District</small></a></li>
                    </ul>
                </li> -->
                <li><a href="establishment_page.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Establishment <i class="ri-arrow-right-fill"></i></span></a></li>
                <li><a href="complaint_court_page.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Complaints & Court Case <i class="ri-arrow-right-fill"></i></span></a></li>
                <li><a href="budget_finance_page.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Budget & Finance <i class="ri-arrow-right-fill"></i></span></a></li>
                <li><a href="state_scheme_page.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>State Schemes <i class="ri-arrow-right-fill"></i></span></a></li>
                <li><a href="samiti_page.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Samiti (UWCDS) <i class="ri-arrow-right-fill"></i></span></a></li>
                <li><a href="monitoring_evaluation_page.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Monitoring and Evaluation <i class="ri-arrow-right-fill"></i></span></a></li>

                <br>
                <br>
                <br>
                <br>
                <br>
                <li><a href="menu_page.php" class="waves-effect"><i class="ri-dashboard-line"></i><span>Menu <i class="ri-arrow-right-fill"></i></span></a></li>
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
        <!--<div class="dropdown-menu dropdown-menu-end">
           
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
        </div>-->
    </div>

</div>