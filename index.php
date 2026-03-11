<!doctype html>
<html lang="en">
<style>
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

<?php require 'head.php'; ?>


<body>
    <div class="auth-maintenance d-flex align-items-center min-vh-100">
        <div class="bg-overlay bg-light"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <div class="auth-full-page-content d-flex min-vh-100 py-sm-5 py-4">
                        <div class="w-100">
                            <div class="d-flex flex-column h-100 py-0 py-xl-3">
                                <div class="mb-3">
                                    <h2 class="mt-2 pt-2 pb-2 text-center"
                                        style="color:black; background-color:#fff7eb; border:2px solid black; border-radius:5px;">
                                        महिला सशक्तिकरण एवं बाल विकास विभाग </h2>

                                    <div class="form-group bg-light">
                                        <div style="border: 1px solid #000; padding: 8px; font-weight: 600;">
                                            <p class="text-center">
                                                आंगनवाड़ी कार्यकर्त्रियों में से सुपरवाइजर पद पर चयन हेतु विस्तृत विज्ञप्ति एवं SOP
                                            </p>
                                            <div class="text-center">
                                                <a href="download_add.php" class="mt-4 text-start"
                                                    style="font-weight:bold;">
                                                    डाउनलोड विज्ञप्ति <i class="fa fa-download" aria-hidden="true"></i>
                                                </a>
                                                <a href="download_sop.php" class="mt-4 text-end"
                                                    style="font-weight:bold; margin-left: 50px;">
                                                    डाउनलोड SOP <i class="fa fa-download" aria-hidden="true"></i>
                                                </a>
                                            </div>

                                            <h5 class="mt-3 blink">Important Notification !!!</h5>
                                            <span class="text-start">-> आंगनवाड़ी कार्यकर्त्री से सुपरवाइजर के पद पर चयन हेतु आवेदन की अंतिम तिथि 24-01-2026 को विस्तारित कर दिनांक 31-01-2026 की सायं 05 बजे तक किया जाता है।
                                            <br>    
                                            <a href="download_add_24_01_2026.php" class="mt-4 text-start"
                                                    style="font-weight:bold;">
                                                    डाउनलोड विज्ञप्ति <i class="fa fa-download" aria-hidden="true"></i>
                                                </a>
                                            </span>
                                        </div>

                                        <!-- <a href="mahalakshmi_kit_application_form.php"
                                                            style="color:blue; font-weight:700;">
                                                            <button type="button" class="button button1"><span
                                                                    class="blink">महालक्मी किट के लिए आवेदन करने के लिए
                                                                    यहाँ क्लिक करे <i
                                                                        class="fa fa-mouse-pointer"></i></span></button>
                                                        </a> -->

                                    </div>
                                </div>

                                <div class="card my-auto overflow-hidden"
                                    style="background-color:#fff7eb; border:2px solid black;">
                                    <div class="row g-0">
                                        <div class="col-lg-6">
                                            <div class="bg-overlay bg-primary"></div>
                                            <div class="h-100 bg-auth align-items-end"><br>


                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="p-lg-5 p-4">
                                                <div>
                                                    <div class="text-center mt-1">
                                                        <a href="" class="">
                                                            <img src="assets/images/icds.jpeg" alt="" height="55"
                                                                class="auth-logo logo-dark mx-auto">
                                                            <img src="assets/images/logo-light.png" alt="" height="22"
                                                                class="auth-logo logo-light mx-auto">
                                                        </a>
                                                        <h4 class="font-size-18">Welcome Back !</h4>
                                                        <p class="text-muted">Choose Login type to login.</p>
                                                    </div>
                                                    <!-- <button type="button" class="btn btn-primary waves-effect waves-light" id="sa-success">Click me</button> -->
                                                    <form class="form-login" action="" method="POST">
                                                        <div class="login-wrap">
                                                            <div class="form-group row">
                                                                <div class="col-md-4" style="text-align: center;">
                                                                    <label>Directorate</label>
                                                                    <input type="radio" name="login_type"
                                                                        value="Directorate" checked id="Directorate">
                                                                </div>
                                                                <div class="col-md-4" style="text-align: center;">
                                                                    <label>IT Cell</label>
                                                                    <input type="radio" name="login_type" value="tech"
                                                                        id="">
                                                                </div>
                                                                <div class="col-md-4" style="text-align: center;">
                                                                    <label>District </label>
                                                                    <input type="radio" name="login_type" value="DPO"
                                                                        id="DPO">
                                                                </div>
                                                                <div class="col-md-4" style="text-align: center;">
                                                                    <label>Project</label>
                                                                    <input type="radio" name="login_type" value="CDPO"
                                                                        id="CDPO">
                                                                </div>
                                                                <div class="col-md-4" style="text-align: center;">
                                                                    <label>Sector login</label>
                                                                    <input type="radio" name="login_type" value="Sector"
                                                                        id="Sector">
                                                                </div>
                                                                <div class="col-md-4" style="text-align: center;">
                                                                    <label>Center</label>
                                                                    <input type="radio" name="login_type" value="aww"
                                                                        id="aww">
                                                                </div>
                                                                <div class="col-md-4" style="text-align: center;">
                                                                    <label>Aadhar login</label>
                                                                    <input type="radio" name="login_type" value="Aadhar"
                                                                        id="Aadhar">
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </form>
                                                    <form method="POST" action="">
                                                        <div id="Directer">
                                                            <h4 style="text-align:center;">Directorate Login</h4>
                                                            <div class="form-group">
                                                                <label for="text">Login Type:</label>
                                                                <input type="text" name="type" class="form-control"
                                                                    value="Directorate" readonly="">
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="text">Login Password:</label>
                                                                <input type="password" name="password"
                                                                    class="form-control" value="" required=""
                                                                    pattern="[^'\x22]+" title="Invalid input">
                                                            </div>

                                                            <div class="form-group">
                                                                <center><button type="submit" name="dir_login"
                                                                        class="btn btn-danger mt-2">Login</button>
                                                                </center>
                                                            </div>
                                                        </div>

                                                    </form>
                                                    <form method="POST" action="">
                                                        <div id="adhar" style="display:none;">
                                                            <h4 style="text-align:center;">Aadhar Login</h4>
                                                            <div class="form-group">
                                                                <label for="text">Login Type:</label>
                                                                <input type="text" name="type" class="form-control"
                                                                    value="Aadhar" readonly="">
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="text">Login Password:</label>
                                                                <input type="password" name="password"
                                                                    class="form-control" value="" required=""
                                                                    pattern="[^'\x22]+" title="Invalid input">
                                                            </div>

                                                            <div class="form-group">
                                                                <center><button type="submit" name="aadhar_login"
                                                                        class="btn btn-danger mt-2">Login</button>
                                                                </center>
                                                            </div>
                                                        </div>
                                                    </form>
                                                    <form method="POST" action="">
                                                        <div id="techer" style="display:none;">
                                                            <h4 style="text-align:center;">IT Cell Login</h4>

                                                            <div class="form-group">
                                                                <label for="text">Login Type:</label>
                                                                <input type="text" name="type" class="form-control"
                                                                    value="IT Cell" readonly="">
                                                            </div>


                                                            <div class="form-group">
                                                                <label for="text">Login Password:</label>
                                                                <input type="password" name="password"
                                                                    class="form-control" value="" required=""
                                                                    pattern="[^'\x22]+" title="Invalid input">
                                                            </div>

                                                            <div class="form-group">
                                                                <button type="submit" name="tech_login"
                                                                    class="btn btn-info">Login</button>
                                                            </div>


                                                        </div>
                                                    </form>
                                                    <form method="POST" action="">
                                                        <div id="dser" style="display:none;">
                                                            <h4 style="text-align:center;">District Login</h4>

                                                            <div class="form-group">
                                                                <label for="text">Login Type:</label>
                                                                <input type="text" name="type" class="form-control"
                                                                    value="District" readonly="">
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="text">Choose District for samiti
                                                                    Login:</label>
                                                                <select name="district" class="form-control">
                                                                    <option selected="" disabled="">Choose District Name
                                                                    </option>
                                                                    <?php
                                                                    $sql = mysqli_query($con, "select * from district");
                                                                    while ($row = mysqli_fetch_array($sql)) {
                                                                    ?>
                                                                        <option value="<?php echo $row['sdname']; ?>">
                                                                            <?php echo $row['district']; ?>
                                                                        </option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="text">Login Password:</label>
                                                                <input type="password" name="password"
                                                                    class="form-control" value="" required=""
                                                                    pattern="[^'\x22]+" title="Invalid input">
                                                            </div>

                                                            <div class="form-group">
                                                                <button type="submit" name="dpo_login"
                                                                    class="btn btn-info">Login</button>
                                                            </div>


                                                        </div>
                                                    </form>
                                                    <form method="POST" action="">
                                                        <div id="cdper" style="display:none;">
                                                            <h4 style="text-align:center;">Project Login</h4>

                                                            <div class="form-group">
                                                                <label for="text">Login Type:</label>
                                                                <input type="text" name="type" class="form-control"
                                                                    value="Project" readonly="">
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="text">Project Name:</label>
                                                                <select name="project_name" class="form-control">
                                                                    <option selected="" disabled="">Choose project Name
                                                                    </option>
                                                                    <?php
                                                                    $sql = mysqli_query($con, "select * from district");
                                                                    while ($row = mysqli_fetch_array($sql)) {
                                                                        $distc = $row['district'];
                                                                        $dists = $row['bill_use'];
                                                                    ?>
                                                                        <optgroup label="<?php echo $distc; ?>">
                                                                            <?php
                                                                            $sqla = mysqli_query($con, "select * from cdpo_login where bill_use='$dists'");
                                                                            while ($rowa = mysqli_fetch_array($sqla)) {
                                                                            ?>
                                                                                <option
                                                                                    value="<?php echo $rowa['project_name']; ?>">
                                                                                    <?php echo $rowa['project_name']; ?>
                                                                                </option>
                                                                            <?php } ?>
                                                                        </optgroup>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="text">Login Password:</label>
                                                                <input type="password" name="password"
                                                                    class="form-control" value="" required=""
                                                                    pattern="[^'\x22]+" title="Invalid input">
                                                            </div>

                                                            <div class="form-group">
                                                                <button type="submit" name="cdpo_login"
                                                                    class="btn btn-info">Login</button>
                                                            </div>


                                                        </div>
                                                    </form>

                                                    <form method="POST" action="">
                                                        <div id="secer" style="display:none;">
                                                            <h4 style="text-align:center;">Sector Login</h4>

                                                            <div class="form-group">
                                                                <label for="text">Login Type:</label>
                                                                <input type="text" name="type" class="form-control"
                                                                    value="Sector" readonly="">
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="text">District Name:</label>
                                                                <select name="district" class="form-control"
                                                                    onChange="getSector(this.value);">
                                                                    <option selected="" disabled="">Choose District Name
                                                                    </option>
                                                                    <?php
                                                                    $sql = mysqli_query($con, "select * from district");
                                                                    while ($row = mysqli_fetch_array($sql)) {
                                                                    ?>
                                                                        <option value="<?php echo $row['sdname']; ?>">
                                                                            <?php echo $row['district']; ?>
                                                                        </option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                            <script>
                                                                function getSector(val) {
                                                                    $.ajax({
                                                                        type: 'post',
                                                                        url: 'sect_choose.php',
                                                                        data: 'district=' + val,
                                                                        success: function(data) {
                                                                            console.log(data);
                                                                            $("#sect-list").html(data);
                                                                        }
                                                                    });
                                                                }
                                                            </script>

                                                            <div class="form-group">
                                                                <label style="color:#000000;"><b>Choose
                                                                        Sector</b></label>
                                                                <select name="sector" required="" id="sect-list"
                                                                    class="form-control">
                                                                    <option>Choose district to show Sector List</option>

                                                                </select>
                                                            </div>


                                                            <div class="form-group">
                                                                <label for="text">Login Password:</label>
                                                                <input type="password" name="password"
                                                                    class="form-control" value="" required=""
                                                                    pattern="[^'\x22]+" title="Invalid input">
                                                            </div>

                                                            <div class="form-group">
                                                                <button type="submit" name="sect_login"
                                                                    class="btn btn-info">Login</button>
                                                            </div>

                                                        </div>
                                                    </form>
                                                    <div id="awwer" style="display:none;">
                                                        <h4 style="text-align:center;">Anganwadi Worker/Helper Login
                                                        </h4>

                                                        <div class="row">
                                                            <form id="otpForm" method="POST" action="">

                                                                <!-- District -->
                                                                <div class="form-group">
                                                                    <label style="color:#000000;">District Name:</label>
                                                                    <select name="district2" class="form-control"
                                                                        id="district-list" required>
                                                                        <option selected disabled>Choose District Name
                                                                        </option>
                                                                        <?php
                                                                        $sql = mysqli_query($con, "SELECT * FROM district ORDER BY district ASC");
                                                                        while ($row = mysqli_fetch_array($sql)) {
                                                                            echo '<option value="' . $row['sdname'] . '">' . $row['district'] . '</option>';
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </div>

                                                                <!-- Project -->
                                                                <div class="form-group">
                                                                    <label style="color:#000000;">Choose Project</label>
                                                                    <select name="project" id="project-list"
                                                                        class="form-control" required>
                                                                        <option>Select District to load Projects
                                                                        </option>
                                                                    </select>
                                                                </div>

                                                                <!-- Sector -->
                                                                <div class="form-group">
                                                                    <label style="color:#000000;">Choose Sector</label>
                                                                    <select name="sector" id="sector-list"
                                                                        class="form-control" required>
                                                                        <option>Select Project to load Sectors</option>
                                                                    </select>
                                                                </div>

                                                                <!-- Center -->
                                                                <div class="form-group">
                                                                    <label style="color:#000000;">Choose Anganwadi
                                                                        Center</label>
                                                                    <select name="awc_code" id="awc-list"
                                                                        class="form-control" required>
                                                                        <option>Select Sector to load Centers</option>
                                                                    </select>
                                                                </div>

                                                                <!-- Password -->
                                                                <div class="form-group">
                                                                    <label for="text">Login Password:</label>
                                                                    <input type="password" name="password"
                                                                        class="form-control" required
                                                                        pattern="[^'\x22]+" title="Invalid input">
                                                                </div>

                                                                <!-- Submit -->
                                                                <div class="form-group">
                                                                    <center>
                                                                        <button type="submit" name="cent_login"
                                                                            class="btn btn-info">Login</button>
                                                                    </center>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>

                                                    <!-- jQuery -->
                                                    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

                                                    <script>
                                                        $(document).ready(function() {

                                                            // Load Projects when District selected
                                                            $("#district-list").change(function() {
                                                                let district = $(this).val();
                                                                $.post("getProjects.php", {
                                                                    district2: district
                                                                }, function(data) {
                                                                    $("#project-list").html(data);
                                                                    $("#sector-list").html('<option>Select Project to load Sectors</option>');
                                                                    $("#awc-list").html('<option>Select Sector to load Centers</option>');
                                                                });
                                                            });

                                                            // Load Sectors when Project selected
                                                            $("#project-list").change(function() {
                                                                let district = $("#district-list").val();
                                                                let project = $(this).val();
                                                                $.post("getSectors.php", {
                                                                    district2: district,
                                                                    project: project
                                                                }, function(data) {
                                                                    $("#sector-list").html(data);
                                                                    $("#awc-list").html('<option>Select Sector to load Centers</option>');
                                                                });
                                                            });

                                                            // Load Centers when Sector selected
                                                            $("#sector-list").change(function() {
                                                                let district = $("#district-list").val();
                                                                let project = $("#project-list").val();
                                                                let sector = $(this).val();
                                                                $.post("getCenters.php", {
                                                                    district2: district,
                                                                    project: project,
                                                                    sector: sector
                                                                }, function(data) {
                                                                    $("#awc-list").html(data);
                                                                });
                                                            });

                                                        });
                                                    </script>

                                                </div>

                                                <!-- <div class="mt-4 text-center">
                                                    <p class="mb-0">Don't have an account ? <a href="auth-register.html" class="fw-medium text-primary"> Register </a> </p>
                                                </div> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end card -->

                                <div class="mt-5 text-center">
                                    <p class="mb-0">©
                                        <script>
                                            document.write(new Date().getFullYear())
                                        </script> State Portal WECD Uttarakhand. Developed by <a
                                            href="https://www.brainrock.in">BRAINROCK</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
        </div>
    </div>
    <?php

    if (isset($_POST['dir_login'])) {
        $type = $_POST['type'];
        $password = $_POST['password'];
        $password = preg_replace("/['\"]+/", "", $password);

        $sql = "select * from login_type where login_type='$type' AND password='$password'";
        $result = mysqli_query($con, $sql) or die("Error:query not execute proper");
        $row = mysqli_fetch_array($result);
        if (mysqli_num_rows($result) > 0) {
            $_SESSION['type'] = $type;
            echo "<script>
            Swal.fire({
                title: '$type Login Successful...',
                icon: 'success',
                showConfirmButton: true, // hide the OK button
                timer: 5000, // auto close after 5 seconds
                timerProgressBar: true // display timer progress bar
            }).then(() => {
                window.open('directorate/', '_self'); // redirect after the dialog is closed
            });
        </script>";
        } else {
            echo "<script>Swal.fire({
                title: '$type ! Incorrect Password',
                icon: 'error'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('index.php','_self');
                }
            });
        </script>";
        }
    }

    if (isset($_POST['tech_login'])) {
        $type = $_POST['type'];
        $password = $_POST['password'];
        $password = preg_replace("/['\"]+/", "", $password);

        $sql = "select * from login_type where login_type='$type' AND password='$password'";
        $result = mysqli_query($con, $sql) or die("Error:query not execute proper");
        $row = mysqli_fetch_array($result);
        if (mysqli_num_rows($result) > 0) {
            $_SESSION['type'] = $type;
            echo "<script>
            Swal.fire({
                title: '$type Login Successful...',
                icon: 'success',
                showConfirmButton: true, // hide the OK button
                timer: 5000, // auto close after 5 seconds
                timerProgressBar: true // display timer progress bar
            }).then(() => {
                window.open('tech/', '_self'); // redirect after the dialog is closed
            });
        </script>";
        } else {
            echo "<script>Swal.fire({
                title: '$type ! Incorrect Password',
                icon: 'error'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('index.php','_self');
                }
            });
        </script>";
        }
    }

    if (isset($_POST['dpo_login'])) {
        $type = $_POST['type'];
        $district = $_POST['district'];
        $password = $_POST['password'];
        $password = preg_replace("/['\"]+/", "", $password);

        $sql = "select * from district where sdname='$district' AND password='$password'";
        $result = mysqli_query($con, $sql) or die("Error:query not execute proper");
        $row = mysqli_fetch_array($result);
        if (mysqli_num_rows($result) > 0) {
            $_SESSION['type'] = 'District';
            $_SESSION['district'] = $district = $row['district'];
            $_SESSION['sdname'] = $sdname = $row['sdname'];
            $_SESSION['db_use'] = $db_use = $row['db_use'];
            echo "<script>
            Swal.fire({
                title: '$district Login Successful...',
                icon: 'success',
                showConfirmButton: true, // hide the OK button
                timer: 5000, // auto close after 5 seconds
                timerProgressBar: true // display timer progress bar
            }).then(() => {
                window.open('district/', '_self'); // redirect after the dialog is closed
            });
        </script>";
        } else {
            echo "<script>Swal.fire({
                title: '$type ! Incorrect Password',
                icon: 'error'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('index.php','_self');
                }
            });
        </script>";
        }
    }

    if (isset($_POST['cdpo_login'])) {
        $type = $_POST['type'];
        $project_name = $_POST['project_name'];
        $password = $_POST['password'];
        $password = preg_replace("/['\"]+/", "", $password);

        $sql = "select * from cdpo_login where project_name='$project_name' AND (password='$password' or def_pass='$password')";
        $result = mysqli_query($con, $sql) or die("Error:query not execute proper");
        $row = mysqli_fetch_array($result);
        if (mysqli_num_rows($result) > 0) {
            $_SESSION['type'] = 'Project';
            $_SESSION['district'] = $district = $row['district'];
            $_SESSION['cdpo_incharge'] = $cdpo_incharge = $row['cdpo_incharge'];
            $_SESSION['project_code'] = $project_code = $row['project_code'];
            $_SESSION['project_name'] = $project_name = $row['project_name'];
            echo "<script>
            Swal.fire({
                title: '$project_name Login Successful...',
                icon: 'success',
                showConfirmButton: true, // hide the OK button
                timer: 5000, // auto close after 5 seconds
                timerProgressBar: true // display timer progress bar
            }).then(() => {
                window.open('project/', '_self'); // redirect after the dialog is closed
            });
        </script>";
        } else {
            echo "<script>Swal.fire({
                title: '$type ! Incorrect Password',
                icon: 'error'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('index.php','_self');
                }
            });
        </script>";
        }
    }

    if (isset($_POST['sect_login'])) {
        $type = $_POST['type'];
        $_SESSION['sdname'] = $district = $_POST['district'];
        $sector = $_POST['sector'];
        $password = $_POST['password'];
        $password = preg_replace("/['\"]+/", "", $password);

        $sql = "select * from sector_login where sector='$sector' AND (password='$password' or def_pass='$password')";
        $result = mysqli_query($con, $sql) or die("Error:query not execute proper");
        $row = mysqli_fetch_array($result);
        if (mysqli_num_rows($result) > 0) {
            $_SESSION['type'] = 'Sector';
            $_SESSION['district'] = $district = $row['district'];
            $_SESSION['sector'] = $sector = $row['sector'];
            $_SESSION['sector_incharge'] = $sector_incharge = $row['sector_incharge'];
            $_SESSION['project_code'] = $project_code = $row['project_code'];
            $_SESSION['project_name'] = $project_name = $row['project_name'];

            $sql = "select * from district where sdname='$district'";
            $result = mysqli_query($con, $sql) or die("Error:query not execute proper");
            $row = mysqli_fetch_array($result);
            if (mysqli_num_rows($result) > 0) {
                $_SESSION['sdname'] = $sdname = $row['sdname'];
                $_SESSION['db_use'] = $db_use = $row['db_use'];
            }

            echo "<script>
            Swal.fire({
                title: '$sector Login Successful...',
                icon: 'success',
                showConfirmButton: true, // hide the OK button
                timer: 5000, // auto close after 5 seconds
                timerProgressBar: true // display timer progress bar
            }).then(() => {
                window.open('sector/', '_self'); // redirect after the dialog is closed
            });
        </script>";
        } else {
            echo "<script>Swal.fire({
                title: '$type ! Incorrect Password',
                icon: 'error'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('index.php','_self');
                }
            });
        </script>";
        }
    }
    if (isset($_POST['cent_login'])) {
        $type = 'center';
        $_SESSION['district'] = $district = $_POST['district2'];
        $_SESSION['awc_code'] = $awc_code = $_POST['awc_code'];
        $password = preg_replace("/['\"]+/", "", $_POST['password']);

        // First query: check center login
        $sql1 = "SELECT * FROM `$district` WHERE awc_code='$awc_code' 
             AND (code2='$password' OR def_pass='$password')";
        $result1 = mysqli_query($con, $sql1) or die("Error: query not executed properly1");

        if (mysqli_num_rows($result1) > 0) {
            $row1 = mysqli_fetch_assoc($result1);

            $_SESSION['type'] = 'center';
            $_SESSION['sector'] = $sector = $row1['sector'];
            $_SESSION['project_code'] = $project_code = $row1['project'];
            $_SESSION['awc'] = $awc = $row1['awc'];
            $_SESSION['awc_type'] = $awc_type = $row1['awc_type'];
            $code2 = $row1['code2'];

            // Second query: district info
            $sql2 = "SELECT * FROM district WHERE sdname='$district'";
            $result2 = mysqli_query($con, $sql2) or die("Error: query not executed properly");

            if (mysqli_num_rows($result2) > 0) {
                $row2 = mysqli_fetch_assoc($result2);
                $_SESSION['sdname'] = $sdname = $row2['sdname'];
                $_SESSION['db_use'] = $db_use = $row2['db_use'];
                $_SESSION['district_new'] = $district_new = $row2['district'];
            }

            // SweetAlert success
            echo "<script>
            Swal.fire({
                title: '$sector Login Successful...',
                icon: 'success',
                showConfirmButton: true, // keep OK button
                timer: 5000,
                timerProgressBar: true
            }).then(() => {";

            if ($code2 == 'center123') {
                echo "window.open('center/profile.php', '_self');";
            } else {
                echo "window.open('center/index.php', '_self');";
            }

            echo "});
        </script>";
        } else {
            // Invalid login
            echo "<script>
            Swal.fire({
                title: '$type ! Incorrect Password',
                icon: 'error'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('index.php','_self');
                }
            });
        </script>";
        }
    }
    if (isset($_POST['aadhar_login'])) {
        $type = $_POST['type'];
        $password = $_POST['password'];
        $password = preg_replace("/['\"]+/", "", $password);

        $sql = "select * from login_type where login_type='$type' AND password='$password'";
        $result = mysqli_query($con, $sql) or die("Error:query not execute proper");
        $row = mysqli_fetch_array($result);
        if (mysqli_num_rows($result) > 0) {
            $_SESSION['type'] = $type;
            echo "<script>
            Swal.fire({
                title: '$type Login Successful...',
                icon: 'success',
                showConfirmButton: true, // hide the OK button
                timer: 5000, // auto close after 5 seconds
                timerProgressBar: true // display timer progress bar
            }).then(() => {
                window.open('aadhar/', '_self'); // redirect after the dialog is closed
            });
        </script>";
        } else {
            echo "<script>Swal.fire({
                title: '$type ! Incorrect Password',
                icon: 'error'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('index.php','_self');
                }
            });
        </script>";
        }
    }
    ?>
    <script>
        document.querySelectorAll('input[type="radio"][name="login_type"]').forEach(e => {
            e.addEventListener('change', function() {
                if (this.value == "Directorate") {
                    Directer.style.display = "block";
                } else {
                    Directer.style.display = "none";
                }
            })
        })
    </script>

    <script>
        document.querySelectorAll('input[type="radio"][name="login_type"]').forEach(e => {
            e.addEventListener('change', function() {
                if (this.value == "tech") {
                    techer.style.display = "block";
                } else {
                    techer.style.display = "none";
                }
            })
        })
    </script>
    <script>
        document.querySelectorAll('input[type="radio"][name="login_type"]').forEach(e => {
            e.addEventListener('change', function() {
                if (this.value == "DPO") {
                    dper.style.display = "block";
                } else {
                    dper.style.display = "none";
                }
            })
        })
    </script>
    <script>
        document.querySelectorAll('input[type="radio"][name="login_type"]').forEach(e => {
            e.addEventListener('change', function() {
                if (this.value == "DPO") {
                    dser.style.display = "block";
                } else {
                    dser.style.display = "none";
                }
            })
        })
    </script>
    <script>
        document.querySelectorAll('input[type="radio"][name="login_type"]').forEach(e => {
            e.addEventListener('change', function() {
                if (this.value == "aww") {
                    awwer.style.display = "block";
                } else {
                    awwer.style.display = "none";
                }
            })
        })
    </script>

    <script>
        document.querySelectorAll('input[type="radio"][name="login_type"]').forEach(e => {
            e.addEventListener('change', function() {
                if (this.value == "CDPO") {
                    cdper.style.display = "block";
                } else {
                    cdper.style.display = "none";
                }
            })
        })
    </script>

    <script>
        document.querySelectorAll('input[type="radio"][name="login_type"]').forEach(e => {
            e.addEventListener('change', function() {
                if (this.value == "Sector") {
                    secer.style.display = "block";
                } else {
                    secer.style.display = "none";
                }
            })
        })
    </script>
    <script>
        document.querySelectorAll('input[type="radio"][name="login_type"]').forEach(e => {
            e.addEventListener('change', function() {
                if (this.value == "Aadhar") {
                    adhar.style.display = "block";
                } else {
                    adhar.style.display = "none";
                }
            })
        })
    </script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <!-- Include Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function() {
            // Handle click event for the proceed button
            $('#proceedButton').click(function() {
                // Show SweetAlert2 input modal
                Swal.fire({
                    title: 'Enter OTP',
                    input: 'text',
                    inputPlaceholder: 'Enter OTP',
                    showCancelButton: true,
                    confirmButtonText: 'Submit',
                    showLoaderOnConfirm: true,
                    preConfirm: (otp) => {
                        // Here you can perform validation or submit the OTP to the server
                        // For now, we just display an alert with the entered OTP
                        Swal.fire('Entered OTP: ' + otp);
                    },
                    allowOutsideClick: () => !Swal.isLoading()
                });
            });
        });
    </script>
    <div class="rightbar-overlay"></div>

    <!-- JAVASCRIPT -->
    <script src="assets/libs/jquery/jquery.min.js"></script>
    <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/libs/metismenu/metisMenu.min.js"></script>
    <script src="assets/libs/simplebar/simplebar.min.js"></script>
    <script src="assets/libs/node-waves/waves.min.js"></script>

    <!-- Icon -->
    <script src="../../../../unicons.iconscout.com/release/v2.0.1/script/monochrome/bundle.js"></script>

    <!-- Sweet Alerts js -->
    <script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>

    <!-- Sweet alert init js-->
    <script src="assets/js/pages/sweet-alerts.init.js"></script>

    <script src="assets/js/app.js"></script>

</body>

</html>