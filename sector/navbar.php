<header id="page-topbar">
                <div class="navbar-header">
                    <div class="d-flex">
                          <!-- LOGO -->
                        <div class="navbar-brand-box">
                            <a href="index.html" class="logo logo-dark">
                                <span class="logo-sm">
                                    <img src="assets/images/icds.jpeg" alt="logo-sm-dark" height="24">
                                </span>
                                <span class="logo-lg">
                                    <img src="assets/images/icds.jpeg" alt="logo-dark" height="25">
                                </span>
                            </a>

                            <a href="index.html" class="logo logo-light">
                                <span class="logo-sm">
                                    <img src="assets/images/icds.jpeg" alt="logo-sm-light" height="24">
                                </span>
                                <span class="logo-lg">
                                    <img src="assets/images/icds.jpeg" alt="logo-light" height="45">
                                </span>
                            </a>
                        </div>

                        <button type="button" class="btn btn-sm px-3 font-size-24 header-item waves-effect vertical-menu-btn" id="vertical-menu-btn">
                            <i class="ri-menu-2-line align-middle"></i>
                        </button>
            
                      <!-- start page title -->
                      <div class="page-title-box align-self-center d-none d-md-block">
                        <h4 class="page-title mb-0">WECD Uttarakhand | State Portal</h4>
                      </div>
                      <!-- end page title -->
                    </div>

                    <div class="d-flex">

                         <!-- App Search-->
                       

                    
                        <div class="dropdown d-none d-lg-inline-block ms-1">
                            <button type="button" class="btn header-item noti-icon waves-effect" data-toggle="fullscreen">
                                <i class="ri-fullscreen-line"></i>
                            </button>
                        </div>

                        <div class="dropdown d-inline-block">
                            <button type="button" class="btn header-item noti-icon waves-effect" id="page-header-notifications-dropdown"
                                  data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ri-notification-3-line"></i>
                                <span class="noti-dot"></span>
                            </button>
                            
                        </div>
                        
                        <div class="dropdown d-inline-block">
                            <button type="button" class="btn header-item noti-icon waves-effect" id="logoutBtn"
                                  data-bs-toggle="dropdown" aria-expanded="false">
                                LOGOUT
                                <span class="noti-dot"></span>
                            </button>
                            <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        document.getElementById('logoutBtn').addEventListener('click', function(event) {
                            event.preventDefault(); // Prevents the default behavior of the anchor tag
                            Swal.fire({
                                title: 'Are you sure you want to log out?',
                                icon: 'question',
                                showCancelButton: true,
                                confirmButtonText: 'Yes, log me out',
                                cancelButtonText: 'Cancel'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // If the user clicks on "Yes, log me out", it will navigate to the logout page
                                    window.location.href = 'logout.php';
                                }
                            });
                        });
                    });
                </script>
                        </div>

            
                    </div>
                </div>
            </header>