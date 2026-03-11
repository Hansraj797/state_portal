<!doctype html>
<html lang="en">

<?php require 'head.php'; ?>
<style>
    .table-scroll {
        /* max-height: 700px; */
        overflow-y: auto;
        position: relative;
    }

    /* td iframe {
        pointer-events: none;
        position: absolute;
        left: -9999px;
    } */

    .blink {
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

<body data-sidebar="colored">
    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>

        <!-- ========== Left Sidebar Start ========== -->
        <?php require 'sidebar.php';
        ?>

        <?php
        if (isset($_GET['form_id'])) {
            $form_id = $_GET['form_id'];
        }
        ?>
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
                                                <i class="ri-user-follow-fill"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3">Anganwadi Worker</h3>
                                        </div>
                                    </div>
                                    <a href="awc_merit.php" class="btn btn-primary">Back</a>
                                    <div class="table-responsive mt-5">
                                        <form action="" method="POST">

                                            <table class="table table-striped table-bordered dt-responsive nowrap"
                                                style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                <thead>
                                                    <tr>
                                                        <th>S.no</th>
                                                        <th>Document Name</th>
                                                        <th>Doucment Preview</th>
                                                        <th>Current Status</th>
                                                        <th>Add Status</th>
                                                        <th>Remark</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    <?php
                                                    $rt = 1;
                                                    $a = 1;

                                                    // Fetch saved verification data for this form_id
                                                    $saved = [];
                                                    $remark = [];
                                                    $sql1 = "SELECT doc_en_name, status, remark FROM aww_doc_verify WHERE form_id='$form_id'";
                                                    $result1 = mysqli_query($con, $sql1);
                                                    while ($row1 = mysqli_fetch_assoc($result1)) {
                                                        $saved[$row1['doc_en_name']] = $row1['status'];
                                                        $remark[$row1['doc_en_name']] = $row1['remark'];
                                                    }

                                                    $sql = "SELECT * FROM aww_step3 WHERE form_id='$form_id'";
                                                    $result = mysqli_query($con, $sql);

                                                    while ($row = mysqli_fetch_assoc($result)) {

                                                        $documents = [
                                                            ['name' => 'फोटो', 'en_name' => 'pp_img', 'img' => $row['pp_img']],
                                                            ['name' => 'हस्ताक्षर', 'en_name' => 'sign_img', 'img' => $row['sign_img']],
                                                            ['name' => 'स्थाई निवास/मूल निवास प्रमाण पत्र', 'en_name' => 'niwas_img', 'img' => $row['niwas_img']],
                                                            ['name' => 'नियुक्ति पत्र', 'en_name' => 'appoint_img', 'img' => $row['appoint_img']],
                                                            ['name' => 'योगदान आख्या', 'en_name' => 'join_img', 'img' => $row['join_img']],
                                                            ['name' => 'राज्य स्तरीय पुरस्कार', 'en_name' => 'state_award_img', 'img' => $row['state_award_img']],
                                                            ['name' => 'राष्ट्रीय पुरस्कार', 'en_name' => 'national_award_img', 'img' => $row['national_award_img']],
                                                            ['name' => 'दिव्यांग प्रमाणपत्र', 'en_name' => 'divyang_img', 'img' => $row['divyang_img']],
                                                            ['name' => 'स्वतंत्रता संग्राम सेनानी प्रमाणपत्र', 'en_name' => 'senani_img', 'img' => $row['senani_img']],
                                                            ['name' => 'उत्तराखंड आंदोलनकारी प्रमाणपत्र', 'en_name' => 'andolan_img', 'img' => $row['andolan_img']],
                                                            ['name' => 'जाति प्रमाणपत्र', 'en_name' => 'caste_img', 'img' => $row['caste_img']],
                                                        ];

                                                        foreach ($documents as $doc):
                                                            if (!empty($doc['img'])):

                                                                $current_status = (!empty($saved[$doc['en_name']])) ? $saved[$doc['en_name']] : '<span class="blink">! Not Filled</span>';

                                                                $current_remark  = isset($remark[$doc['en_name']]) ? $remark[$doc['en_name']] : '';
                                                    ?>
                                                                <tr>
                                                                    <td><?= $a ?></td>

                                                                    <td>
                                                                        <?= $doc['name'] ?>
                                                                        <input type="hidden" name="form_id" value="<?= $form_id; ?>">
                                                                        <input type="hidden" name="doc_name[]" value="<?= $doc['name']; ?>">
                                                                        <input type="hidden" name="doc_en_name[]" value="<?= $doc['en_name']; ?>">
                                                                        <input type="hidden" name="img_name[]" value="<?= $doc['img']; ?>">
                                                                    </td>

                                                                    <td>
                                                                        <iframe src="../assets/aww_doc/<?= $doc['img'] ?>"
                                                                            style="width:700px; height:300px; border:1px solid #ccc; border-radius:10px;"></iframe>

                                                                        <a href="../assets/aww_doc/<?= $doc['img'] ?>" target="_blank"
                                                                            style="display:block; text-align:center; margin-top:6px; font-size:13px;">
                                                                            View Full <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                    </td>

                                                                    <td><?= $current_status ?></td>

                                                                    <td>
                                                                        <fieldset style="border:0;">
                                                                            <label style="color:green;">पूर्णतः सही</label>
                                                                            <input type="radio" name="status_<?= $rt ?>" value="पूर्णतः सही">

                                                                            <br>
                                                                            <label style="color:#DD571C;">जाँच योग्य</label>
                                                                            <input type="radio" name="status_<?= $rt ?>" value="जाँच योग्य">

                                                                            <br>
                                                                            <label style="color:red;">त्रुटिपूर्ण</label>
                                                                            <input type="radio" name="status_<?= $rt ?>" value="त्रुटिपूर्ण">
                                                                        </fieldset>
                                                                    </td>

                                                                    <td>
                                                                        <textarea name="remark_<?= $rt ?>" cols="30" rows="5"><?php echo $current_remark; ?></textarea>
                                                                    </td>
                                                                </tr>
                                                    <?php
                                                                $rt++;
                                                                $a++;
                                                            endif;
                                                        endforeach;
                                                    }
                                                    ?>
                                                </tbody>

                                            </table>

                                            <center>
                                                <button type="submit" name="add_ver" class="btn btn-primary">Submit</button>
                                            </center>
                                        </form>
                                        <script>
                                            document.querySelector("form").addEventListener("submit", function(e) {
                                                // Loop to validate each row
                                                const rows = document.querySelectorAll("tbody tr");

                                                for (let row of rows) {

                                                    const radio = row.querySelector("input[type='radio']:checked");
                                                    const remark = row.querySelector("textarea");

                                                    // If no radio selected → show one message and stop
                                                    if (!radio) {
                                                        alert("कृपया सभी डॉक्यूमेंट के लिए स्टेटस चयन करें।");
                                                        e.preventDefault();
                                                        return;
                                                    }

                                                    // If remark is required but empty → show one message and stop
                                                    if ((radio.value === "जाँच योग्य" || radio.value === "त्रुटिपूर्ण") &&
                                                        remark.value.trim() === "") {
                                                        alert("Remark अनिवार्य है जब स्टेटस 'जाँच योग्य' या 'त्रुटिपूर्ण' चुना गया हो।");
                                                        remark.focus();
                                                        e.preventDefault();
                                                        return;
                                                    }
                                                }
                                            });
                                        </script>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- END ROW -->

                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <?php include 'footer.php';
            ?>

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




    <?php
    if (isset($_POST['add_ver'])) {

        $form_id      = $_POST['form_id'];
        $doc_names    = $_POST['doc_name'];
        $doc_en_names = $_POST['doc_en_name'];
        $img_names    = $_POST['img_name'];

        // ⛔ Step 1: Check if entries already exist for this form_id
        $check_sql = "SELECT form_id FROM aww_doc_verify WHERE form_id = '$form_id' LIMIT 1";
        $check_res = mysqli_query($con, $check_sql);

        if (mysqli_num_rows($check_res) > 0) {
            echo "<script>alert('Verification already submitted for this Form ID. You cannot resubmit.'); window.history.back();</script>";
            exit();
        }

        // Step 2: If NOT exists → Insert new records
        for ($i = 0; $i < count($doc_names); $i++) {

            $doc      = $doc_names[$i];
            $doc_en   = $doc_en_names[$i];
            $img_name = $img_names[$i];

            $row_index = $i + 1;

            $status = isset($_POST["status_$row_index"]) ? $_POST["status_$row_index"] : '';
            $remark = isset($_POST["remark_$row_index"]) ? $_POST["remark_$row_index"] : '';

            date_default_timezone_set("Asia/Calcutta");
            $date = date('Y-m-d H:i:s');
            $user_ip = $_SERVER['REMOTE_ADDR'];

            $sql = "INSERT INTO aww_doc_verify 
                (form_id, doc_name, doc_en_name, img_name, status, remark, user_ip, added_on)
                VALUES 
                ('$form_id', '$doc', '$doc_en', '$img_name', '$status', '$remark', '$user_ip', '$date')";

            mysqli_query($con, $sql);
        }

        echo "<script>alert('Verification Saved Successfully');</script>";
        echo "<script>window.open('verify_aw.php?form_id=$form_id', '_self')</script>";
    }
    ?>


</body>

</html>