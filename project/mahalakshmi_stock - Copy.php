<!doctype html>
<html lang="en">
<?php require 'head.php';
$fin_year = $_SESSION['fin_year'];
?>

<body data-sidebar="colored">
    <!-- <body data-layout="horizontal" data-topbar="dark"> -->
    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>
        <?php require 'sidebar.php'; ?>
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-12 col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center" style="margin-top:1rem;">
                                                महालक्ष्मी स्टॉक उपलब्धता
                                                <?= $fin_year; ?></h3>
                                        </div>
                                    </div>
                                    <div class="">
                                        <?php
                                        $district = $_SESSION['district'];
                                        $project_code = $_SESSION['project_code'];
                                        $kits = 0;
                                        $kits1 = 0;
                                        $count = 0;
                                        $count1 = 0;
                                        $sqler = "SELECT * FROM maha_allotment_2024 where project='$project_code' and fin_year='$fin_year'";
                                        $resulter = mysqli_query($con, $sqler) or die("Error: Query failed - " . mysqli_error($con));
                                        while ($rower = mysqli_fetch_array($resulter)) {

                                            $kits += $rower['kits'];

                                            $count++;
                                        }
                                        $sqler = "SELECT * FROM maha_ben_2024 where project='$project_code' and fin_year='$fin_year'";
                                        $resulter = mysqli_query($con, $sqler) or die("Error: Query failed - " . mysqli_error($con));

                                        while ($rower = mysqli_fetch_array($resulter)) {

                                            $kits1 += $rower['child_born'];

                                            $count1++;
                                        }
                                        ?>
                                        <h3 class="text-center text-danger">परियोजना वर्तमान शेष राशि</h3>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h4 class="text-center text-info">उपलब्ध किट</h4>
                                                <center><button class="btn btn-lg btn-warning"
                                                        style="border:2px solid black;"><strong><?= $kits - ($kits1); ?></strong></button>
                                                </center>
                                            </div>


                                        </div>
                                        <div class="row">
                                            <div class="col-md-3" style="padding:10px;">
                                                <center>
                                                    <a href="demand_mahalaxmi.php"
                                                        class="btn btn-primary waves-effect waves-light" <i
                                                        class="fa fa-plus" aria-hidden="true"></i> डिमांड किट
                                                    </a>
                                                </center>
                                            </div>

                                            <div class="col-md-3" style="padding:10px;">
                                                <center><button type="button"
                                                        class="btn btn-success waves-effect waves-light"
                                                        data-bs-toggle="modal" data-bs-target=".bs-example-modal-lg1"><i
                                                            class="fa fa-plus"></i> प्राप्त किट प्रविष्टि</button>
                                                </center>
                                            </div>
                                            <div class="col-md-3" style="padding:10px;">
                                                <center><button type="button"
                                                        class="btn btn-success waves-effect waves-light"
                                                        data-bs-toggle="modal" data-bs-target=".bs-example-modal-lg"><i
                                                            class="fa fa-list"></i> प्राप्त लॉग </button></center>
                                                </center>
                                            </div>
                                            <div class="col-md-3" style="padding:10px;">
                                                <center><a href="our_ben_w.php" type="button"
                                                        class="btn btn-danger waves-effect waves-light"><i
                                                            class="fa fa-list"></i> वितरित लॉग</a>
                                                </center>
                                            </div>
                                        </div>
                                    </div><br><br>
                                    <table id="" class="table table-striped table-bordered dt-responsive nowrap"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>S.no</th>
                                                <th>ज़िला</th>
                                                <th>परियोजना</th>
                                                <th>तिमाही (<?= $fin_year;?>)</th>
                                                <th>अनुमानित लाभार्थी</th>
                                                <th>कुल डिमांड किट</th>
                                                <th>पिछला अवशेष</th>
                                                <th>कुल प्राप्त किट</th>
                                                <th>कुल उपलब्ध किट</th>
                                                <th>वितरित किट</th>
                                                <th>शेष किट</th>

                                            </tr>
                                            <tr>
                                                <td colspan="4"></td>
                                                <td><small>a</small></td>
                                                <td><small>b</small></td>
                                                <td><small>c</small></td>
                                                <td><small>d</small></td>
                                                <td><small>e(c+d)</small></td>
                                                <td><small>f</small></td>
                                                <td><small>g(e-f)</small></td>

                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php
                                            $project_code = $_SESSION['project_code'];
                                            $rt = 1;
                                            $quart = '';
                                            $av_kit = 0;
                                            $av_kit1 = 0;

                                            // Query to fetch the data in the desired order
                                            $sqler = "SELECT * FROM maha_allotment_2024 
                                                WHERE project = '$project_code' and fin_year='$fin_year'
                                                ORDER BY CASE 
                                                    WHEN status = 'balance' THEN 0 
                                                    WHEN quarter = 'Apr-May-Jun' THEN 1
                                                    WHEN quarter = 'Jul-Aug-Sep' THEN 2
                                                    WHEN quarter = 'Oct-Nov-Dec' THEN 3
                                                    WHEN quarter = 'Jan-Feb-Mar' THEN 4
                                                    ELSE 5
                                                END";

                                            $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");

                                            while ($row = mysqli_fetch_array($resulter)) {
                                                $bal = 0;
                                                $new_bal = 0;
                                                $bene = 0;
                                                $req_kit = 0;
                                                $kit_dis = 0;
                                                $quart = 0;
                                                $quart = $row['quarter'];
                                                $from_date = '';
                                                $to_date = '';
                                                if ($row['status'] == 'balance') {
                                                    $av_kit1 = $av_kit = $bal = $row['kits'];
                                                    $quart = 0;
                                                } else if ($row['status'] == 'allotment') {
                                                    $new_bal += $row['kits'];
                                                }
                                                $bal = $av_kit1;

                                                $sqler1 = "SELECT * FROM mahalaxmi_demand WHERE project = '$project_code' and quarter='$quart'";
                                                $resulter1 = mysqli_query($con, $sqler1) or die("Error:database not connected");

                                                while ($row1 = mysqli_fetch_array($resulter1)) {
                                                    $bene += $row1['bene'];
                                                    $req_kit += $row1['req_kit'];
                                                }
                                                $hj = 0;

                                                if ($quart != '') {

                                                    if ($quart == 'Apr-May-Jun') {
                                                        $from_date = '2024-04-01';
                                                        $to_date = '2024-06-30';
                                                    } else if ($quart == 'Jul-Aug-Sep') {
                                                        $from_date = '2024-07-01';
                                                        $to_date = '2024-09-30';
                                                    } else if ($quart == 'Oct-Nov-Dec') {
                                                        $from_date = '2024-10-01';
                                                        $to_date = '2024-12-31';
                                                    } else if ($quart == 'Jan-Feb-Mar') {
                                                        $from_date = '2025-01-01';
                                                        $to_date = '2025-03-31';
                                                    }
                                                    $sqler2 = "SELECT * FROM maha_ben_2024 WHERE project = '$project_code' and kit_date between '$from_date' and '$to_date'";
                                                    $resulter2 = mysqli_query($con, $sqler2) or die("Error:database not connected");

                                                    while ($row2 = mysqli_fetch_array($resulter2)) {
                                                        $kit_dis += $row2['child_born'];
                                                    }
                                                }

                                                $av_kit = $new_bal + $bal;
                                                $av_kit1 = $av_kit - $kit_dis;
                                            ?>
                                                <tr class="<?= $f ?>">
                                                    <td><?php echo $rt++; ?></td>
                                                    <td><?php echo $row['district']; ?></td>
                                                    <td><?php echo $row['project']; ?></td>
                                                    <td><?php echo $row['quarter'] == '' ? $row['status'] . ' 2023' : $row['quarter']; ?>
                                                    </td>
                                                    <td><?= $bene ?></td>
                                                    <td><?= $req_kit ?></td>
                                                    <td><?= $bal ?></td>
                                                    <td><?= $new_bal ?></td>
                                                    <td><?= $av_kit ?></td>
                                                    <td><?= $kit_dis ?></td>
                                                    <td><strong><?= $av_kit1 ?></strong></td>


                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>

                                </div>

                            </div>
                        </div>

                        <!-- END ROW -->

                    </div>
                    <!-- container-fluid -->
                </div>
                <!-- End Page-content -->
                <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog"
                    aria-labelledby="myLargeModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="myLargeModalLabel">महालक्ष्मी किट लॉग
                                    प्राप्त किट लॉग</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered dt-responsive nowrap"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>क्रम संख्या</th>
                                                <th>सेक्टर</th>
                                                <th>प्राप्ति की तारीख</th>
                                                <th>प्राप्त किट</th>
                                                <th>तिमाही के लिए प्राप्त हुआ</th>
                                                <th>स्टेटस</th>
                                                <th>संशोधन करे</th>
                                                <th>डिलीट करे</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $rt = 1;

                                            $sqler = "SELECT * FROM maha_allotment_2024 where project='$project_code'";
                                            $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                            while ($rower = mysqli_fetch_array($resulter)) {
                                                $as = '#ffc4c4';
                                                $sign = '-';
                                                if ($rower['status'] == 'balance') {
                                                    $as = '#d4d4f7';
                                                    $sign = '+';
                                                } else if ($rower['status'] == 'allotment') {
                                                    $as = '#d6ffd6';
                                                    $sign = '+';
                                                }
                                            ?>
                                                <tr style="background-color:<?= $as ?>;">
                                                    <td><?php echo $rt++; ?></td>
                                                    <td><?php echo $rower['project'] ?></td>
                                                    <td><?php
                                                        if ($rower['date'] != '0000-00-00') {

                                                            echo date('d-M-Y', strtotime($rower['date']));
                                                        } ?></td>

                                                    <td><?php echo $sign . $rower['kits'] ?></td>
                                                    <td><?= $rower['quarter'] ?></td>

                                                    <td><?php echo $rower['status'] ?></td>
                                                    <td>
                                                        <center><a
                                                                href="mahalakshmi_stock_edit.php?edit_data=<?php echo $rower['id']; ?>"
                                                                class="btn btn-warning"><i
                                                                    class="mdi mdi-grease-pencil"></i></a></center>
                                                    </td>
                                                    <td>
                                                        <center>
                                                            <?php
                                                            if ($rower['status'] == 'allotment') { ?>
                                                                <a href="mahalakshmi_stock_edit.php?delete=<?php echo $rower['id']; ?>"
                                                                    class="edit-link switch-modal">Delete</a>
                                                            <?php } else {
                                                                echo "Can't Delete";
                                                            } ?>
                                                        </center>
                                                    </td>


                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div><!-- /.modal-content -->
                    </div><!-- /.modal-dialog -->
                </div><!-- /.modal -->

                <div class="modal fade bs-example-modal-lg1" tabindex="-1" role="dialog"
                    aria-labelledby="myLargeModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="myLargeModalLabel">महालक्ष्मी किट प्राप्त प्रविष्टि</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <h5 class="text-center text-success">आवंटन किट प्रविष्टि</h5>

                                <?php
                                if (isset($_SESSION['anchal_allot'])) {
                                    // Display flash message
                                ?>

                                    <span class="text-success"><?= $_SESSION['anchal_allot'] ?> Successfully !!!</span>

                                <?php
                                    // Clear the flash data
                                    unset($_SESSION['anchal_allot']);
                                }
                                ?>
                                <?php $r = 1; ?>
                                <form method="POST" action="form_posting.php">
                                    <div class="mb-3 position-relative">
                                        <label for="validationTooltip01"
                                            class="form-label"><small><?= $r++; ?>.)</small> किट आवंटन तिथि</label>
                                        <input type="date" name="alo_date" min="2024-04-01" class="form-control">
                                    </div>
                                    <div class="mb-3 position-relative">
                                        <label><small><?= $r++; ?>.)</small> आवंटित किट संख्या</label>
                                        <input type="text" pattern="^\d*(\.\d{0,3})?$" name="kits" class="form-control"
                                            required placeholder="उपलब्ध आवंटित मात्रा दर्ज करें">
                                    </div>
                                    <?php
                                    $district = $_SESSION['district'];
                                    $project_code = $_SESSION['project_code'];
                                    // Fetch quarters from the "mahalaxmi_demand" table
                                    $query = "SELECT quarter FROM maha_allotment_2024 where district='$district' and project='$project_code' and status='allotment'";
                                    $resulter = mysqli_query($con, $query) or die("Error:databaase not conected 123");
                                    if (mysqli_num_rows($resulter) > 0) {
                                        while ($rower = mysqli_fetch_array($resulter)) {
                                            $existing_quarters[] = $rower['quarter'];
                                        }
                                        $all_quarters = [
                                            "Apr-May-Jun" => "First Quarter (Apr/May/June)",
                                            "Jul-Aug-Sep" => "Second Quarter (July/Aug/Sept)",
                                            "Oct-Nov-Dec" => "Third Quarter (Oct/Nov/Dec)",
                                            "Jan-Feb-Mar" => "Fourth Quarter (Jan/Feb/March)"
                                        ];
                                    ?>
                                        <div class="mb-3 position-relative">
                                            <label for="validationTooltip01"
                                                class="form-label"><small><?= $r++; ?>.)</small> त्रैमास चुनें</label>
                                            <select name="quarter" class="form-control" required>
                                                <option value="" selected disabled>--त्रैमास चुनें--</option>
                                                <?php
                                                foreach ($all_quarters as $value => $label) {
                                                    if (!in_array($value, $existing_quarters)) {
                                                        echo "<option value='$value'>$label</option>";
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    <?php } else { ?>
                                        <div class="mb-3 position-relative">
                                            <label for="validationTooltip01"
                                                class="form-label"><small><?= $r++; ?>.)</small> त्रैमास चुनें</label>
                                            <select name="quarter" class="form-control" required>
                                                <option value="" selected disabled>--त्रैमास चुनें--</option>
                                                <option value="Apr-May-Jun">Apr-May-Jun</option>
                                                <option value="Jul-Aug-Sep">Jul-Aug-Sep</option>
                                                <option value="Oct-Nov-Dec">Oct-Nov-Dec</option>
                                                <option value="Jan-Feb-Mar">Jan-Feb-Mar</option>
                                            </select>
                                        </div>
                                    <?php } ?>
                                    <center><button class="btn btn-success" type="submit" name="maha_allot">आवंटन जमा
                                            करें</button></center>
                                </form>

                            </div>
                        </div><!-- /.modal-content -->
                    </div><!-- /.modal-dialog -->
                </div><!-- /.modal -->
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
                        <input class="form-check-input theme-choice" type="checkbox" id="dark-mode-switch"
                            data-bsStyle="assets/css/bootstrap-dark.min.css"
                            data-appStyle="assets/css/app-dark.min.html">
                        <label class="form-check-label" for="dark-mode-switch">Dark Mode</label>
                    </div>

                    <div class="mb-2">
                        <img src="assets/images/layouts/layout-3.jpg" class="img-fluid img-thumbnail" alt="layout-3">
                    </div>
                    <div class="form-check form-switch mb-5">
                        <input class="form-check-input theme-choice" type="checkbox" id="rtl-mode-switch"
                            data-appStyle="assets/css/app-rtl.min.css">
                        <label class="form-check-label" for="rtl-mode-switch">RTL Mode</label>
                    </div>


                </div>

            </div> <!-- end slimscroll-menu-->
        </div>
        <!-- /Right-bar -->

        <?php include 'bottom_links.php'; ?>
</body>

</html>