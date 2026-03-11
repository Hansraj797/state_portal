<?php require 'head.php'; ?>
<?php $fc_project = $_SESSION['project_code']; ?>
<div class="row justify-content-center mb-3">
    <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
        <div class="card mt-3 shadow-lg border">
            <form class="p-3" id="docUploadForm" method="POST" enctype="multipart/form-data">
                <label class="form-label fw-semibold">
                    Upload Document (Only after all forms are verified)<br>
                    <a href="download_cdpo_ghoshna_letter.php"
                        style="font-weight:bold;">
                        Download Letter Format <i class="fa fa-download" aria-hidden="true"></i>
                    </a>
                </label>

                <input type="file" name="cdpo_ghoshna"
                    class="form-control"
                    id="docFile"
                    required>

                <button type="submit" name="submit_cdpo_ghoshna"
                    class="btn btn-primary mt-3 w-100"
                    id="docSubmitBtn">
                    Submit
                </button>

                <div id="docWarningMsg"
                    style="display:none; color:red; font-weight:bold; margin-top:10px;">
                    ⚠ सभी आवेदन सत्यापित होने के बाद ही दस्तावेज़ अपलोड किया जा सकता
                    है।
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        // Check if any status has blink class
        if (document.querySelector('table .blink')) {

            // Disable form
            document.getElementById('docFile').disabled = true;
            document.getElementById('docSubmitBtn').disabled = true;

            // Show warning
            document.getElementById('docWarningMsg').style.display = 'block';

        } else {

            // Enable form
            document.getElementById('docFile').disabled = false;
            document.getElementById('docSubmitBtn').disabled = false;

            // Hide warning
            document.getElementById('docWarningMsg').style.display = 'none';
        }
    });
</script>

<?php
if (isset($_POST['submit_cdpo_ghoshna'])) {

    $user_ip = $_SERVER['REMOTE_ADDR'];
    date_default_timezone_set("Asia/Calcutta");
    $date = date('Y-m-d H:i:s');

    /* =========================
        IMAGE UPLOAD (OPTIONAL)
    ========================= */

    if (!empty($_FILES['cdpo_ghoshna']['name'])) {

        $originalName = $_FILES['cdpo_ghoshna']['name'];
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        $allowed = ['jpg', 'jpeg', 'png', 'pdf'];

        if (in_array($ext, $allowed)) {

            $cdpo_ghoshna = rand(1000, 999999999) . '.' . $ext;

            move_uploaded_file(
                $_FILES['cdpo_ghoshna']['tmp_name'],
                "../assets/aww_doc/" . $cdpo_ghoshna
            );
        }
    }

    /* =========================
      UPDATE QUERY
     ========================= */
    $sql1 = " UPDATE aww_doc_verify SET final_ghoshna_by_cdpo_img='$cdpo_ghoshna' WHERE project_name='$fc_project' ";

    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$fc_project', 'Final Ghoshna by CDPO', 'CDPO', '$user_ip', '$date')";
    if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {

        echo "<script>alert('Ghoshna Letter Submitted Successfully...')</script>";
        echo "<script>window.open('awc_merit_final.php','_self')</script>";
    } else {
        echo "<script>alert('Something went Wrong... please logout and try again')</script>";
        echo "<script>window.open('awc_merit_final.php','_self')</script>";
    }
}
?>