<!doctype html>
<html lang="en">


<?php require 'head.php'; ?>
<script>
    function updateGenderFields() {
        const numChildren = document.querySelector('input[name="child_born"]').value;
        const genderFields = document.getElementById('genderFields');

        genderFields.innerHTML = '';

        for (let i = 1; i <= numChildren; i++) {
            genderFields.innerHTML += `
                    <select name="gender_${i}" class="form-control mt-2" required>
                        <option value="" selected disabled>Choose ${i} child gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>`;
        }
    }
</script>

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

                        <div class="col-xl-12 col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-md flex-shrink-0">
                                            <span class="avatar-title bg-subtle-primary text-primary rounded fs-2">
                                                <i class="mdi mdi-human-pregnant"></i>
                                            </span>
                                        </div>

                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">हमारे लाभार्थी: महालक्ष्मी
                                                किट</h3>

                                        </div>
                                        <button type="button" style="float:right;"
                                            class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal"
                                            data-bs-target=".bs-example-modal-lg"><i class="fa fa-plus"></i> नये
                                            लाभार्थी का पंजीकरण करें</button>
                                    </div>
                                    <form class="row gy-2 gx-3 align-items-center mt-3 mb-3" action="" method="post">
                                        <div class="col-md-3">
                                            <label>Choose Financial Year</label>
                                            <select name="fin_year" class="form-select" required>
                                                <option selected disabled value="">Select Year</option>
                                                <option value="2024-2025">2024-2025</option>
                                                <option value="2025-2026">2025-2026</option>
                                                <option value="2026-2027">2026-2027</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Choose Month</label>
                                            <select name="fc_month" id="fc_month" class="form-control">
                                                <option selected disabled>Monthwise Report</option>
                                                <option value="All">All Months</option>
                                                <?php
                                                $sql = mysqli_query($con, "SELECT * FROM month");
                                                while ($row = mysqli_fetch_array($sql)) {
                                                    echo "<option value='" . $row['show_name'] . "'>" . $row['month_name'] . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label>&nbsp;</label><br>
                                            <button type="submit" name="filter_m"
                                                class="btn btn-primary">Submit</button>
                                        </div>
                                    </form>
                                    <div class="table-responsive">

                                        <?php
                                        $district = $_SESSION['district'];
                                        $db_name = $_SESSION['sdname'];
                                        $sector = $_SESSION['sector'];
                                        ?>

                                        <?php
                                        if (isset($_POST['filter_m'])) {
                                            $_SESSION['fc_month'] = $fc_month = $_POST['fc_month'];
                                            $_SESSION['fin_year'] = $fin_year = $_POST['fin_year'];
                                        } else {
                                            $_SESSION['fc_month'] = 'All';
                                            $_SESSION['fin_year'] = $fin_year = '2025-2026';
                                        }
                                        ?>

                                        <br>
                                        <h4 class="text-center mb-4">For the year : <span
                                                style="color:red"><?= $fin_year; ?></span> and Month : <span
                                                style="color:red"><?= $_SESSION['fc_month'] ?></span></h4>

                                        <table id="datatable-buttons"
                                            class="table table-striped table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>क्रम संख्या</th>
                                                    <th>अपडेट</th>
                                                    <th>डिलीट </th>
                                                    <th>नाम</th>
                                                    <th>जन्म तिथि</th>
                                                    <th>किट वितरण तिथि</th>
                                                    <th>जाति श्रेणी</th>
                                                    <th>मोबाइल नंबर</th>
                                                    <th>आधार नंबर</th>
                                                    <th>वितरण संख्या</th>
                                                    <th>डिलीवरी की तारीख</th>
                                                    <th>बच्चों की जन्म की संख्या</th>
                                                    <th>आंगनवाड़ी केंद्र का नाम</th>
                                                    <th>आंगनवाड़ी केंद्र कोड</th>
                                                    <th>पता</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $rt = 1;
                                                if ($_SESSION['fc_month'] == 'All') {
                                                    $sqler = "SELECT * FROM maha_ben_2024 where sector='$sector' and fin_year='$fin_year'";
                                                } else {
                                                    $sqler = "SELECT * FROM maha_ben_2024 where sector='$sector' and month='$fc_month' and fin_year='$fin_year'";
                                                }
                                                $total_childborn = 0;
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 1234");
                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                    $total_childborn += $rower['child_born'];
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td>
                                                            <?php if ($rower['status'] == 'Pending') { ?>
                                                                <a href="our_ben_w_edit.php?edit_maha_ben=<?php echo $rower['id']; ?>"
                                                                    class="btn btn-info" target="_blank">Edit</a><?php } else if ($rower['status'] == 'Request') {
                                                                echo "Request Sent";
                                                            } else {
                                                                ?><a
                                                                        href="our_ben_w.php?edit_maha_req=<?php echo $rower['id']; ?>"
                                                                        class="btn btn-info">एडिट करने का
                                                                        अनुरोध करें </a><?php } ?>
                                                        </td>
                                                        <td>
                                                            <?php if ($rower['status'] == 'Delete') {
                                                                echo "Request Sent";
                                                            } else {
                                                                ?><a
                                                                    href="our_ben_w.php?edit_maha_del=<?php echo $rower['id']; ?>"
                                                                    class="btn btn-danger">डिलीट करने का
                                                                    अनुरोध करें </a><?php } ?>
                                                        </td>

                                                        <td><?php echo $rower['name'] ?></td>
                                                        <td><?php echo date('d-M-Y', strtotime($rower['dob'])); ?></td>
                                                        <td><?php echo date('d-M-Y', strtotime($rower['kit_date'])); ?></td>
                                                        <td><?php echo $rower['caste_category'] ?></td>
                                                        <td><?php echo $rower['ben_mob'] ?></td>
                                                        <td><?php echo $rower['adhar_num'] ?></td>

                                                        <td><?php echo $rower['del_no'] ?></td>
                                                        <td><?php echo date('d-M-Y', strtotime($rower['del_date'])); ?></td>
                                                        <td><?php echo $rower['child_born'] ?></td>
                                                        <td><?php echo $rower['awc_name'] ?></td>
                                                        <td><?php echo $rower['awc_code'] ?></td>
                                                        <td><?php echo $rower['address'] ?></td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <h4 class="text-center text-danger">Total Number of Distributed Kits in this Quarter
                                        :
                                        <?= $total_childborn; ?>
                                    </h4>
                                </div>
                            </div>
                        </div>


                    </div>

                    <!-- END ROW -->

                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->
            <?php if (isset($_GET['edit_maha_req'])) {
                $edi_id = $_GET['edit_maha_req'];

                $sqler = "update maha_ben_2024 set status='Pending' where id='$edi_id'";
                $result = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($result) {
                    echo "<script>alert('Request Sent Successfully...')</script>";
                    echo "<script>window.open('our_ben_w.php','_self')</script>";
                } else {
                    echo "<script>alert('Something went Wrong...')</script>";
                    echo "<script>window.open('our_ben_w.php','_self')</script>";
                }
            }
            if (isset($_GET['edit_maha_del'])) {
                $edi_id = $_GET['edit_maha_del'];

                $sqler = "update maha_ben_2024 set status='Delete' where id='$edi_id'";
                $result = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($result) {
                    echo "<script>alert('Request Sent Successfully...')</script>";
                    echo "<script>window.open('our_ben_w.php','_self')</script>";
                } else {
                    echo "<script>alert('Something went Wrong...')</script>";
                    echo "<script>window.open('our_ben_w.php','_self')</script>";
                }
            } ?>
            <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="myLargeModalLabel">महालक्ष्मी किट के लिए नए लाभार्थी का पंजीकरण
                                करें
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <h5 class="text-center text-danger mb-4">वितरण प्रविष्टि</h5>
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
                                    <div class="col-md-6 mb-3">
                                        <label>वित्तीय वर्ष</label>
                                        <select name="fin_year" class="form-select" required="">
                                            <option value="" selected disabled>--वित्तीय वर्ष चुनें--</option>
                                            <option value="2024-2025">2024-2025</option>
                                            <option value="2025-2026">2025-2026</option>
                                            <!-- <option value="2026-2027">2026-2027</option> -->
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label>लाभार्थी का नाम</label>
                                        <input type="text" class="form-control" value="" name="name" required
                                            placeholder="यहाँ नाम दर्ज करें" />
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label>जन्म तिथि</label>
                                        <?php
                                        $max_date = (new DateTime('-18 years'))->format('Y-m-d');
                                        $min_date = (new DateTime('-60 years'))->format('Y-m-d');
                                        ?>

                                        <input type="date" class="form-control" name="dob" id="dob"
                                            max="<?= $max_date; ?>" min="<?= $min_date; ?>" required
                                            placeholder="जन्म तिथि दर्ज करें" />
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
                                    <div class="col-md-6 mb-3">
                                        <label>किट वितरण तिथि</label>
                                        <?php $date = date('Y-m-d'); ?>
                                        <input type="date" class="form-control" value="" max="<?= $date; ?>"
                                            min="2024-04-01" name="kit_date" required />
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <div class="col-md-4 mb-3">
                                        <label>जाति वर्ग</label>
                                        <select name="caste_category" class="form-select" required="">
                                            <option value="" selected disabled>--जाति वर्ग चुनें--</option>
                                            <option value="GEN">जनरल</option>
                                            <option value="SC">अनुसूचित जाति</option>
                                            <option value="ST">अनुसूचित जनजाति</option>
                                            <option value="OBC">अन्य पिछड़ा वर्ग</option>
                                            <option value="Other">अन्य</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label>लिंग</label>
                                        <input type="text" class="form-control" style="background-color:#f8eeee;"
                                            name="gender" required value="Female" readonly />
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label>लाभार्थी मोबाइल</label>
                                        <input type="text" class="form-control" value="" name="mobile" pattern="\d{10}"
                                            required placeholder="10 अंकों का मोबाइल नंबर दर्ज करें" />
                                    </div>
                                </div>
                                <div class="mb-3 row">

                                    <div class="col-md-6 mb-3">
                                        <label>लाभार्थी का आधार नं.</label>
                                        <input type="text" class="form-control" name="adhar_num" pattern="\d{12}"
                                            required placeholder="12 अंकों का आधार नंबर दर्ज करें" />
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>लाभार्थी का प्रकार</label><br>
                                        <input type="text" class="form-control" style="background-color:#f8eeee;"
                                            name="ben_type" required value="Lactating" readonly />

                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <?php
                                    $dte = date('Y-m-d');
                                    ?>
                                    <div class="col-md-6 mb-3">
                                        <label>डिलीवरी संख्या</label><br>
                                        <select name="del_no" class="form-select" required="">
                                            <option value="" selected disabled>--डिलीवरी संख्या चुनें--</option>
                                            <option value="First">प्रथम</option>
                                            <option value="Second">द्वितीय</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>डिलीवरी की तारीख</label>
                                        <input type="date" class="form-control" name="del_date" required
                                            placeholder="डिलीवरी की तारीख दर्ज करें" max="<?= $dte ?>" />
                                    </div>


                                </div>
                                <div class="mb-3 row">
                                    <div class="col-md-6 mb-3">
                                        <label for="child_born">जन्मे बच्चों की संख्या:</label>
                                        <input type="number" id="child_born" class="form-control" name="child_born"
                                            value="0" min="1" max="3" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div id="child_gender_section">

                                        </div>

                                        <script>
                                            document.getElementById('child_born').addEventListener('input', function () {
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
                                    <div class="col-md-6 mb-3">
                                        <label>पता</label>
                                        <textarea name="address" class="form-control"> </textarea>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>आंगनवाड़ी केंद्र</label>
                                        <select name="awc_code" class="form-select" required>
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
                                            <button type="submit" name="ben_reg_women"
                                                class="btn btn-primary waves-effect waves-light me-1">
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
                    <input class="form-check-input theme-choice" type="checkbox" id="dark-mode-switch"
                        data-bsStyle="assets/css/bootstrap-dark.min.css" data-appStyle="assets/css/app-dark.min.html">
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