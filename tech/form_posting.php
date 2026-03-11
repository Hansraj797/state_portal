<!doctype html>
<html lang="en">


<?php require 'head.php';

// echo "<pre>";
// print_r($_POST);
// echo "</pre>";
// exit;
?>

<body data-sidebar="colored">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>




        <!-- ========== Left Sidebar Start ========== -->
        <?php //require 'sidebar.php'; 

        if (isset($_POST['submit_final_decision'])) {

            $fc_caste = mysqli_real_escape_string($con, $_POST['fc_caste']);
            $fc_cat = mysqli_real_escape_string($con, $_POST['fc_cat']);
            $form_id = mysqli_real_escape_string($con, $_POST['form_id']);
            $check_sql = "SELECT id FROM aww_final_merit WHERE form_id = '$form_id' LIMIT 1";
            $check_result = mysqli_query($con, $check_sql);

            if (mysqli_num_rows($check_result) > 0) {

                // Already exists → stop
                echo "<script>
        Swal.fire({
            title: 'Already Submitted',
            text: 'This form is already in Final Merit List.',
            icon: 'warning'
        }).then(() => {
            window.location.href = 'aww_cdpo_verify_merit.php';
        });
    </script>";
                exit;
            }

            if ($fc_caste != 'All') {
                $caste_text = "$fc_caste श्रेणी";
            } elseif ($fc_caste == 'All') {
                $caste_text = "UR श्रेणी";
            }

            if ($fc_cat != 'All') {
                $cat_text = " व $fc_cat श्रेणी";
            } elseif ($fc_cat == 'All') {
                $cat_text = "";
            }

            date_default_timezone_set("Asia/Calcutta");
            $date = date('Y-m-d H:i:s');
            $user_ip = $_SERVER['REMOTE_ADDR'];

            $option1 = mysqli_real_escape_string($con, $_POST['option1']);
            $option2 = mysqli_real_escape_string($con, $_POST['option2']);
            $option3 = mysqli_real_escape_string($con, $_POST['option3']);
            $option4_remark = mysqli_real_escape_string($con, $_POST['option4_remark']);
            $option5 = mysqli_real_escape_string($con, $_POST['option5']);
            $option6 = mysqli_real_escape_string($con, $_POST['option6']);
            $option7_remark = mysqli_real_escape_string($con, $_POST['option7_remark']);

            $decision_code = mysqli_real_escape_string($con, $_POST['decision_type']);

            $awc_code = mysqli_real_escape_string($con, $_POST['awc_code']);
            $filer_name = mysqli_real_escape_string($con, $_POST['filer_name']);
            $awc_name = mysqli_real_escape_string($con, $_POST['awc_name']);
            $sector = mysqli_real_escape_string($con, $_POST['sector']);
            $project_name = mysqli_real_escape_string($con, $_POST['project_name']);
            $district = mysqli_real_escape_string($con, $_POST['district']);



            // Determine decision_type
            if (in_array($decision_code, ["1", "2", "3", "4"])) {
                $decision_type = "final_list";
            } elseif (in_array($decision_code, ["5", "6", "7"])) {
                $decision_type = "reject_list";
            } else {
                die("Invalid decision");
            }

            // Generate decision_text safely in backend
            switch ($decision_code) {

                case "1":
                    $decision_text = $option1;
                    $decision_number = 1;
                    break;

                case "2":
                    $decision_text = $option2;
                    $decision_number = 2;
                    break;

                case "3":
                    $decision_text = $option3;
                    $decision_number = 3;
                    break;

                case "4":
                    $decision_text = $option4_remark;
                    $decision_number = 'other';
                    break;

                case "5":
                    $decision_text = $option5;
                    $decision_number = 5;
                    break;

                case "6":
                    $decision_text = $option6;
                    $decision_number = 6;
                    break;

                case "7":
                    $decision_text = $option7_remark;
                    $decision_number = 'other';
                    break;

                default:
                    die("Invalid decision Text");
            }

            //$sql = "UPDATE aww_doc_verify SET decision_type='$decision_type', decision_text='$decision_text', final_forward_on='$date' WHERE form_id='$form_id'";
            $sql1 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES ( NULL, '$form_id', 'Forwarded to Final Merit List', 'IT Cell', '$user_ip', '$date' )";

            $sql2 = "INSERT INTO aww_final_merit ( id, form_id, awc_code, awc_name, sector, project_name, district, fc_caste, fc_cat , status, decision_type, decision_number, decision_text, user_ip, date ) VALUES ( NULL, '$form_id', '$awc_code', '$awc_name', '$sector', '$project_name', '$district', '$fc_caste', '$fc_cat', 'Final', '$decision_type', '$decision_number', '$decision_text', '$user_ip', '$date' )";

            $result = (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) or die("Error: " . mysqli_error($con));

            if ($result) {
                echo "<script>
                Swal.fire({
                    title: 'Final Decision Submitted Successfully',
                    icon: 'success',
                    timer: 5000
                }).then(() => {
                    window.location.href = 'aww_cdpo_verify_merit.php';
                });
            </script>";
            } else {
                echo "<script>
                Swal.fire({
                    title: 'Something went wrong',
                    text: 'Error: 527',
                    icon: 'error'
                }).then(() => {
                    window.location.href = 'aww_cdpo_verify_merit.php';
                });
            </script>";
            }
        }
        ?>

    </div>

    <?php
    include 'footer.php';


    ?>
    <?php include 'bottom_links.php'; ?>
</body>

</html>