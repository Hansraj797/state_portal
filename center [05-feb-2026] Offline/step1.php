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
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="text-center text-success">आंगनवाड़ी कार्यकर्ती /सहायिका ऑनलाइन व्यक्तिगत
                                        पत्रावली <br><br></h4><br>

                                    <div class="row">
                                        <div class="col-md-2"></div>
                                        <div class="col-md-8">
                                            <?php include 'table_top.php'; ?>
                                            <h4 class="card-title text-center">Step 1 : Personal Details/व्यक्तिगत विवरण
                                            </h4><br>
                                            <form class="custom-validation" action="form_posting.php" method="POST">
                                                <?php $r = 1; ?>
                                                <div class="row mb-3">
                                                    <label for="example-text-input"
                                                        class="col-sm-4 col-form-label"><?= $r++ . ' ) ' ?>धर्म
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <select class="form-select" aria-label="Default select example">
                                                            <option selected disabled="">Choose your Religion/धर्म चुनें
                                                            </option>
                                                            <option name="Hindu">Hindu</option>
                                                            <option name="Muslim">Muslim</option>
                                                            <option name="Sikh">Sikh</option>
                                                            <option name="Christian">Christian</option>
                                                            <option name="Buddhism">Buddhism</option>
                                                            <option name="other">Other</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <label for="example-text-input"
                                                        class="col-sm-4 col-form-label"><?= $r++ . ' ) ' ?>पिता का नाम
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <input class="form-control" type="text"
                                                            placeholder="Father's Name" id="example-text-input">
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <label for="example-text-input"
                                                        class="col-sm-4 col-form-label"><?= $r++ . ' ) ' ?>माता
                                                        का नाम
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <input class="form-control" type="text"
                                                            placeholder="Mother's Name" id="example-text-input">
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <label for="example-text-input"
                                                        class="col-sm-4 col-form-label"><?= $r++ . ' ) ' ?>आरक्षित
                                                        /अनारक्षित श्रेणी
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <select class="form-select" aria-label="Default select example">
                                                            <option value="" selected="" disabled="">Choose Caste
                                                                Category/आरक्षित /अनारक्षित श्रेणी चुनें</option>
                                                            <option value="SC">Scheduled Caste/अनुसूचित जाति</option>
                                                            <option value="ST">Scheduled Tribeअनुसूचित जनजाति</option>
                                                            <option value="OBC">OBC/अन्य पिछड़ा वर्ग</option>
                                                            <!-- <option value="EWS">Economically Weaker Section/आर्थिक रूप से कमजोर वर्ग</option> -->
                                                            <option value="UN">Unreserved/अनारक्षित </option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <label for="example-text-input"
                                                        class="col-sm-4 col-form-label"><?= $r++ . ' ) ' ?> क्या आर्थिक
                                                        रूप
                                                        से कमजोर वर्ग में आते हैं ? -</label>
                                                    <div class="col-sm-8">
                                                        <span> हाँ <input type="radio" name="ews_stat"
                                                                value="yes"></span>
                                                        <span> नहीं <input type="radio" name="ews_stat" value="no"
                                                                checked=""></span>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <label for="div-stat" class="col-sm-4 col-form-label">
                                                        <?= $r++ . ' ) ' ?> क्या आप दिव्यांग श्रेणी में आते हैं ? -
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <span> हाँ <input type="radio" name="div_stat" value="yes"
                                                                onclick="toggleDivyangCategory(true)"></span>
                                                        <span> नहीं <input type="radio" name="div_stat" value="no"
                                                                checked onclick="toggleDivyangCategory(false)"></span>
                                                    </div>
                                                </div>

                                                <div class="row mb-3" id="divyang-category-field"
                                                    style="display: none;">
                                                    <label for="divyang-category"
                                                        class="col-sm-4 col-form-label"></label>
                                                    <div class="col-sm-8">
                                                        <select class="form-select" id="divyang-category"
                                                            aria-label="Default select example">
                                                            <option value="" selected="" disabled="">Choose Divyang
                                                                category/दिव्यांग श्रेणी चुनें</option>
                                                            <option value="PB">P.B./पी0बी0</option>
                                                            <option value="PD">P.D./पी0डी0</option>
                                                            <option value="OA">O.A./ओ0ए0</option>
                                                            <option value="OL">O.L./ओ0एल0</option>
                                                            <option value="BL">B.L./बी0एल0</option>
                                                            <option value="Bahu-Divyang">बहु दिव्यांगता (आंशिक बधिर,
                                                                आंशिक दृष्टिहीनता, थैलीसीमिया, हीमोफिलिया)</option>
                                                            <option value="नहीं">नहीं</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <script>
                                                    function toggleDivyangCategory(show) {
                                                        var divyangCategoryField = document.getElementById("divyang-category-field");
                                                        if (show) {
                                                            divyangCategoryField.style.display = "flex";  // Show the dropdown
                                                        } else {
                                                            divyangCategoryField.style.display = "none";  // Hide the dropdown
                                                        }
                                                    }
                                                </script>

                                                <div class="row mb-3">
                                                    <label for="example-text-input"
                                                        class="col-sm-4 col-form-label"><?= $r++ . ' ) ' ?> क्या
                                                        आप स्वतंत्रता संग्राम सैनानी के आश्रित हैं </label>
                                                    <div class="col-sm-8">
                                                        <span> हाँ <input type="radio" name="swatantra"
                                                                value="yes"></span>
                                                        <span> नहीं <input type="radio" name="swatantra" value="no"
                                                                checked=""></span>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <label for="marital-status" class="col-sm-4 col-form-label">
                                                        <?= $r . ' ) ' ?> वैवाहिक स्थिति-
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <select class="form-select" id="marital-status"
                                                            aria-label="Default select example"
                                                            onchange="toggleHusbandNameField()">
                                                            <option value="" selected="" disabled="">वैवाहिक स्थिति
                                                                चुनें</option>
                                                            <option value="विवाहित">विवाहित</option>
                                                            <option value="अविवाहित">अविवाहित</option>
                                                            <option value="विधवा">विधवा</option>
                                                            <option value="तलाकशुदा">तलाकशुदा</option>
                                                            <option value="परित्यागता">परित्यागता</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="row mb-3" id="husband-name-field" style="display: none;">

                                                    <label for="marital-status" class="col-sm-4 col-form-label">
                                                        <?= $r++ . '.i ) ' ?> पति का नाम-
                                                    </label>
                                                    <div class="col-sm-8">

                                                        <input class="form-control" type="text"
                                                            placeholder="Husband's Name" id="example-text-input">
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <label for="permanent-address" class="col-sm-4 col-form-label">
                                                        <?= $r++ . ' ) ' ?> -स्थाई पता
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <textarea class="form-control" name="permanent-address"
                                                            placeholder="Enter Complete address" id="permanent-address"
                                                            rows="3" oninput="copyAddress()"></textarea><br>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <label for="postal-address" class="col-sm-4 col-form-label">
                                                        <?= $r++ . ' ) ' ?> -पत्र व्यव्हार का पता
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <textarea class="form-control" name="postal-address"
                                                            placeholder="Enter Complete postal address"
                                                            id="postal-address" rows="3"></textarea><br>
                                                        <input type="checkbox" id="sameAsPermanent"
                                                            onclick="toggleAddress()"> Same as Permanent Address
                                                    </div>
                                                </div>

                                                <script>
                                                    function toggleAddress() {
                                                        const checkbox = document.getElementById('sameAsPermanent');
                                                        const permanentAddress = document.getElementById('permanent-address').value;
                                                        const postalAddress = document.getElementById('postal-address');

                                                        if (checkbox.checked) {
                                                            postalAddress.value = permanentAddress;
                                                            postalAddress.setAttribute('readonly', true);
                                                        } else {
                                                            postalAddress.value = '';
                                                            postalAddress.removeAttribute('readonly');
                                                        }
                                                    }

                                                    function copyAddress() {
                                                        const checkbox = document.getElementById('sameAsPermanent');
                                                        if (checkbox.checked) {
                                                            const permanentAddress = document.getElementById('permanent-address').value;
                                                            document.getElementById('postal-address').value = permanentAddress;
                                                        }
                                                    }
                                                </script>

                                                <div class="row mb-3">
                                                    <label for="example-text-input"
                                                        class="col-sm-4 col-form-label"><?= $r++ . ' ) ' ?>पिन कोड
                                                    </label>
                                                    <div class="col-sm-8">
                                                        <input class="form-control" type="text" name="line1"
                                                            placeholder="pincode" id="example-text-input">
                                                    </div>
                                                </div>
                                                <div class="mb-0">
                                                    <center>
                                                        <a href="step2.php" name="update_profile"
                                                            class="btn btn-primary waves-effect waves-light me-1">
                                                            आगे बढ़े
                                                        </a>
                                                        <button type="reset" class="btn btn-secondary waves-effect">
                                                            Cancel
                                                        </button>
                                                    </center>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="col-md-2"></div>

                                    </div>



                                </div>
                            </div>
                        </div> <!-- end col -->

                    </div>

                    <!-- profile contant section -->

                    <!-- end user profile section -->
                </div>
            </div>
        </div>
    </div>
    <script>
        function toggleHusbandNameField() {
            var maritalStatus = document.getElementById("marital-status").value;
            var husbandNameField = document.getElementById("husband-name-field");

            if (maritalStatus === "विवाहित") {
                husbandNameField.style.display = "flex";  // Show the field
            } else {
                husbandNameField.style.display = "none";  // Hide the field
            }
        }
    </script>
    <?php
    if (isset($_POST['update'])) {

        $sector_incharge = $_POST['sector_incharge'];
        $password = $_POST['password'];
        $incharge_mob = $_POST['incharge_mob'];

        $user_ip = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        $sqler = "update sector_login set sector_incharge='$sector_incharge', password='$password',incharge_mob='$incharge_mob', updated_on='$date' where id='$edi_id'";

        $result = mysqli_query($con, $sqler) or die("Error:database not connected");
        if ($result) {
            echo "<script>alert('Mahalakshmi Kit Data Updated Successfully...')</script>";
            echo "<script>window.open('mahalakshmi_stock.php','_self')</script>";
        } else {
            echo "<script>alert('Something went Wrong...')</script>";
            echo "<script>window.open('mahalakshmi_stock.php','_self')</script>";
        }
    }
    ?>

    <?php include 'bottom_links.php'; ?>
</body>

</html>