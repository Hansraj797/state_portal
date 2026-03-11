<!doctype html>
<html lang="en">
<?php require 'head.php'; ?>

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
                        <div class="col-xl-2 col-md-2"></div>
                        <div class="col-xl-8 col-md-8">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">महालक्ष्मी स्टॉक उपलब्धता
                                                2024-25</h3>
                                        </div>
                                    </div>
                                    <div class="">
                                        <?php
                                        $district = $_SESSION['district'];
                                        $db_name = $_SESSION['sdname'];
                                        $sector = $_SESSION['sector'];
                                        $kits = 0;
                                        $count = 0;
                                        $sqler = "SELECT * FROM maha_allotment where sector='$sector'";
                                        $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                        while ($rower = mysqli_fetch_array($resulter)) {

                                            $kits += $rower['kits'];

                                            $count++;
                                        }
                                        $sqler = "SELECT * FROM maha_ben where sector='$sector'";
                                        $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                        while ($rower = mysqli_fetch_array($resulter)) {

                                            $kits -= $rower['child_born'];

                                            $count++;
                                        }
                                        if ($count != 0) {
                                        ?>
                                            <h3 class="text-center text-danger">सेक्टर वर्तमान शेष राशि</h3>
                                            <hr>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <h4 class="text-center text-info">उपलब्ध किट</h4>
                                                    <center><button class="btn btn-lg btn-warning" style="border:2px solid black;"><strong><?= $kits; ?></strong></button>
                                                    </center>
                                                </div>


                                            </div>
                                            <dixv class="row">
                                                <div class="col-md-3" style="padding:10px;">
                                                    <center><button type="button" class="btn btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".bs-example-modal-lg1"><i class="fa fa-plus"></i> प्राप्त प्रविष्टि</button></center>
                                                </div>
                                                <div class="col-md-3" style="padding:10px;">
                                                    <center><button type="button" class="btn btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".bs-example-modal-lg"><i class="fa fa-list"></i> प्राप्त लॉग </button></center>
                                                    <!--<a href="rec_stock_maha.php" type="button" class="btn btn-success waves-effect waves-light"><i class="fa fa-list"></i> प्राप्त लॉग</a> -->
                                                    </center>
                                                </div>
                                                <div class="col-md-3" style="padding:10px;">
                                                    <center>
                                                        <?php
                                                        if($kits>0)
                                                        {
                                                        ?>
                                                        <button type="button" class="btn btn-danger waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".bs-example-modal-lg2"><i class="fa fa-plus"></i> वितरित किट</button
                                                        >
                                                        <?php } else{?>
                                                        No Kits to distribute
                                                        <?php } ?>
                                                        </center>
                                                </div>
                                                <div class="col-md-3" style="padding:10px;">
                                                    <center><a href="our_ben_w.php" type="button" class="btn btn-danger waves-effect waves-light"><i class="fa fa-list"></i> वितरित लॉग</a>
                                                    </center>
                                                </div>

                                            </dixv>
                                    </div>


                                <?php } else {
                                ?>
                                    <form method="POST" action="form_posting.php">
                                        <div class="row">
                                            <div class="col-md-3">
                                            </div>
                                            <div class="col-md-6 row" style="border:2px solid blue; border-radius:5px; padding:10px 0px;">
                                                <h5 class="text-center text-success">2023-24 शेष स्टॉक दर्ज करें
                                                    आगे बढ़ें <i class="mdi mdi-stack-overflow"></i></h5>
                                                <div class="col-md-12">
                                                    <h4 class="text-center text-info">बैलेंस किट स्टॉक में उपलब्ध</h4>
                                                    <p class="text-center text-info"><input type="number" name="kits" class="form-control" placeholder="बैलेंस दर्ज करें उपलब्ध किट" required></p>
                                                </div>

                                                <div class="col-md-12">
                                                    <p class="text-danger text-center" style="font-size:12px; font-weight:600;">नोट: वित्तीय वर्ष 2023-24 से आगे ले जाई गई शेष राशि दर्ज करें!!! </p>
                                                    <center> <input type="submit" class="btn btn-info" name="maha_stats"></center>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                            </div>
                                        </div>
                                    </form>
                                <?php
                                        }
                                ?>
                                </div>

                            </div>
                        </div>
                        <div class="col-xl-2 col-md-2"></div>

                        <!-- END ROW -->

                    </div>
                    <!-- container-fluid -->
                </div>
                <!-- End Page-content -->
                <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="myLargeModalLabel">महालक्ष्मी किट लॉग
                                प्राप्त किट लॉग</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>क्रम संख्या</th>
                                                <th>सेक्टर</th>
                                                <th>प्राप्ति की तारीख</th>
                                                <th>प्राप्त किट</th>
                                                <th>तिमाही के लिए प्राप्त हुआ</th>
                                                <th>स्टेटस</th>
                                                <th>संशोधन करे</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $rt = 1;

                                            $sqler = "SELECT * FROM maha_allotment where sector='$sector'";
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
                                                    <td><?php echo $rower['sector'] ?></td>
                                                    <td><?php echo date('d-M-Y', strtotime($rower['date'])); ?></td>
                                                    <td><?php echo $sign . $rower['kits'] ?></td>
                                                    <td><?= $rower['quarter'] ?></td>

                                                    <td><?php echo $rower['status'] ?></td>
                                                    <td><center><a href="mahalakshmi_stock_edit.php?edit_data=<?php echo $rower['id']; ?>" class="btn btn-warning"><i class="mdi mdi-grease-pencil"></i></a></center></td>

                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div><!-- /.modal-content -->
                    </div><!-- /.modal-dialog -->
                </div><!-- /.modal -->

                <div class="modal fade bs-example-modal-lg1" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="myLargeModalLabel">महालक्ष्मी किट प्राप्त प्रविष्टि</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <h5 class="text-center text-success">आबंटन प्रविष्टि</h5>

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
                                        <label for="validationTooltip01" class="form-label"><small><?= $r++; ?>.)</small> आबंटन तिथि</label>
                                        <input type="date" name="alo_date" min="2024-04-01" class="form-control">
                                    </div>
                                    <div class="mb-3 position-relative">
                                        <label><small><?= $r++; ?>.)</small> आवंटित किट संख्या</label>
                                        <input type="text" pattern="^\d*(\.\d{0,3})?$" name="kits" class="form-control" required placeholder="उपलब्ध आवंटित मात्रा दर्ज करें">
                                    </div>
                                    <div class="mb-3 position-relative">
                                        <label for="validationTooltip01" class="form-label"><small><?= $r++; ?>.)</small> क्वार्टर चुनें</label>
                                        <select name="quarter" class="form-control" required>
                                            <option value="" selected disabled>--क्वार्टर चुनें--</option>
                                            <option value="Apr-May-June">Apr-May-Jun</option>
                                            <option value="Jul-Aug-Sep">Jul-Aug-Sep</option>
                                            <option value="Oct-Nov-Dec">Oct-Nov-Dec</option>
                                            <option value="Jan-Feb-Mar">Jan-Feb-Mar</option>
                                        </select>
                                    </div>
                                    <center><button class="btn btn-success" type="submit" name="maha_allot">आवंटन जमा करें</button></center>
                                </form>

                            </div>
                        </div><!-- /.modal-content -->
                    </div><!-- /.modal-dialog -->
                </div><!-- /.modal -->
                <div class="modal fade bs-example-modal-lg2" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="myLargeModalLabel">महालक्ष्मी किट वितरण प्रविष्टि</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <?php $r = 1; ?>
                                <h5 class="text-center text-danger">वितरण प्रविष्टि</h5>
                                <?php
                                if (isset($_SESSION['anchal_consum'])) {
                                    // Display flash message
                                ?>

                                    <span class="text-danger"><?= $_SESSION['anchal_consum'] ?> Successfully !!!</span>

                                <?php
                                    // Clear the flash data
                                    unset($_SESSION['anchal_consum']);
                                }
                                ?>
                                <form action="form_posting.php" Method="POST">

                                    <div class="mb-3 row">
                                        <div class="col-md-4">
                                            <label>लाभार्थी का नाम</label>
                                            <input type="text" class="form-control" value="" name="name" required placeholder="यहाँ नाम दर्ज करें" />
                                        </div>

                                        <div class="col-md-4">
                                            <label>जन्म तिथि</label>
                                            <?php
                                            $max_date = (new DateTime('-18 years'))->format('Y-m-d');
                                            $min_date = (new DateTime('-60 years'))->format('Y-m-d');
                                            ?>

                                            <input type="date" class="form-control" name="dob" id="dob" max="<?= $max_date; ?>" min="<?= $min_date; ?>" required placeholder="जन्म तिथि दर्ज करें" />
                                            <span id="dobError" style="color: red;"></span>

                                            <script>
                                                // Function to validate date of birth
                                                function validateDOB() {
                                                    var dobInput = document.getElementById('dob').value;
                                                    var dob = new Date(dobInput);
                                                    var today = new Date();
                                                    var age = today.getFullYear() - dob.getFullYear();
                                                    var monthDiff = today.getMonth() - dob.getMonth();
                                                    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
                                                        age--;
                                                    }
                                                    if (age < 18) {
                                                        document.getElementById('dobError').innerHTML = 'Beneficiary must be 18 years old.';
                                                        return false;
                                                    } else {
                                                        document.getElementById('dobError').innerHTML = '';
                                                        return true;
                                                    }
                                                }

                                                // Attach event listener to the date of birth input field
                                                document.getElementById('dob').addEventListener('change', validateDOB);
                                            </script>
                                        </div>
                                        <div class="col-md-4">
                                            <label>किट वितरण तिथि</label>
                                            <?php $date = date('Y-m-d'); ?>
                                            <input type="date" class="form-control" value="" max="<?= $date; ?>" min="2024-04-01" name="kit_date" />
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <div class="col-md-4">
                                            <label>जाति वर्ग</label>
                                            <select name="caste_category" class="form-control" required="">
                                                <option value="" selected disabled>--जाति वर्ग चुनें--</option>
                                                <option value="GEN">जनरल</option>
                                                <option value="SC">अनुसूचित जाति</option>
                                                <option value="ST">अनुसूचित जनजाति</option>
                                                <option value="OBC">अन्य पिछड़ा वर्ग</option>
                                                <option value="Other">अन्य</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label>लिंग</label>
                                            <input type="text" class="form-control" style="background-color:#f8eeee;" name="gender" required value="Female" readonly />
                                        </div>
                                        <div class="col-md-4">
                                            <label>लाभार्थी मोबाइल</label>
                                            <input type="text" class="form-control" value="" name="mobile" required placeholder="10 अंकों का मोबाइल नंबर दर्ज करें" />
                                        </div>
                                    </div>
                                    <div class="mb-3 row">

                                        <div class="col-md-6    ">
                                            <label>लाभार्थी का आधार नं.</label>
                                            <input type="text" class="form-control" name="adhar_num" required placeholder="12 अंकों का आधार नंबर दर्ज करें" />
                                        </div>
                                        <div class="col-md-6">
                                            <label>लाभार्थी का प्रकार</label><br>
                                            <input type="text" class="form-control" style="background-color:#f8eeee;" name="ben_type" required value="Lactating" readonly />

                                        </div>

                                    </div>

                                    <div class="mb-3 row">
                                        <?php
                                        $dte = date('Y-m-d');
                                        ?>
                                        <div class="col-md-6">
                                            <label>डिलीवरी संख्या</label><br>
                                            <select name="del_no" class="form-control" required="">
                                                <option value="" selected disabled>--डिलीवरी संख्या चुनें--</option>
                                                <option value="First">प्रथम</option>
                                                <option value="Second">द्वितीय</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label>डिलीवरी की तारीख</label>
                                            <input type="date" class="form-control" name="del_date" required placeholder="डिलीवरी की तारीख दर्ज करें" max="<?= $dte ?>" />
                                        </div>


                                    </div>
                                    <div class="mb-3 row">
                                        <div class="col-md-6">
                                            <label for="child_born">जन्मे बच्चों की संख्या:</label>
                                            <input type="number" id="child_born" class="form-control" name="child_born" value="0" min="1" max="3" required>
                                        </div>
                                        <div class="col-md-6">
                                            <div id="child_gender_section">

                                            </div>

                                            <script>
                                                document.getElementById('child_born').addEventListener('input', function() {
                                                    var numChild = parseInt(this.value);
                                                    var childGenderSection = document.getElementById('child_gender_section');
                                                    childGenderSection.innerHTML = ''; // Clear previous gender options

                                                    // Generate gender selection for each child based on the number of children chosen
                                                    for (var i = 1; i <= numChild; i++) {
                                                        var childDiv = document.createElement('div');
                                                        childDiv.className = 'child-gender';

                                                        var childLabel = document.createElement('label');
                                                        childLabel.textContent = "Gender for Child " + i + ":";

                                                        var maleInput = document.createElement('input');
                                                        maleInput.type = 'radio';
                                                        maleInput.id = 'child_' + i + '_male';
                                                        maleInput.name = 'gender_' + i; // Unique name for each group of radio buttons
                                                        maleInput.value = 'male';
                                                        maleInput.required = true;

                                                        var maleLabel = document.createElement('label');
                                                        maleLabel.setAttribute('for', 'child_' + i + '_male');
                                                        maleLabel.textContent = 'Male';

                                                        var femaleInput = document.createElement('input');
                                                        femaleInput.type = 'radio';
                                                        femaleInput.id = 'child_' + i + '_female';
                                                        femaleInput.name = 'gender_' + i; // Unique name for each group of radio buttons
                                                        femaleInput.value = 'female';
                                                        femaleInput.required = true;

                                                        var femaleLabel = document.createElement('label');
                                                        femaleLabel.setAttribute('for', 'child_' + i + '_female');
                                                        femaleLabel.textContent = 'Female';

                                                        childDiv.appendChild(childLabel);
                                                        childDiv.appendChild(maleInput);
                                                        childDiv.appendChild(maleLabel);
                                                        childDiv.appendChild(femaleInput);
                                                        childDiv.appendChild(femaleLabel);

                                                        childGenderSection.appendChild(childDiv);
                                                    }
                                                });
                                            </script>

                                        </div>
                                    </div>


                                    <div class="mb-3 row">
                                        <div class="col-md-6">
                                            <label>पता</label>
                                            <textarea name="address" class="form-control"> </textarea>
                                        </div>
                                        <div class="col-md-6">
                                            <label>आंगनवाड़ी केंद्र</label>
                                            <select name="awc_code" class="form-control" required>
                                                <option selected disabled value="">----आंगनवाड़ी केंद्र चुनें(कोड)----
                                                </option>
                                                <?php
                                                $rt = 1;
                                                $db_name = $_SESSION['sdname'];
                                                $sector = $_SESSION['sector'];
                                                $sqler = "SELECT * FROM $db_name where sector='$sector'";
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                ?>
                                                    <option value="<?= $rower['awc_code'] ?>">
                                                        <?= $rower['awc'] . '(' . $rower['awc_code'] . ')' ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>

                                    </div>
                                    <div class="mb-0">
                                        <div>
                                            <center>
                                                <label><input type="checkbox" name="" required>सभी जानकारी
                                                    सही ढंग से दर्ज की गई है</label><br>
                                                <button type="submit" name="ben_reg_women" class="btn btn-primary waves-effect waves-light me-1">
                                                    लाभार्थी पंजीकृत करें
                                                </button>
                                            </center>
                                        </div>
                                    </div>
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