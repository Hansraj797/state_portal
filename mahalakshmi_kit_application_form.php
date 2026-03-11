<!doctype html>
<html lang="en">
<?php include 'head.php'; ?>
<style>
    .table-container {
        overflow-x: auto;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    table,
    th,
    td {
        border: 1px solid black;
    }

    th,
    td {
        padding: 8px;
        text-align: left;
        min-width: 120px;
    }

    * {
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background-color: #f0f0f0;
        padding: 20px;
    }

    .form-step {
        display: none;
    }

    .form-step:first-of-type {
        display: block;
    }

    h2 {
        margin-bottom: 10px;
        font-size: 1.5rem;
        color: #333;
        text-align: center;
    }

    h5 {
        margin-bottom: 10px;
        font-size: 1.1rem;
        color: #333;
        text-align: center;
    }

    label {
        display: block;
        margin-bottom: 5px;
    }

    label.bold {
        font-weight: bold;
    }

    input {
        padding: 8px;
        width: 100%;
        font-size: 13px;
        font-family: Raleway;
        border: 1px solid #aaaaaa;
    }

    input[type=text],
    input[type=email],
    input[type=date] {
        width: calc(100% - 12px);
        padding: 8px;
        margin-bottom: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    input[type=submit] {
        background-color: #4CAF50;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 1rem;
    }

    input[type=submit]:hover {
        background-color: #45a049;
    }

    #regForm {
        background-color: #ffffff;
        margin: 100px auto;
        font-family: Raleway;
        padding: 40px;
        width: 70%;
        min-width: 300px;
    }
</style>

<body>
    <form id=regForm action="" method="post" enctype="multipart/form-data">
        <div class="form-step">
            <h2>महिला सशक्तिकरण एवं बाल विकास विभाग उत्तराखंड</h2><br>
            <h5>महालक्ष्मी किट आवेदन पत्र ऑनलाइन भरने से पूर्व निम्न निर्देशों का भली-भाँति अध्ययन कर लें :-</h5><br>
            <ol>
                <li>1.
                    आवेदन फार्म में सभी जानकारी पूर्ण रूप से सही भरें, अधूरी एवं गलत जानकारी भरने पर आवेदन निरस्त कर
                    दिया जाएगा।
                </li>
                <li>
                    2. यह योजना केवल उत्तराखण्ड राज्य के मूल/स्थायी महिलाओं हेतु ही मान्य है ।
                </li>
                <li>
                    3. महालक्ष्मी किट हेतु ऑनलाइन आवेदन करने के समय आवश्यक प्रमाण पत्र अपलोड करने आवश्यक है।
                </li>
                <li>
                    4. प्रत्येक अपलोड किए जाने वाले प्रमाण पत्र का साइज 200 KB से अधिक का न हो व स्पष्ट रूप से पठनीय हो । प्रमाण पत्र अपठनीय होने पर आवेदन निरस्त कर दिया जाएगा जिसकी पूर्ण जिम्मेदारी आवेदनकर्ता की होगी।
                </li>
                <li>
                    5. यह योजना पूरी तरह ऑनलाइन कर दी गयी है । किसी भी दशा में ऑफलाइन आवेदन स्वीकार नहीं किए जाएंगे।
                </li>
                <li>
                    6. यह योजना समय-समय पर जारी शासनादेशो के अनुरूप संचालित होगी।
                </li>
            </ol>

           <center> <input type="button" style="width:10%; background-color:blanchedalmond;" onclick="nextStep(1)" value="Apply Now"></center>
        </div>
        <div class="form-step">
            <h2>महिला सशक्तिकरण एवं बाल विकास विभाग उत्तराखंड</h2>
            <h2>Step 1: Personal Information</h2><br>
            <div class="row">
                <div class="col-md-6">
                    <label class="bold">लाभार्थी महिला का नाम:</label>
                    <p><input type="text" name="woman_name" placeholder="लाभार्थी महिला का नाम" required></p>
                </div>
                <div class="col-md-6">
                    <label class="bold">लाभार्थी महिला का आधार क्रमांक:</label>
                    <p><input type="text" name="woman_aadhar" placeholder="लाभार्थी महिला का आधार क्रमांक" required></p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label class="bold">पति का नाम:</label>
                    <p><input type="text" name="husband_name" placeholder="पति का नाम" required></p>
                </div>
                <div class="col-md-6">
                    <label class="bold">पति का आधार क्रमांक:</label>
                    <p><input type="text" name="husband_aadhar" placeholder="पति का आधार क्रमांक" required></p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <label class="bold">पता:</label>
                    <p><input type="text" name="address" placeholder="पता" required></p>
                </div>
            </div>
            <input type="button" style="width:10%; background-color:#ffcdcd;" onclick="prevStep(2)" value="Previous">
            <input type="button" style="width:10%; background-color:#aacbff;" onclick="nextStep(2)" value="Next">
        </div>
        <div class="form-step">
            <h2>Step 2:- Family Members Information</h2><br>
            <label class="bold">परिवार के अन्य सदस्यों का विवरण:</label>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th style="min-width:35px;">क्र0</th>
                            <th>सदस्य का नाम</th>
                            <th>लाभार्थी महिला से संबंध</th>
                            <th>आधार संख्या</th>
                            <th>शिक्षा</th>
                            <th>व्यवसाय</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="min-width:35px;">1.</td>
                            <td><input type="text" name="member1_name"></td>
                            <td><input type="text" name="member1_relation"></td>
                            <td><input type="text" name="member1_aadhar"></td>
                            <td><input type="text" name="member1_education"></td>
                            <td><input type="text" name="member1_occupation"></td>
                        </tr>
                        <tr>
                            <td style="min-width:35px;">2.</td>
                            <td><input type="text" name="member2_name"></td>
                            <td><input type="text" name="member2_relation"></td>
                            <td><input type="text" name="member2_aadhar"></td>
                            <td><input type="text" name="member2_education"></td>
                            <td><input type="text" name="member2_occupation"></td>
                        </tr>
                        <tr>
                            <td style="min-width:35px;">3.</td>
                            <td><input type="text" name="member3_name"></td>
                            <td><input type="text" name="member3_relation"></td>
                            <td><input type="text" name="member3_aadhar"></td>
                            <td><input type="text" name="member3_education"></td>
                            <td><input type="text" name="member3_occupation"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <br>
            <input type="button" style="width:10%; background-color:#ffcdcd;" onclick="prevStep(3)" value="Previous">
            <input type="button" style="width:10%; background-color:#aacbff;" onclick="nextStep(3)" value="Next">
        </div>
        <div class="form-step">
            <h2>Step 3:- Other Information</h2><br>
            <div class="row">
                <div class="col-md-6">
                    <label class="bold">आंगनबाड़ी केंद्र में पंजीकरण की तिथि:</label>
                    <p><input type="date" name="registration_date" required></p>
                </div>
                <div class="col-md-6">
                    <label class="bold">किस कक्ष के लिए आवेदन किया जा रहा है:</label>
                    <p><input type="text" name="application_class" placeholder="किस कक्ष के लिए आवेदन किया जा रहा है"
                            required></p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label class="bold">केंद्र की जानकारी:</label>
                    <p><input type="text" name="center_info" placeholder="केंद्र की जानकारी" required></p>
                </div>
                <div class="col-md-6">
                    <label class="bold">प्रमाण का स्थान:</label>
                    <p><input type="text" name="certificate_place" placeholder="प्रमाण का स्थान" required></p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label class="bold">आवेदक का नाम:</label>
                    <p><input type="text" name="applicant_name" placeholder="आवेदक का नाम" required></p>
                </div>
                <div class="col-md-6">
                    <label class="bold">आवेदक का मोबाइल नंबर:</label>
                    <p> <input type="text" name="mobile_number" placeholder="मोबाइल नंबर" required></p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label class="bold">आवेदन करने की दिनांक:</label>
                    <p><input type="date" name="date" required></p>
                </div>
                <div class="col-md-6">
                    <label class="bold">आवेदक के हस्ताक्षर:</label>
                    <p><input type="file" name="signature" required></p>
                </div>
            </div>
            <input type="button" style="width:10%; background-color:#ffcdcd;" onclick="prevStep(4)" value="Previous">
            <input type="button" style="width:10%; background-color:#aacbff;" onclick="nextStep(4)" value="Next">
        </div>
        <div class="form-step">
            <h2>Step 4:- Upload Documents</h2><br>
            <div class="row">
                <div class="col-md-6">
                    <label class="bold">परिवार रजिस्टर की नक़ल:</label>
                    <p><input type="file" name="family_register" required></p>
                </div>
                <div class="col-md-6">
                    <label class="bold">अस्पताल की डिलीवरी रसीद / संस्थागत प्रसव प्रमाण पत्र:</label>
                    <p><input type="file" name="delivery" required></p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label class="bold">मातृ-शिशु कार्ड :</label>
                    <p><input type="file" name="card" required></p>
                </div>
                <div class="col-md-6">
                    <label class="bold">आंगनवाड़ी कार्यकर्ती द्वारा प्रदत्त प्रमाण पत्र :</label>
                    <p><input type="file" name="anganwadi_certificate" required></p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label class="bold">नियमित सरकारी / अर्धसरकारी सेवक तथा आयकरदाता न होने विषयक प्रमाण :</label>
                    <p><input type="file" name="govt_certificate" required></p>
                </div>
                <div class="col-md-6">
                    <label class="bold">आकस्मिक प्रसव प्रमाण पत्र :</label><br>
                    <p><input type="file" name="akasmik_certificate" required></p>
                </div>
            </div>
            <br>
            <input type="button" style="width:10%; background-color:#ffcdcd;" onclick="prevStep(5)" value="Previous">
            <center><input type="submit" name="submit_maha" style="width:11%; background-color:darkslateblue;" value="Submit"></center>

        </div>
    </form>

    <script>
        let currentStep = 1;

        function nextStep(step) {
            document.querySelector(`.form-step:nth-child(${step})`).style.display = 'none';
            document.querySelector(`.form-step:nth-child(${step + 1})`).style.display = 'block';
            currentStep = step + 1;
        }

        function prevStep(step) {
            document.querySelector(`.form-step:nth-child(${step})`).style.display = 'none';
            document.querySelector(`.form-step:nth-child(${step - 1})`).style.display = 'block';
            currentStep = step - 1;
        }
    </script>

    <?php
    if (isset($_POST['submit_maha'])) {
        $woman_name = $_POST['woman_name'];
        $woman_aadhar = $_POST['woman_aadhar'];
        $husband_name = $_POST['husband_name'];
        $husband_aadhar = $_POST['husband_aadhar'];
        $address = $_POST['address'];

        $member1_name = $_POST['member1_name'];
        $member1_relation = $_POST['member1_relation'];
        $member1_aadhar = $_POST['member1_aadhar'];
        $member1_education = $_POST['member1_education'];
        $member1_occupation = $_POST['member1_occupation'];

        $member2_name = $_POST['member2_name'];
        $member2_relation = $_POST['member2_relation'];
        $member2_aadhar = $_POST['member2_aadhar'];
        $member2_education = $_POST['member2_education'];
        $member2_occupation = $_POST['member2_occupation'];

        $member3_name = $_POST['member3_name'];
        $member3_relation = $_POST['member3_relation'];
        $member3_aadhar = $_POST['member3_aadhar'];
        $member3_education = $_POST['member3_education'];
        $member3_occupation = $_POST['member3_occupation'];

        $registration_date = $_POST['registration_date'];
        $application_class = $_POST['application_class'];
        $center_info = $_POST['center_info'];
        $certificate_place = $_POST['certificate_place'];
        $applicant_name = $_POST['applicant_name'];
        $mobile_number = $_POST['mobile_number'];

        $date = $_POST['date'];

        $filename1 = $_FILES["family_register"]["name"];
        $tempnamego = $_FILES["family_register"]["tmp_name"];
        $foldergo = "maha_doc/family_register/" . $filename1;
        move_uploaded_file($tempnamego, $foldergo);

        $filename2 = $_FILES["delivery"]["name"];
        $tempnamego = $_FILES["delivery"]["tmp_name"];
        $foldergo = "maha_doc/delivery/" . $filename2;
        move_uploaded_file($tempnamego, $foldergo);

        $filename3 = $_FILES["card"]["name"];
        $tempnamego = $_FILES["card"]["tmp_name"];
        $foldergo = "maha_doc/card/" . $filename3;
        move_uploaded_file($tempnamego, $foldergo);

        $filename4 = $_FILES["anganwadi_certificate"]["name"];
        $tempnamego = $_FILES["anganwadi_certificate"]["tmp_name"];
        $foldergo = "maha_doc/anganwadi_certificate/" . $filename4;
        move_uploaded_file($tempnamego, $foldergo);

        $filename5 = $_FILES["govt_certificate"]["name"];
        $tempnamego = $_FILES["govt_certificate"]["tmp_name"];
        $foldergo = "maha_doc/govt_certificate/" . $filename5;
        move_uploaded_file($tempnamego, $foldergo);

        $filename6 = $_FILES["akasmik_certificate"]["name"];
        $tempnamego = $_FILES["akasmik_certificate"]["tmp_name"];
        $foldergo = "maha_doc/akasmik_certificate/" . $filename6;
        move_uploaded_file($tempnamego, $foldergo);

        $filename7 = $_FILES["signature"]["name"];
        $tempnamego = $_FILES["signature"]["tmp_name"];
        $foldergo = "maha_doc/signature/" . $filename7;
        move_uploaded_file($tempnamego, $foldergo);

        date_default_timezone_set('Asia/Kolkata');
        $added_on = date('d M,Y H:i:s a');
        $ip = $_SERVER['REMOTE_ADDR'];

        $sqler = "INSERT INTO mahalakshmi_application_form VALUES('','$woman_name','$woman_aadhar','$husband_name','$husband_aadhar','$address','$member1_name','$member1_relation','$member1_aadhar','$member1_education','$member1_occupation','$member2_name','$member2_relation','$member2_aadhar','$member2_education','$member2_occupation','$member3_name','$member3_relation','$member3_aadhar','$member3_education','$member3_occupation','$registration_date','$application_class','$center_info','$certificate_place','$applicant_name','$mobile_number','$date','$filename7','$filename1','$filename2','$filename3','$filename4','$filename5','$filename6','$ip','$added_on')";
        $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
        if ($resulter) {
            // Success message with SweetAlert
            $_SESSION['warehouse_add_mess'] = 'New Warehouse Added.';
            echo "<script>
                Swal.fire({
                    title: 'Your Application Form Submitted Successfully',
                    icon: 'success',
                    timer: 5000
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.open('mahalakshmi_kit_application_form.php', '_self');
                    }
                });
            </script>";
        } else {
            // Error message with SweetAlert
            echo "<script>
                Swal.fire({
                    title: 'Something went wrong',
                    text: 'Error: 527',
                    icon: 'error'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.open('mahalakshmi_kit_application_form.php', '_self');
                    }
                });
            </script>";
        }
    }
    ?>
</body>

</html>