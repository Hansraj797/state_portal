<!doctype html>
<html lang="en">
<?php require 'head.php'; ?>
<style>
    table td.tada {
        min-width: 100px;
    }
</style>

<body data-sidebar="colored">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>

        <!-- ========== Left Sidebar Start ========== -->
        <?php require 'sidebar.php'; ?>
        <!-- Left Sidebar End -->

        <!-- Start right Content here -->
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Fill Educational Details</h4>
                                    <hr>
                                    <?php
                                    $form_id = $_SESSION['form_id'];

                                    $sqler = "SELECT * FROM aww_step1 where form_id='$form_id'";
                                    $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected :104");
                                    while ($rower = mysqli_fetch_array($resulter)) {
                                     $adhar_no = $rower['adhar_no'];
                                     $awc_name = $rower['awc_name'];
                                     $awc_code = $rower['awc_code'];
                                    }

                                    $sql = "SELECT * FROM aww_step2 where form_id='$form_id'";
                                    $result = mysqli_query($con, $sql) or die("Error:databaase not conected :104");
                                    while ($row = mysqli_fetch_array($result)) {
                                    ?>
                                        <form method="POST">
                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                    <thead>
                                                        <tr>
                                                            <th>क्रमांक</th>
                                                            <th>शिक्षा</th>
                                                            <th>बोर्ड / विश्वविद्यालय</th>
                                                            <th>उत्तीर्ण वर्ष</th>
                                                            <th>प्राप्त अंक</th>
                                                            <th>कुल अंक</th>
                                                            <th>प्रतिशत %</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>1.</td>
                                                            <td>10वीं <span style="color:red">*</span></td>
                                                            <td class="tada">
                                                                <select name="high_board" id="board-select" class="form-select" onchange="checkOtherBoard()" required>
                                                                    <option value="" disabled <?php echo empty($row['high_board']) ? 'selected' : ''; ?>>बोर्ड चुनें</option>
                                                                    <option value="CBSE" <?php echo ($row['high_board'] == 'CBSE') ? 'selected' : ''; ?>>CBSE</option>
                                                                    <option value="ICSE" <?php echo ($row['high_board'] == 'ICSE') ? 'selected' : ''; ?>>ICSE</option>
                                                                    <option value="UP Board" <?php echo ($row['high_board'] == 'UP Board') ? 'selected' : ''; ?>>UP Board</option>
                                                                    <option value="UK Board" <?php echo ($row['high_board'] == 'UK Board') ? 'selected' : ''; ?>>UK Board</option>
                                                                    <option value="Other" <?php echo ($row['high_board'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                                                                </select>

                                                            </td>
                                                            <td class="tada"><input type="number" name="high_year" class="form-control" min="1970" max="2024" placeholder="YYYY" value="<?php echo $row['high_year']; ?>" required></td>
                                                            <td class="tada"><input type="number" name="high_marks" id="high_marks" class="form-control" value="<?php echo $row['high_marks']; ?>" oninput="cal_high_per()" required></td>
                                                            <td class="tada"><input type="number" name="high_tot" id="high_tot" value="<?php echo $row['high_tot']; ?>" class="form-control" oninput="cal_high_per()" required></td>
                                                            <td class="tada"><input type="number" name="high_per" id="high_per" value="<?php echo $row['high_per']; ?>" class="form-control" readonly></td>
                                                        </tr>
                                                        <tr>
                                                            <td>2.</td>
                                                            <td>12वीं <span style="color:red">*</span></td>
                                                            <td class="tada">
                                                                <select name="int_board" id="board-select-12" class="form-select" onchange="checkOtherBoard12()" required>
                                                                    <option value="" disabled <?php echo empty($row['int_board']) ? 'selected' : ''; ?>>बोर्ड चुनें</option>
                                                                    <option value="CBSE" <?php echo ($row['int_board'] == 'CBSE') ? 'selected' : ''; ?>>CBSE</option>
                                                                    <option value="ICSE" <?php echo ($row['int_board'] == 'ICSE') ? 'selected' : ''; ?>>ICSE</option>
                                                                    <option value="UP Board" <?php echo ($row['int_board'] == 'UP Board') ? 'selected' : ''; ?>>UP Board</option>
                                                                    <option value="UK Board" <?php echo ($row['int_board'] == 'UK Board') ? 'selected' : ''; ?>>UK Board</option>
                                                                    <option value="Other" <?php echo ($row['int_board'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                                                                </select>
                                                            </td>
                                                            <td class="tada"><input type="number" name="int_year" class="form-control" min="1970" max="2024" placeholder="YYYY" value="<?php echo $row['int_year']; ?>" required></td>
                                                            <td class="tada"><input type="number" name="int_marks" id="int_marks" class="form-control" value="<?php echo $row['int_marks']; ?>" oninput="cal_int_per()" required></td>
                                                            <td class="tada"><input type="number" name="int_tot" id="int_tot" class="form-control" value="<?php echo $row['int_tot']; ?>" oninput="cal_int_per()" required></td>
                                                            <td class="tada"><input type="number" name="int_per" id="int_per" class="form-control" value="<?php echo $row['int_per']; ?>" readonly></td>
                                                        </tr>
                                                        <tr>
                                                            <td>3.</td>
                                                            <td>स्नातक</td>
                                                            <td class="tada"><input type="text" name="grad_board" class="form-control" placeholder="विश्वविद्यालय का नाम" value="<?php echo $row['grad_board']; ?>"></td>
                                                            <td class="tada"><input type="number" name="grad_year" class="form-control" min="1970" max="2024" placeholder="YYYY" value="<?php echo $row['grad_year']; ?>"></td>
                                                            <td class="tada"><input type="number" name="grad_marks" id="grad_marks" class="form-control" oninput="cal_grad_per()" value="<?php echo $row['grad_marks']; ?>"></td>
                                                            <td class="tada"><input type="number" name="grad_tot" id="grad_tot" class="form-control" oninput="cal_grad_per()" value="<?php echo $row['grad_tot']; ?>"></td>
                                                            <td class="tada"><input type="number" name="grad_per" id="grad_per" class="form-control" value="<?php echo $row['grad_per']; ?>" readonly></td>
                                                        </tr>
                                                        <tr>
                                                            <td>4.</td>
                                                            <td>स्नातकोत्तर</td>
                                                            <td class="tada"><input type="text" name="pgrad_board" class="form-control" placeholder="विश्वविद्यालय का नाम" value="<?php echo $row['pgrad_board']; ?>"></td>
                                                            <td class="tada"><input type="number" name="pgrad_year" class="form-control" min="1970" max="2024" placeholder="YYYY" value="<?php echo $row['pgrad_year']; ?>"></td>
                                                            <td class="tada"><input type="number" name="pgrad_marks" id="pgrad_marks" class="form-control" oninput="cal_pgrad_per()" value="<?php echo $row['pgrad_marks']; ?>"></td>
                                                            <td class="tada"><input type="number" name="pgrad_tot" id="pgrad_tot" class="form-control" oninput="cal_pgrad_per()" value="<?php echo $row['pgrad_tot']; ?>"></td>
                                                            <td class="tada"><input type="number" name="pgrad_per" id="pgrad_per" class="form-control" value="<?php echo $row['pgrad_per']; ?>" readonly></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="vpar" required>
                                                <label class="form-check-label" style="color:red; font-weight:bold;">
                                                    उपरोक्त सभी जानकारी मेरी जांच के अनुसार सही है।
                                                </label>
                                            </div>

                                            <div class="text-center mt-3">
                                                <button type="submit" name="step2" class="btn btn-primary">शिक्षा जानकारी सबमिट करें</button>
                                            </div>
                                        </form>

                                        <script>
                                            function calculatePercentage(obtId, totId, perId) {
                                                const obt = parseFloat(document.getElementById(obtId).value || 0);
                                                const tot = parseFloat(document.getElementById(totId).value || 0);
                                                const per = tot ? (obt / tot * 100).toFixed(2) : '';
                                                document.getElementById(perId).value = per;
                                            }

                                            function cal_high_per() {
                                                calculatePercentage("high_marks", "high_tot", "high_per");
                                            }

                                            function cal_int_per() {
                                                calculatePercentage("int_marks", "int_tot", "int_per");
                                            }

                                            function cal_grad_per() {
                                                calculatePercentage("grad_marks", "grad_tot", "grad_per");
                                            }

                                            function cal_pgrad_per() {
                                                calculatePercentage("pgrad_marks", "pgrad_tot", "pgrad_per");
                                            }
                                        </script>
                                    <?php
                                    }
                                    ?>
                                    <!-- end row -->
                                </div>
                            </div>
                        </div> <!-- end col -->
                    </div>
                    <!-- end row -->
                </div> <!-- container-fluid -->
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
    <?php
    if (isset($_POST['step2'])) {

        $high_board = $_POST['high_board'];
        $high_year = $_POST['high_year'];
        $high_marks = $_POST['high_marks'];
        $high_tot = $_POST['high_tot'];
        $high_per = $_POST['high_per'];

        $int_board = $_POST['int_board'];
        $int_year = $_POST['int_year'];
        $int_marks = $_POST['int_marks'];
        $int_tot = $_POST['int_tot'];
        $int_per = $_POST['int_per'];

        $grad_board = $_POST['grad_board'];
        $grad_year = $_POST['grad_year'];
        $grad_marks = $_POST['grad_marks'];
        $grad_tot = $_POST['grad_tot'];
        $grad_per = $_POST['grad_per'];

        $pgrad_board = $_POST['pgrad_board'];
        $pgrad_year = $_POST['pgrad_year'];
        $pgrad_marks = $_POST['pgrad_marks'];
        $pgrad_tot = $_POST['pgrad_tot'];
        $pgrad_per = $_POST['pgrad_per'];

        $sql1 = "update aww_step2 set high_board='$high_board',high_year='$high_year',high_marks='$high_marks',high_tot='$high_tot',high_per='$high_per',int_board='$int_board',int_year='$int_year',int_marks='$int_marks',int_tot='$int_tot',int_per='$int_per',grad_board='$grad_board',grad_year='$grad_year',grad_marks='$grad_marks',grad_tot='$grad_tot',grad_per='$grad_per',pgrad_board='$pgrad_board',pgrad_year='$pgrad_year',pgrad_marks='$pgrad_marks',pgrad_tot='$pgrad_tot',pgrad_per='$pgrad_per', status='Step2' where awc_code='$awc_code'";

        if (mysqli_query($con, $sql1)) {
            echo "<script>
    Swal.fire({
        title: 'Step 2 Submitted Successfully',
        icon: 'success',
        timer: 5000
    }).then((result) => {
        if (result.isConfirmed) {
            window.open('aww_step3.php', '_self');
        }
    });
</script>";
            // echo "<script>window.open('factory.php','_self')</script>";
        } else {
            // Error message with SweetAlert
            echo "<script>
    Swal.fire({
        title: 'Something went wrong',
        text: 'Error: 527',
        icon: 'error'
    }).then((result) => {
        if (result.isConfirmed) {
            window.open('our_aww.php', '_self');
        }
    });
</script>";
        }
    }
    ?>

</body>

</html>