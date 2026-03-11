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

<body data-sidebar="colored">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>
        <?php require 'sidebar.php'; ?>

        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <?php
                    $form_id1 = ''; // Initialize to avoid undefined variable notice

                    if (isset($_GET['form_id'])) {
                        $form_id1 = $_GET['form_id'];
                    }

                    if ($form_id1 != '') {
                        $form_id = $_SESSION['form_id'] = $form_id1;
                    } else {
                        $form_id = isset($_SESSION['form_id']) ? $_SESSION['form_id'] : '';
                    }

                    $sqler = "select * from aww_step1 where form_id='$form_id'";
                    $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 101");
                    while ($row = mysqli_fetch_array($resulter)) {

                        $sql = "select * from aww_step2 where form_id='$form_id'";
                        $result = mysqli_query($con, $sql) or die("Error:databaase not conected 102");
                        while ($row2 = mysqli_fetch_array($result)) {

                            $sqli = "select * from aww_step3 where form_id='$form_id'";
                            $resulti = mysqli_query($con, $sqli) or die("Error:databaase not conected 103");
                            while ($row3 = mysqli_fetch_array($resulti)) {

                                $sql4 = "select * from aww_step1_other where form_id='$form_id'";
                                $result4 = mysqli_query($con, $sql4) or die("Error:databaase not conected 104");
                                while ($row4 = mysqli_fetch_array($result4)) {

                                    $new_form_id = '';
                                    $status_new = '';
                                    $awc_code_new = '';
                                    $sql_new = "select * from aww_final_step where form_id='$form_id'";
                                    $result_new = mysqli_query($con, $sql_new) or die("Error:databaase not conected 105");
                                    while ($row_new = mysqli_fetch_array($result_new)) {
                                        $new_form_id = $row_new['new_form_id'];
                                        $status_new = $row_new['status'];
                                        $awc_code_new = $row_new['awc_code'];
                                        $added_on = $row_new['added_on'];
                                        $updated_on = $row_new['updated_on'];
                                    } ?>
                                    <div class="row">
                                        <div class="col-md-1"></div>
                                        <div class="col-md-10">
                                            <div class="card">
                                                <div class="card-body">
                                                    <!-- <h2 class="text-center text-warning">Worker / Helper Profile Page</h2><br> -->
                                                    <table class="table">
                                                        <tr>
                                                            <td> <img src="assets/images/icds.jpg" class="img-responsive"
                                                                    style="border: 1px solid #ddd; border-radius: 4px; padding: 5px; width: 100px; height: 105px;">
                                                            </td>
                                                            <td class="text-center">
                                                                <h2>महिला सशक्तिकरण एवं बाल विकास विभाग </h2>
                                                            </td>
                                                            <td> <img src="assets/images/icds.jpg" class="img-responsive"
                                                                    style="border: 1px solid #ddd; border-radius: 4px; padding: 5px; width: 100px; height: 105px;">
                                                            </td>
                                                        </tr>
                                                    </table>
                                                    <table class="table">
                                                        <th colspan="3">आवेदक का विवरण:</th>

                                                        <tr>
                                                            <?php if (isset($status_new) && $status_new === 'Final') { ?>
                                                                <td><b>Form ID:</b></td>
                                                                <td>
                                                                    <?php echo $new_form_id; ?> <br>
                                                                    <span class="text-success">
                                                                        <?php if ($updated_on == '' || $updated_on == '0000-00-00 00:00:00') { ?>
                                                                            (Final Submitted on <?php echo date('d- M-Y, h:i A', strtotime($added_on)); ?>)
                                                                        <?php } else { ?>
                                                                            (Final Submitted on <?php echo date('d- M-Y, h:i A', strtotime($updated_on)); ?>)
                                                                        <?php } ?>
                                                                    </span>
                                                                </td>

                                                            <?php } else { ?>

                                                                <td><b>Form Status:</b></td>
                                                                <td>
                                                                    <span class="text-danger"> Pending!</span>
                                                                </td>

                                                            <?php } ?>

                                                            <td></td>
                                                            <td rowspan="3">
                                                                <?php
                                                                $pp_img = $row3['pp_img'];
                                                                $uploadPath = "../assets/aww_doc/";

                                                                if (!empty($pp_img) && file_exists($uploadPath . $pp_img)) {

                                                                    $ext = strtolower(pathinfo($pp_img, PATHINFO_EXTENSION));

                                                                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                                                ?>
                                                                        <img src="<?= $uploadPath . $pp_img ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:100px; height:120px;">
                                                                    <?php
                                                                    } elseif ($ext === 'pdf') {
                                                                    ?>
                                                                        <iframe src="<?= $uploadPath . $pp_img ?>"
                                                                            style="width:100px; height:120px;"></iframe>
                                                                        <a href="<?= $uploadPath . $pp_img ?>" target="_blank">
                                                                            view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                <?php
                                                                    }
                                                                } else {
                                                                    echo '<span class="blink">! Not Filled</span>';
                                                                }
                                                                ?>
                                                            </td>

                                                        </tr>
                                                        <tr>
                                                            <td><b>आवेदक का नाम:</b></td>
                                                            <td>
                                                                <?php
                                                                echo !empty($row['filer_name'])
                                                                    ? strtoupper(htmlspecialchars($row['filer_name']))
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                            <td></td>
                                                            <td></td>

                                                        </tr>
                                                        <tr>
                                                            <td> <b>आरक्षण श्रेणी:</b></td>
                                                            <td>
                                                                <?php
                                                                echo !empty($row['caste_cat'])
                                                                    ? $row['caste_cat']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>

                                                            <td><b></b></td>
                                                            <td></td>
                                                        </tr>

                                                        <?php
                                                        if ($row['husb_name'] != '') {
                                                        ?>
                                                            <tr>
                                                                <td> <b>पति का नाम:</b></td>
                                                                <td>
                                                                    <?php
                                                                    echo !empty($row['husb_name'])
                                                                        ? $row['husb_name']
                                                                        : '<span class="blink">! Not Filled</span>';
                                                                    ?>
                                                                </td>

                                                                <td><b></b></td>
                                                                <td></td>
                                                            </tr>
                                                        <?php } ?>
                                                        <tr>
                                                            <td><b>पिता का नाम:</b></td>
                                                            <td>
                                                                <?php
                                                                echo !empty($row['fath_name'])
                                                                    ? $row['fath_name']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                            <td><b>माता का नाम:</b></td>
                                                            <td>
                                                                <?php
                                                                echo !empty($row['moth_name'])
                                                                    ? $row['moth_name']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td> <b>मोबाइल नंबर :</b></td>
                                                            <td>
                                                                <?php
                                                                echo !empty($row['filer_mob'])
                                                                    ? $row['filer_mob']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                            <td><b>आधार नंबर :</b></td>
                                                            <td>
                                                                <?php
                                                                echo !empty($row['adhar_no'])
                                                                    ? $row['adhar_no']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td> <b>जन्म तिथि:</b></td>
                                                            <td>
                                                                <?php
                                                                echo !empty($row['dob'])
                                                                    ? $row['dob']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>

                                                            <td><b>आयु:</b></td>
                                                            <?php
                                                            $dob = $row['dob'];           // format: YYYY-MM-DD
                                                            $refDate = '2025-07-01';      // reference date

                                                            $birthDate = new DateTime($dob);
                                                            $reference = new DateTime($refDate);

                                                            $age = $birthDate->diff($reference);
                                                            ?>

                                                            <td>
                                                                <?php
                                                                echo $age->y . ' वर्ष ' . $age->m . ' माह ' . $age->d . ' दिन';
                                                                ?>
                                                                <span class="text-primary">(as on 1-July-2025)</span>
                                                            </td>

                                                        </tr>

                                                        <tr>
                                                            <td><b>योगदान तिथि:</b></td>
                                                            <td>
                                                                <?php
                                                                echo !empty($row['doj'])
                                                                    ? $row['doj']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                            <td><b>योगदान अवधि:</b></td>
                                                            <?php
                                                            $doj = $row['doj'];           // format: YYYY-MM-DD
                                                            $refDate = '2025-07-01';      // reference date

                                                            $dojDate = new DateTime($doj);
                                                            $reference = new DateTime($refDate);

                                                            $age = $dojDate->diff($reference);
                                                            ?>

                                                            <td>
                                                                <?php
                                                                echo $age->y . ' वर्ष ' . $age->m . ' माह ' . $age->d . ' दिन';
                                                                ?>
                                                                <span class="text-primary">(as on 1-July-2025)</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>आंगनबाडी केंद्र का नाम:</b></td>
                                                            <td>
                                                                <?php
                                                                echo !empty($row['awc_name'])
                                                                    ? $row['awc_name']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                            <td><b>आंगनबाडी केंद्र का कोड:</b></td>
                                                            <td>
                                                                <?php
                                                                echo !empty($row['awc_code'])
                                                                    ? $row['awc_code']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td> <b>वर्तमान पता:</b></td>
                                                            <td>
                                                                <?php
                                                                echo !empty($row['address'])
                                                                    ? $row['address']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                            <td><b>स्थायी पता:</b></td>
                                                            <td>
                                                                <?php
                                                                echo !empty($row['perm_address'])
                                                                    ? $row['perm_address']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>सेक्टर:</b></td>
                                                            <td>
                                                                <?php
                                                                echo !empty($row['sector'])
                                                                    ? $row['sector']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                            <td> <b>परियोजना:</b></td>
                                                            <td>
                                                                <?php
                                                                echo !empty($row['project_name'])
                                                                    ? $row['project_name']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td> <b>जनपद:</b></td>
                                                            <td>
                                                                <?php
                                                                echo !empty($row['district'])
                                                                    ? $row['district']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                    <hr>
                                                    <table>
                                                        <tr>
                                                            <td><label>1. दिव्यांग श्रेणी - </label></td>
                                                            <td>
                                                                <?php
                                                                echo !empty($row4['divyang'])
                                                                    ? $row4['divyang']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td><label>2. क्या आप स्वतंत्रता संग्राम सेनानी से सम्बंधित है ? - </label></td>
                                                            <td>
                                                                <?php
                                                                echo !empty($row4['senani'])
                                                                    ? $row4['senani']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td><label>3. क्या आप उत्तराखंड राज्य आंदोलनकारी से सम्बंधित है ? - </label></td>
                                                            <td>
                                                                <?php
                                                                echo !empty($row4['andolan'])
                                                                    ? $row4['andolan']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td><label>4. क्या आप आर्थिक रूप से कमज़ोर आयवर्ग (EWS) से सम्बंधित है ? - </label></td>
                                                            <td>
                                                                <?php
                                                                echo !empty($row3['is_ews'])
                                                                    ? $row3['is_ews']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td><label>5. क्या आपको आंगनवाड़ी कार्यकर्त्री राज्य स्तरीय पुरस्कार प्राप्त हुआ है - </label></td>
                                                            <td>
                                                                <?php
                                                                echo !empty($row4['state_award'])
                                                                    ? $row4['state_award']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td><label>6. क्या आपको आंगनवाड़ी राष्ट्रीय पुरस्कार प्राप्त हुआ है - </label></td>
                                                            <td>
                                                                <?php
                                                                echo !empty($row4['national_award'])
                                                                    ? $row4['national_award']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td>
                                                                <label>7. क्या आपने समाज शास्त्र अथवा समाज कार्य अथवा गृह विज्ञान में स्नातक उपाधि प्राप्त की है ? - </label>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                echo !empty($row4['sociology'])
                                                                    ? $row4['sociology']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                        </tr>
                                                    </table>


                                                    <!----#############################- Education Detail----->
                                                    <br>
                                                    <hr>
                                                    <h4><b><u>शैक्षिक सूचना के बारे में दी जानकारी</u></b></h4>
                                                    <table class="table" border="1">
                                                        <th class="fw-bold">कक्षा</th>
                                                        <th class="fw-bold">बोर्ड/विश्वविद्यालय का नाम</th>
                                                        <th class="fw-bold">उत्तीर्ण वर्ष</th>
                                                        <th class="fw-bold">डिवीज़न</th>
                                                        <th class="fw-bold">प्रप्तांक</th>
                                                        <th class="fw-bold">पूर्णांक</th>
                                                        <th class="fw-bold">प्रतिशत अंक</th>
                                                        <th class="fw-bold">प्रमाण पत्र</th>
                                                        <?php
                                                        if (
                                                            $row2['fifth_per'] != NULL &&
                                                            $row2['fifth_per'] != '' &&
                                                            $row2['fifth_per'] > 0
                                                        ) {
                                                        ?>
                                                            <tr>
                                                                <td>पांचवीं कक्षा</td>
                                                                <td>
                                                                    <?php echo !empty($row2['fifth_board']) ? $row2['fifth_board'] : '<span class="blink">! Not Filled</span>'; ?>
                                                                </td>

                                                                <td>
                                                                    <?php echo !empty($row2['fifth_year']) ? $row2['fifth_year'] : '<span class="blink">! Not Filled</span>'; ?>
                                                                </td>

                                                                <td>
                                                                    <?php echo !empty($row2['fifth_div']) ? $row2['fifth_div'] : '<span class="blink">! Not Filled</span>'; ?>
                                                                </td>

                                                                <td>
                                                                    <?php echo !empty($row2['fifth_marks']) ? $row2['fifth_marks'] : '<span class="blink">! Not Filled</span>'; ?>
                                                                </td>

                                                                <td>
                                                                    <?php echo !empty($row2['fifth_tot']) ? $row2['fifth_tot'] : '<span class="blink">! Not Filled</span>'; ?>
                                                                </td>

                                                                <td>
                                                                    <?php
                                                                    echo (!empty($row2['fifth_per']) && $row2['fifth_per'] != '0' && $row2['fifth_per'] != '0.00')
                                                                        ? $row2['fifth_per']
                                                                        : '<span class="blink">! Not Filled</span>';
                                                                    ?>
                                                                </td>
                                                                <td>
                                                                    <?php
                                                                    $fift_img = $row3['fift_img'];
                                                                    $uploadPath = "../assets/aww_doc/";

                                                                    if (!empty($fift_img) && file_exists($uploadPath . $fift_img)) {

                                                                        $ext = strtolower(pathinfo($fift_img, PATHINFO_EXTENSION));

                                                                        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                                                    ?>
                                                                            <img src="<?= $uploadPath . $fift_img ?>"
                                                                                class="img-responsive img-thumbnail"
                                                                                style="width:50px; height:50px;">
                                                                        <?php
                                                                        } elseif ($ext === 'pdf') {
                                                                        ?>
                                                                            <iframe src="<?= $uploadPath . $fift_img ?>"
                                                                                style="width:50px; height:50px;"></iframe>
                                                                            <a href="<?= $uploadPath . $fift_img ?>" target="_blank">
                                                                                view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                            </a>
                                                                    <?php
                                                                        }
                                                                    } else {
                                                                        echo '<span class="blink">! Not Filled</span>';
                                                                    }
                                                                    ?>
                                                                </td>

                                                            </tr>
                                                        <?php } ?>

                                                        <?php
                                                        if (
                                                            $row2['eighth_per'] != NULL &&
                                                            $row2['eighth_per'] != '' &&
                                                            $row2['eighth_per'] > 0
                                                        ) {
                                                        ?>
                                                            <tr>
                                                                <td>आठवीं कक्षा</td>
                                                                <td>
                                                                    <?php echo !empty($row2['eighth_board']) ? $row2['eighth_board'] : '<span class="blink">! Not Filled</span>'; ?>
                                                                </td>

                                                                <td>
                                                                    <?php echo !empty($row2['eighth_year']) ? $row2['eighth_year'] : '<span class="blink">! Not Filled</span>'; ?>
                                                                </td>

                                                                <td>
                                                                    <?php echo !empty($row2['eighth_div']) ? $row2['eighth_div'] : '<span class="blink">! Not Filled</span>'; ?>
                                                                </td>

                                                                <td>
                                                                    <?php echo !empty($row2['eighth_marks']) ? $row2['eighth_marks'] : '<span class="blink">! Not Filled</span>'; ?>
                                                                </td>

                                                                <td>
                                                                    <?php echo !empty($row2['eighth_tot']) ? $row2['eighth_tot'] : '<span class="blink">! Not Filled</span>'; ?>
                                                                </td>

                                                                <td>
                                                                    <?php
                                                                    echo (!empty($row2['eighth_per']) && $row2['eighth_per'] != '0' && $row2['eighth_per'] != '0.00')
                                                                        ? $row2['eighth_per']
                                                                        : '<span class="blink">! Not Filled</span>';
                                                                    ?>
                                                                </td>
                                                                <td>
                                                                    <?php
                                                                    $eight_img = $row3['eight_img'];
                                                                    $uploadPath = "../assets/aww_doc/";

                                                                    if (!empty($eight_img) && file_exists($uploadPath . $eight_img)) {

                                                                        $ext = strtolower(pathinfo($eight_img, PATHINFO_EXTENSION));

                                                                        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                                                    ?>
                                                                            <img src="<?= $uploadPath . $eight_img ?>"
                                                                                class="img-responsive img-thumbnail"
                                                                                style="width:50px; height:50px;">
                                                                        <?php
                                                                        } elseif ($ext === 'pdf') {
                                                                        ?>
                                                                            <iframe src="<?= $uploadPath . $eight_img ?>"
                                                                                style="width:50px; height:50px;"></iframe>
                                                                            <a href="<?= $uploadPath . $eight_img ?>" target="_blank">
                                                                                view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                            </a>
                                                                    <?php
                                                                        }
                                                                    } else {
                                                                        echo '<span class="blink">! Not Filled</span>';
                                                                    }
                                                                    ?>
                                                                </td>

                                                            </tr>
                                                        <?php } ?>
                                                        <tr>
                                                            <td>दसवी कक्षा</td>
                                                            <td>
                                                                <?php echo !empty($row2['high_board']) ? $row2['high_board'] : '<span class="blink">! Not Filled</span>'; ?>
                                                            </td>

                                                            <td>
                                                                <?php echo !empty($row2['high_year']) ? $row2['high_year'] : '<span class="blink">! Not Filled</span>'; ?>
                                                            </td>

                                                            <td>
                                                                <?php echo !empty($row2['high_div']) ? $row2['high_div'] : '<span class="blink">! Not Filled</span>'; ?>
                                                            </td>

                                                            <td>
                                                                <?php echo !empty($row2['high_marks']) ? $row2['high_marks'] : '<span class="blink">! Not Filled</span>'; ?>
                                                            </td>

                                                            <td>
                                                                <?php echo !empty($row2['high_tot']) ? $row2['high_tot'] : '<span class="blink">! Not Filled</span>'; ?>
                                                            </td>

                                                            <td>
                                                                <?php
                                                                echo (!empty($row2['high_per']) && $row2['high_per'] != '0' && $row2['high_per'] != '0.00')
                                                                    ? $row2['high_per']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                $ten_img = $row3['ten_img'];
                                                                $uploadPath = "../assets/aww_doc/";

                                                                if (!empty($ten_img) && file_exists($uploadPath . $ten_img)) {

                                                                    $ext = strtolower(pathinfo($ten_img, PATHINFO_EXTENSION));

                                                                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                                                ?>
                                                                        <img src="<?= $uploadPath . $ten_img ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:50px; height:50px;">
                                                                    <?php
                                                                    } elseif ($ext === 'pdf') {
                                                                    ?>
                                                                        <iframe src="<?= $uploadPath . $ten_img ?>"
                                                                            style="width:50px; height:50px;"></iframe>
                                                                        <a href="<?= $uploadPath . $ten_img ?>" target="_blank">
                                                                            view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                <?php
                                                                    }
                                                                } else {
                                                                    echo '<span class="blink">! Not Filled</span>';
                                                                }
                                                                ?>
                                                            </td>

                                                        </tr>
                                                        <tr>
                                                            <td>इण्टंरमीडियट</td>
                                                            <td>
                                                                <?php echo !empty($row2['int_board']) ? $row2['int_board'] : '<span class="blink">! Not Filled</span>'; ?>
                                                            </td>

                                                            <td>
                                                                <?php echo !empty($row2['int_year']) ? $row2['int_year'] : '<span class="blink">! Not Filled</span>'; ?>
                                                            </td>

                                                            <td>
                                                                <?php echo !empty($row2['int_div']) ? $row2['int_div'] : '<span class="blink">! Not Filled</span>'; ?>
                                                            </td>

                                                            <td>
                                                                <?php echo !empty($row2['int_marks']) ? $row2['int_marks'] : '<span class="blink">! Not Filled</span>'; ?>
                                                            </td>

                                                            <td>
                                                                <?php echo !empty($row2['int_tot']) ? $row2['int_tot'] : '<span class="blink">! Not Filled</span>'; ?>
                                                            </td>

                                                            <td>
                                                                <?php
                                                                echo (!empty($row2['int_per']) && $row2['int_per'] != '0' && $row2['int_per'] != '0.00')
                                                                    ? $row2['int_per']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                $twel_img = $row3['twel_img'];
                                                                $uploadPath = "../assets/aww_doc/";

                                                                if (!empty($twel_img) && file_exists($uploadPath . $twel_img)) {

                                                                    $ext = strtolower(pathinfo($twel_img, PATHINFO_EXTENSION));

                                                                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                                                ?>
                                                                        <img src="<?= $uploadPath . $twel_img ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:50px; height:50px;">
                                                                    <?php
                                                                    } elseif ($ext === 'pdf') {
                                                                    ?>
                                                                        <iframe src="<?= $uploadPath . $twel_img ?>"
                                                                            style="width:50px; height:50px;"></iframe>
                                                                        <a href="<?= $uploadPath . $twel_img ?>" target="_blank">
                                                                            view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                <?php
                                                                    }
                                                                } else {
                                                                    echo '<span class="blink">! Not Filled</span>';
                                                                }
                                                                ?>
                                                            </td>

                                                        </tr>

                                                        <tr>
                                                            <td>स्नातक</td>
                                                            <td>
                                                                <?php echo !empty($row2['grad_board']) ? $row2['grad_board'] : '<span class="blink">! Not Filled</span>'; ?>
                                                            </td>

                                                            <td>
                                                                <?php echo !empty($row2['grad_year']) ? $row2['grad_year'] : '<span class="blink">! Not Filled</span>'; ?>
                                                            </td>

                                                            <td>
                                                                <?php echo !empty($row2['grad_div']) ? $row2['grad_div'] : '<span class="blink">! Not Filled</span>'; ?>
                                                            </td>

                                                            <td>
                                                                <?php echo !empty($row2['grad_marks']) ? $row2['grad_marks'] : '<span class="blink">! Not Filled</span>'; ?>
                                                            </td>

                                                            <td>
                                                                <?php echo !empty($row2['grad_tot']) ? $row2['grad_tot'] : '<span class="blink">! Not Filled</span>'; ?>
                                                            </td>

                                                            <td>
                                                                <?php
                                                                echo (!empty($row2['grad_per']) && $row2['grad_per'] != '0' && $row2['grad_per'] != '0.00')
                                                                    ? $row2['grad_per']
                                                                    : '<span class="blink">! Not Filled</span>';
                                                                ?>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                $grad_img = $row3['grad_img'];
                                                                $uploadPath = "../assets/aww_doc/";

                                                                if (!empty($grad_img) && file_exists($uploadPath . $grad_img)) {

                                                                    $ext = strtolower(pathinfo($grad_img, PATHINFO_EXTENSION));

                                                                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                                                ?>
                                                                        <img src="<?= $uploadPath . $grad_img ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:50px; height:50px;">
                                                                    <?php
                                                                    } elseif ($ext === 'pdf') {
                                                                    ?>
                                                                        <iframe src="<?= $uploadPath . $grad_img ?>"
                                                                            style="width:50px; height:50px;"></iframe>
                                                                        <a href="<?= $uploadPath . $grad_img ?>" target="_blank">
                                                                            view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                <?php
                                                                    }
                                                                } else {
                                                                    echo '<span class="blink">! Not Filled</span>';
                                                                }
                                                                ?>
                                                            </td>

                                                        </tr>
                                                        <?php
                                                        if (
                                                            $row2['pgrad_per'] != NULL &&
                                                            $row2['pgrad_per'] != '' &&
                                                            $row2['pgrad_per'] > 0
                                                        ) {
                                                        ?>
                                                            <tr>
                                                                <td>स्नातकोत्तर</td>
                                                                <td>
                                                                    <?php echo !empty($row2['pgrad_board']) ? $row2['pgrad_board'] : '<span class="blink">! Not Filled</span>'; ?>
                                                                </td>

                                                                <td>
                                                                    <?php echo !empty($row2['pgrad_year']) ? $row2['pgrad_year'] : '<span class="blink">! Not Filled</span>'; ?>
                                                                </td>

                                                                <td>
                                                                    <?php echo !empty($row2['pgrad_div']) ? $row2['pgrad_div'] : '<span class="blink">! Not Filled</span>'; ?>
                                                                </td>

                                                                <td>
                                                                    <?php echo !empty($row2['pgrad_marks']) ? $row2['pgrad_marks'] : '<span class="blink">! Not Filled</span>'; ?>
                                                                </td>

                                                                <td>
                                                                    <?php echo !empty($row2['pgrad_tot']) ? $row2['pgrad_tot'] : '<span class="blink">! Not Filled</span>'; ?>
                                                                </td>

                                                                <td>
                                                                    <?php
                                                                    echo (!empty($row2['pgrad_per']) && $row2['pgrad_per'] != '0' && $row2['pgrad_per'] != '0.00')
                                                                        ? $row2['pgrad_per']
                                                                        : '<span class="blink">! Not Filled</span>';
                                                                    ?>
                                                                </td>
                                                                <td>
                                                                    <?php
                                                                    $pgrad_img = $row3['pgrad_img'];
                                                                    $uploadPath = "../assets/aww_doc/";

                                                                    if (!empty($pgrad_img) && file_exists($uploadPath . $pgrad_img)) {

                                                                        $ext = strtolower(pathinfo($pgrad_img, PATHINFO_EXTENSION));

                                                                        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                                                    ?>
                                                                            <img src="<?= $uploadPath . $pgrad_img ?>"
                                                                                class="img-responsive img-thumbnail"
                                                                                style="width:50px; height:50px;">
                                                                        <?php
                                                                        } elseif ($ext === 'pdf') {
                                                                        ?>
                                                                            <iframe src="<?= $uploadPath . $pgrad_img ?>"
                                                                                style="width:50px; height:50px;"></iframe>
                                                                            <a href="<?= $uploadPath . $pgrad_img ?>" target="_blank">
                                                                                view <i class="fa fa-expand"></i>
                                                                            </a>
                                                                    <?php
                                                                        }
                                                                    } else {
                                                                        echo '<span class="blink">! Not Filled</span>';
                                                                    }
                                                                    ?>
                                                                </td>

                                                            </tr>
                                                        <?php } ?>
                                                        <?php
                                                        $sql = "SELECT * FROM aww_step2_other where form_id='$form_id' and other_per>0 and other_per IS NOT NULL AND other_per != ''";
                                                        $result = mysqli_query($con, $sql) or die("Error:databaase not conected :104");
                                                        while ($row1 = mysqli_fetch_array($result)) {
                                                        ?>
                                                            <tr>
                                                                <td>
                                                                    <?php echo !empty($row1['edu']) ? $row1['edu'] : '<span class="blink">! Not Filled</span>'; ?>
                                                                </td>

                                                                <td>
                                                                    <?php echo !empty($row1['other_board']) ? $row1['other_board'] : '<span class="blink">! Not Filled</span>'; ?>
                                                                </td>

                                                                <td>
                                                                    <?php echo !empty($row1['other_year']) ? $row1['other_year'] : '<span class="blink">! Not Filled</span>'; ?>
                                                                </td>

                                                                <td>
                                                                    <?php echo !empty($row1['other_div']) ? $row1['other_div'] : '<span class="blink">! Not Filled</span>'; ?>
                                                                </td>

                                                                <td>
                                                                    <?php echo !empty($row1['other_marks']) ? $row1['other_marks'] : '<span class="blink">! Not Filled</span>'; ?>
                                                                </td>

                                                                <td>
                                                                    <?php echo !empty($row1['other_tot']) ? $row1['other_tot'] : '<span class="blink">! Not Filled</span>'; ?>
                                                                </td>

                                                                <td>
                                                                    <?php
                                                                    echo (!empty($row1['other_per']) && $row1['other_per'] != '0' && $row1['other_per'] != '0.00')
                                                                        ? $row1['other_per']
                                                                        : '<span class="blink">! Not Filled</span>';
                                                                    ?>
                                                                </td>
                                                                <td>
                                                                    <?php
                                                                    $other_img = $row1['other_img'];
                                                                    $uploadPath = "../assets/aww_doc/";

                                                                    if (!empty($other_img) && file_exists($uploadPath . $other_img)) {

                                                                        $ext = strtolower(pathinfo($other_img, PATHINFO_EXTENSION));

                                                                        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                                                    ?>
                                                                            <img src="<?= $uploadPath . $other_img ?>"
                                                                                class="img-responsive img-thumbnail"
                                                                                style="width:50px; height:50px;">
                                                                        <?php
                                                                        } elseif ($ext === 'pdf') {
                                                                        ?>
                                                                            <iframe src="<?= $uploadPath . $other_img ?>"
                                                                                style="width:50px; height:50px;"></iframe>
                                                                            <a href="<?= $uploadPath . $other_img ?>" target="_blank">
                                                                                view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                            </a>
                                                                    <?php
                                                                        }
                                                                    } else {
                                                                        echo '<span class="blink">! Not Filled</span>';
                                                                    }
                                                                    ?>
                                                                </td>

                                                            </tr>
                                                        <?php }
                                                        $has_academic = (
                                                            ($row2['fifth_per'] != NULL && $row2['fifth_per'] != '' && $row2['fifth_per'] > 0) ||
                                                            ($row2['eighth_per'] != NULL && $row2['eighth_per'] != '' && $row2['eighth_per'] > 0) ||
                                                            ($row2['high_per'] != NULL && $row2['high_per'] != '' && $row2['high_per'] > 0) ||
                                                            ($row2['int_per'] != NULL && $row2['int_per'] != '' && $row2['int_per'] > 0) ||
                                                            ($row2['grad_per'] != NULL && $row2['grad_per'] != '' && $row2['grad_per'] > 0) ||
                                                            ($row2['pgrad_per'] != NULL && $row2['pgrad_per'] != '' && $row2['pgrad_per'] > 0)
                                                        );

                                                        // Count other qualifications
                                                        $sql = "SELECT COUNT(*) as cnt FROM aww_step2_other WHERE form_id='$form_id'";
                                                        $result = mysqli_query($con, $sql);
                                                        $rowCount = mysqli_fetch_assoc($result)['cnt'];

                                                        // If no academic data and no other qualification
                                                        if (!$has_academic && $rowCount == 0) {
                                                            echo '<tr><td colspan="7" style="text-align:center;">No records entered.</td></tr>';
                                                        }
                                                        ?>
                                                    </table>
                                                    <hr>
                                                    <!----#############################- Document Detail----->
                                                    <u>
                                                        <h4><b>अपलोड दस्तावेजों का विवरण</b></h4>
                                                    </u>

                                                    <table class="table" border="1">
                                                        <tr>
                                                            <td>स्थाई निवास/मूल निवास प्रमाण पत्र</td>
                                                            <td>
                                                                <?php
                                                                $niwas_img = $row3['niwas_img'];
                                                                $uploadPath = "../assets/aww_doc/";

                                                                // Case 1: Not Applicable (DB empty)
                                                                if (empty($niwas_img)) {
                                                                    echo '<span style="color:black;">Not Applicable</span>';
                                                                }
                                                                // Case 2: DB has filename but file missing
                                                                elseif (!file_exists($uploadPath . $niwas_img)) {
                                                                    echo '<span class="blink">! Not Filled</span>';
                                                                }
                                                                // Case 3: File exists
                                                                else {

                                                                    $ext = strtolower(pathinfo($niwas_img, PATHINFO_EXTENSION));

                                                                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                                                ?>
                                                                        <img src="<?= $uploadPath . $niwas_img ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:100px; height:100px;">
                                                                    <?php
                                                                    } elseif ($ext === 'pdf') {
                                                                    ?>
                                                                        <iframe src="<?= $uploadPath . $niwas_img ?>"
                                                                            style="width:100px; height:100px;"></iframe>
                                                                        <a href="<?= $uploadPath . $niwas_img ?>" target="_blank">
                                                                            view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                <?php
                                                                    }
                                                                }
                                                                ?>
                                                            </td>


                                                            <td>योगदान आख्या</td>
                                                            <td>
                                                                <?php
                                                                $join_img = $row3['join_img'];
                                                                $uploadPath = "../assets/aww_doc/";

                                                                // Case 1: Not Applicable (DB empty)
                                                                if (empty($join_img)) {
                                                                    echo '<span style="color:black;">Not Applicable</span>';
                                                                }
                                                                // Case 2: DB has filename but file missing
                                                                elseif (!file_exists($uploadPath . $join_img)) {
                                                                    echo '<span class="blink">! Not Filled</span>';
                                                                }
                                                                // Case 3: File exists
                                                                else {

                                                                    $ext = strtolower(pathinfo($join_img, PATHINFO_EXTENSION));

                                                                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                                                ?>
                                                                        <img src="<?= $uploadPath . $join_img ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:100px; height:100px;">
                                                                    <?php
                                                                    } elseif ($ext === 'pdf') {
                                                                    ?>
                                                                        <iframe src="<?= $uploadPath . $join_img ?>"
                                                                            style="width:100px; height:100px;"></iframe>
                                                                        <a href="<?= $uploadPath . $join_img ?>" target="_blank">
                                                                            view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                <?php
                                                                    }
                                                                }
                                                                ?>
                                                            </td>

                                                        </tr>

                                                        <tr>
                                                            <td>नियुक्ति पत्र </td>
                                                            <td>
                                                                <?php
                                                                $appoint_img = $row3['appoint_img'];
                                                                $uploadPath = "../assets/aww_doc/";

                                                                // Case 1: Not Applicable (DB empty)
                                                                if (empty($appoint_img)) {
                                                                    echo '<span style="color:black;">Not Applicable</span>';
                                                                }
                                                                // Case 2: DB has filename but file missing
                                                                elseif (!file_exists($uploadPath . $appoint_img)) {
                                                                    echo '<span class="blink">! Not Filled</span>';
                                                                }
                                                                // Case 3: File exists
                                                                else {

                                                                    $ext = strtolower(pathinfo($appoint_img, PATHINFO_EXTENSION));

                                                                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                                                ?>
                                                                        <img src="<?= $uploadPath . $appoint_img ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:100px; height:100px;">
                                                                    <?php
                                                                    } elseif ($ext === 'pdf') {
                                                                    ?>
                                                                        <iframe src="<?= $uploadPath . $appoint_img ?>"
                                                                            style="width:100px; height:100px;"></iframe>
                                                                        <a href="<?= $uploadPath . $appoint_img ?>" target="_blank">
                                                                            view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                <?php
                                                                    }
                                                                }
                                                                ?>
                                                            </td>



                                                            <td>राज्य स्तरीय पुरस्कार</td>
                                                            <td>
                                                                <?php
                                                                $state_award = $row4['state_award'];
                                                                $state_award_img = $row3['state_award_img'];
                                                                $uploadPath = "../assets/aww_doc/";

                                                                // Case 1: Not Applicable
                                                                if ($state_award === 'No') {
                                                                    echo '<span style="color:black;">Not Applicable</span>';
                                                                }
                                                                // Case 2: Applicable but missing file
                                                                elseif ($state_award === 'Yes') {
                                                                    if (empty($state_award_img) || !file_exists($uploadPath . $state_award_img)) {
                                                                        echo '<span class="blink">! Not Filled</span>';
                                                                    }
                                                                    // Case 3: File exists
                                                                    else {
                                                                        $ext = strtolower(pathinfo($state_award_img, PATHINFO_EXTENSION));

                                                                        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                                                            echo '<img src="' . $uploadPath . $state_award_img . '" class="img-responsive img-thumbnail" style="width:100px; height:100px;">';
                                                                        } elseif ($ext === 'pdf') {
                                                                            echo '<iframe src="' . $uploadPath . $state_award_img . '" style="width:100px; height:100px;"></iframe>';
                                                                            echo '<a href="' . $uploadPath . $state_award_img . '" target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i></a>';
                                                                        } else {
                                                                            echo '<span class="blink">! Unsupported File</span>';
                                                                        }
                                                                    }
                                                                }
                                                                // Fallback for unexpected value
                                                                else {
                                                                    echo '<span class="blink">! Unknown Status</span>';
                                                                }
                                                                ?>
                                                            </td>


                                                        </tr>

                                                        <tr>


                                                            <td>राष्ट्रीय पुरस्कार</td>
                                                            <td>
                                                                <?php
                                                                $national_award = $row4['national_award'];
                                                                $national_award_img = $row3['national_award_img'];
                                                                $uploadPath = "../assets/aww_doc/";

                                                                // Case 1: Not Applicable
                                                                if ($national_award === 'No') {
                                                                    echo '<span style="color:black;">Not Applicable</span>';
                                                                }
                                                                // Case 2: Applicable but missing file
                                                                elseif ($national_award === 'Yes') {
                                                                    if (empty($national_award_img) || !file_exists($uploadPath . $national_award_img)) {
                                                                        echo '<span class="blink">! Not Filled</span>';
                                                                    }
                                                                    // Case 3: File exists
                                                                    else {
                                                                        $ext = strtolower(pathinfo($national_award_img, PATHINFO_EXTENSION));

                                                                        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                                                            echo '<img src="' . $uploadPath . $national_award_img . '" class="img-responsive img-thumbnail" style="width:100px; height:100px;">';
                                                                        } elseif ($ext === 'pdf') {
                                                                            echo '<iframe src="' . $uploadPath . $national_award_img . '" style="width:100px; height:100px;"></iframe>';
                                                                            echo '<a href="' . $uploadPath . $national_award_img . '" target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i></a>';
                                                                        } else {
                                                                            echo '<span class="blink">! Unsupported File</span>';
                                                                        }
                                                                    }
                                                                }
                                                                // Fallback for unexpected value
                                                                else {
                                                                    echo '<span class="blink">! Unknown Status</span>';
                                                                }
                                                                ?>
                                                            </td>


                                                            <td>दिव्यांग प्रमाणपत्र</td>
                                                            <td>
                                                                <?php
                                                                $divyang = $row4['divyang'];
                                                                $divyang_img = $row3['divyang_img'];
                                                                $uploadPath = "../assets/aww_doc/";

                                                                // Case 1: Not Applicable
                                                                if ($divyang === 'No') {
                                                                    echo '<span style="color:black;">Not Applicable</span>';
                                                                }
                                                                // Case 2: Applicable but missing file
                                                                elseif ($divyang != 'No') {
                                                                    if (empty($divyang_img) || !file_exists($uploadPath . $divyang_img)) {
                                                                        echo '<span class="blink">! Not Filled</span>';
                                                                    }
                                                                    // Case 3: File exists
                                                                    else {
                                                                        $ext = strtolower(pathinfo($divyang_img, PATHINFO_EXTENSION));

                                                                        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                                                            echo '<img src="' . $uploadPath . $divyang_img . '" class="img-responsive img-thumbnail" style="width:100px; height:100px;">';
                                                                        } elseif ($ext === 'pdf') {
                                                                            echo '<iframe src="' . $uploadPath . $divyang_img . '" style="width:100px; height:100px;"></iframe>';
                                                                            echo '<a href="' . $uploadPath . $divyang_img . '" target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i></a>';
                                                                        } else {
                                                                            echo '<span class="blink">! Unsupported File</span>';
                                                                        }
                                                                    }
                                                                }
                                                                // Fallback for unexpected value
                                                                else {
                                                                    echo '<span class="blink">! Unknown Status</span>';
                                                                }
                                                                ?>
                                                            </td>


                                                        </tr>

                                                        <tr>
                                                            <td>स्वतंत्रता संग्राम सेनानी प्रमाणपत्र</td>
                                                            <td>
                                                                <?php
                                                                $senani = $row4['senani'];
                                                                $senani_img = $row3['senani_img'];
                                                                $uploadPath = "../assets/aww_doc/";

                                                                // Case 1: Not Applicable
                                                                if ($senani === 'No') {
                                                                    echo '<span style="color:black;">Not Applicable</span>';
                                                                }
                                                                // Case 2: Applicable but missing file
                                                                elseif ($senani === 'Yes') {
                                                                    if (empty($senani_img) || !file_exists($uploadPath . $senani_img)) {
                                                                        echo '<span class="blink">! Not Filled</span>';
                                                                    }
                                                                    // Case 3: File exists
                                                                    else {
                                                                        $ext = strtolower(pathinfo($senani_img, PATHINFO_EXTENSION));

                                                                        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                                                            echo '<img src="' . $uploadPath . $senani_img . '" class="img-responsive img-thumbnail" style="width:100px; height:100px;">';
                                                                        } elseif ($ext === 'pdf') {
                                                                            echo '<iframe src="' . $uploadPath . $senani_img . '" style="width:100px; height:100px;"></iframe>';
                                                                            echo '<a href="' . $uploadPath . $senani_img . '" target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i></a>';
                                                                        } else {
                                                                            echo '<span class="blink">! Unsupported File</span>';
                                                                        }
                                                                    }
                                                                }
                                                                // Fallback for unexpected value
                                                                else {
                                                                    echo '<span class="blink">! Unknown Status</span>';
                                                                }
                                                                ?>
                                                            </td>


                                                            <td>उत्तराखंड आंदोलनकारी प्रमाणपत्र</td>
                                                            <td>
                                                                <?php
                                                                $andolan = $row4['andolan'];
                                                                $andolan_img = $row3['andolan_img'];
                                                                $uploadPath = "../assets/aww_doc/";

                                                                // Case 1: Not Applicable
                                                                if ($andolan === 'No') {
                                                                    echo '<span style="color:black;">Not Applicable</span>';
                                                                }
                                                                // Case 2: Applicable but missing file
                                                                elseif ($andolan === 'Yes') {
                                                                    if (empty($andolan_img) || !file_exists($uploadPath . $andolan_img)) {
                                                                        echo '<span class="blink">! Not Filled</span>';
                                                                    }
                                                                    // Case 3: File exists
                                                                    else {
                                                                        $ext = strtolower(pathinfo($andolan_img, PATHINFO_EXTENSION));

                                                                        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                                                            echo '<img src="' . $uploadPath . $andolan_img . '" class="img-responsive img-thumbnail" style="width:100px; height:100px;">';
                                                                        } elseif ($ext === 'pdf') {
                                                                            echo '<iframe src="' . $uploadPath . $andolan_img . '" style="width:100px; height:100px;"></iframe>';
                                                                            echo '<a href="' . $uploadPath . $andolan_img . '" target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i></a>';
                                                                        } else {
                                                                            echo '<span class="blink">! Unsupported File</span>';
                                                                        }
                                                                    }
                                                                }
                                                                // Fallback for unexpected values
                                                                else {
                                                                    echo '<span class="blink">! Unknown Status</span>';
                                                                }
                                                                ?>
                                                            </td>


                                                        </tr>

                                                        <tr>
                                                            <td>EWS प्रमाण पत्र</td>
                                                            <td>
                                                                <?php
                                                                $is_ews  = $row3['is_ews'];
                                                                $ews_img = $row3['ews_img'];
                                                                $uploadPath = "../assets/aww_doc/";

                                                                // Case 1: Not Applicable
                                                                if ($is_ews === 'No') {
                                                                    echo '<span style="color:black;">Not Applicable</span>';
                                                                }
                                                                // Case 2: Applicable but missing file
                                                                elseif ($is_ews === 'Yes') {
                                                                    if (empty($ews_img) || !file_exists($uploadPath . $ews_img)) {
                                                                        echo '<span class="blink">! Not Filled</span>';
                                                                    }
                                                                    // Case 3: File exists
                                                                    else {
                                                                        $ext = strtolower(pathinfo($ews_img, PATHINFO_EXTENSION));

                                                                        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                                                            echo '<img src="' . $uploadPath . $ews_img . '" class="img-responsive img-thumbnail" style="width:100px; height:100px;">';
                                                                        } elseif ($ext === 'pdf') {
                                                                            echo '<iframe src="' . $uploadPath . $ews_img . '" style="width:100px; height:100px;"></iframe>';
                                                                            echo '<a href="' . $uploadPath . $ews_img . '" target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i></a>';
                                                                        } else {
                                                                            echo '<span class="blink">! Unsupported File</span>';
                                                                        }
                                                                    }
                                                                }
                                                                // Fallback (should not occur)
                                                                else {
                                                                    echo '<span class="blink">! Unknown Status</span>';
                                                                }
                                                                ?>
                                                            </td>



                                                            <td>जाति प्रमाणपत्र</td>
                                                            <td>
                                                                <?php
                                                                $caste_cat = $row['caste_cat'];
                                                                $caste_img = $row3['caste_img'];
                                                                $uploadPath = "../assets/aww_doc/";

                                                                // Case 1: Not Applicable
                                                                if ($caste_cat === 'UN') {
                                                                    echo '<span style="color:black;">Not Applicable</span>';
                                                                }
                                                                // Case 2: Required but missing
                                                                elseif (empty($caste_img) || !file_exists($uploadPath . $caste_img)) {
                                                                    echo '<span class="blink">! Not Filled</span>';
                                                                }
                                                                // Case 3: File exists
                                                                else {
                                                                    $ext = strtolower(pathinfo($caste_img, PATHINFO_EXTENSION));

                                                                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                                                        echo '<img src="' . $uploadPath . $caste_img . '" class="img-responsive img-thumbnail" style="width:100px; height:100px;">';
                                                                    } elseif ($ext === 'pdf') {
                                                                        echo '<iframe src="' . $uploadPath . $caste_img . '" style="width:100px; height:100px;"></iframe>';
                                                                        echo '<a href="' . $uploadPath . $caste_img . '" target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i></a>';
                                                                    } else {
                                                                        echo '<span class="blink">! Unsupported File</span>';
                                                                    }
                                                                }
                                                                ?>
                                                            </td>





                                                        </tr>

                                                    </table>
                                                    <div style="display:flex; align-items:center; gap:10px; margin-bottom:6px;">

                                                        <!-- Label -->
                                                        <div style="min-width:80px; font-weight:bold;">
                                                            घोषणा
                                                        </div>
                                                        <div>
                                                            <?php
                                                            $ghoshna_img = $row3['ghoshna_img'];
                                                            $uploadPath = "../assets/aww_doc/";

                                                            // Case 1: Not Applicable / Missing
                                                            if (empty($ghoshna_img)) {
                                                                echo '<span class="blink">! Not Filled</span>';
                                                            }
                                                            // Case 2: Filename exists but file missing on server
                                                            elseif (!file_exists($uploadPath . $ghoshna_img)) {
                                                                echo '<span class="blink">! Not Filled</span>';
                                                            }
                                                            // Case 3: File exists
                                                            else {
                                                                $ext = strtolower(pathinfo($ghoshna_img, PATHINFO_EXTENSION));

                                                                if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                                            ?>
                                                                    <img src="<?= $uploadPath . $ghoshna_img ?>"
                                                                        class="img-thumbnail"
                                                                        style="width:50px; height:40px;">
                                                                <?php
                                                                } elseif ($ext === 'pdf') {
                                                                ?>
                                                                    <iframe src="<?= $uploadPath . $ghoshna_img ?>"
                                                                        style="width:50px; height:40px; border:1px solid #ccc;"></iframe>
                                                                    <a href="<?= $uploadPath . $ghoshna_img ?>" target="_blank" style="margin-left:5px;">
                                                                        view <i class="fa fa-expand"></i>
                                                                    </a>
                                                            <?php
                                                                }
                                                            }
                                                            ?>
                                                        </div>

                                                    </div>

                                                    <table class="table">

                                                        <tr>
                                                            <td>
                                                                <b>मेरे द्वारा उपरोक्त भरी गई समस्त जानकारी पूर्णतयः सत्य एवं सही है।
                                                                    यदि कोई जानकारी उपरोक्त में अंकित है और गलत पाई जाती है तो विभाग
                                                                    द्वारा
                                                                    नियमानुसार कार्यवाही की जा सकती है जिसकी सम्पूर्ण जिम्मेदारी
                                                                    प्रार्थी की होगी।</b>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <?php
                                                                $sign_img = $row3['sign_img'];
                                                                $uploadPath = "../assets/aww_doc/";

                                                                // Case 1: Not Applicable / Missing
                                                                if (empty($sign_img)) {
                                                                    echo '<span class="blink">! Not Filled</span>';
                                                                }
                                                                // Case 2: Filename exists but file missing on server
                                                                elseif (!file_exists($uploadPath . $sign_img)) {
                                                                    echo '<span class="blink">! Not Filled</span>';
                                                                }
                                                                // Case 3: File exists
                                                                else {
                                                                    $ext = strtolower(pathinfo($sign_img, PATHINFO_EXTENSION));

                                                                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                                                ?>
                                                                        <img src="<?= $uploadPath . $sign_img ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:50px; height:40px;">
                                                                    <?php
                                                                    } elseif ($ext === 'pdf') {
                                                                    ?>
                                                                        <iframe src="<?= $uploadPath . $sign_img ?>"
                                                                            style="width:50px; height:40px;"></iframe>
                                                                        <a href="<?= $uploadPath . $sign_img ?>" target="_blank">
                                                                            view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                <?php
                                                                    }
                                                                }
                                                                ?>
                                                                <br>
                                                                <?= htmlspecialchars($row['filer_name']) ?>
                                                            </td>


                                                        </tr>
                                                    </table>
                                                    <form method="POST">

                                                        <?php if ($status_new !== 'Final' && $awc_code_new !== $row['awc_code']) { ?>
                                                            <div class="text-left">
                                                                <a class="btn btn-primary" href="aww_step3.php">
                                                                    <i class="fa fa-arrow-left" aria-hidden="true"></i> Edit Form
                                                                </a>
                                                            </div>

                                                            <div class="text-center">
                                                                <?php
                                                                $dob = new DateTime($row['dob']);        // yyyy-mm-dd
                                                                $asOnDate = new DateTime('2025-07-01');

                                                                $diff = $dob->diff($asOnDate);

                                                                $varsh = $diff->y; // years
                                                                $maah  = $diff->m;
                                                                $din   = $diff->d;

                                                                $doj = $row['doj'];

                                                                $educationValid =
                                                                    !empty($row2['high_board']) &&
                                                                    !empty($row2['high_year']) &&
                                                                    !empty($row2['high_div']) &&
                                                                    !empty($row2['high_marks']) &&
                                                                    !empty($row2['high_tot']) &&
                                                                    !empty($row2['high_per']) &&

                                                                    !empty($row2['int_board']) &&
                                                                    !empty($row2['int_year']) &&
                                                                    !empty($row2['int_div']) &&
                                                                    !empty($row2['int_marks']) &&
                                                                    !empty($row2['int_tot']) &&
                                                                    !empty($row2['int_per']) &&

                                                                    !empty($row2['grad_board']) &&
                                                                    !empty($row2['grad_year']) &&
                                                                    !empty($row2['grad_div']) &&
                                                                    !empty($row2['grad_marks']) &&
                                                                    !empty($row2['grad_tot']) &&
                                                                    !empty($row2['grad_per']);

                                                                $ageValid =
                                                                    ($varsh > 30 && $varsh < 60); // 59y 11m 30d ✔️

                                                                $dojValid =
                                                                    ($doj <= '2015-07-01');

                                                                if ($educationValid && $dojValid && $ageValid && $row3['is_sup']=='Yes') {
                                                                ?>
                                                                    <button
                                                                        type="button"
                                                                        class="btn btn-primary"
                                                                        id="finalSubmitBtn"
                                                                        name="final_submit"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#finalModal">
                                                                        Click here to Final Submit
                                                                    </button>
                                                                <?php } else { ?>

                                                                    <span id="finalSubmitBtn" class="text-danger">आपके द्वारा भरे गए विवरण एवं दस्तावेजों के अनुसार आप सुपरवाइजर पद पर चयन हेतु अर्ह नहीं है।</span>
                                                                <?php } ?>

                                                                <div id="finalMsg" style="display:none; color:red; font-weight:bold; margin-top:8px;">
                                                                    ⚠ अंतिम रूप से सबमिट करने से पहले सभी अनिवार्य विवरण एवं दस्तावेज़ भरना आवश्यक है।
                                                                </div>
                                                            </div>
                                                            <script>
                                                                if (document.querySelector('.blink')) {
                                                                    document.getElementById('finalSubmitBtn').style.display = 'none';
                                                                    document.getElementById('finalMsg').style.display = 'block';
                                                                }
                                                            </script>

                                                        <?php } else if (($status_new == 'Final') && $awc_code_new == $row['awc_code']) { ?>
                                                            <div class="text-end">
                                                                <button onclick="window.print()" class="btn btn-primary">
                                                                    <i class="fa fa-print" aria-hidden="true"></i> Print Preview
                                                                </button>
                                                            </div>
                                                        <?php } else if (($status_new == 'Request') && $awc_code_new == $row['awc_code']) { ?>
                                                            <div class="text-left">
                                                                <a class="btn btn-primary" href="aww_step3.php">
                                                                    <i class="fa fa-arrow-left" aria-hidden="true"></i> Edit Form
                                                                </a>
                                                            </div>

                                                            <div class="text-center">
                                                                <?php
                                                                $dob = new DateTime($row['dob']);        // yyyy-mm-dd
                                                                $asOnDate = new DateTime('2025-07-01');

                                                                $diff = $dob->diff($asOnDate);

                                                                $varsh = $diff->y; // years
                                                                $maah  = $diff->m;
                                                                $din   = $diff->d;

                                                                $doj = $row['doj'];

                                                                $educationValid =
                                                                    !empty($row2['high_board']) &&
                                                                    !empty($row2['high_year']) &&
                                                                    !empty($row2['high_div']) &&
                                                                    !empty($row2['high_marks']) &&
                                                                    !empty($row2['high_tot']) &&
                                                                    !empty($row2['high_per']) &&

                                                                    !empty($row2['int_board']) &&
                                                                    !empty($row2['int_year']) &&
                                                                    !empty($row2['int_div']) &&
                                                                    !empty($row2['int_marks']) &&
                                                                    !empty($row2['int_tot']) &&
                                                                    !empty($row2['int_per']) &&

                                                                    !empty($row2['grad_board']) &&
                                                                    !empty($row2['grad_year']) &&
                                                                    !empty($row2['grad_div']) &&
                                                                    !empty($row2['grad_marks']) &&
                                                                    !empty($row2['grad_tot']) &&
                                                                    !empty($row2['grad_per']);

                                                                $ageValid =
                                                                    ($varsh > 30 && $varsh < 60); // 59y 11m 30d ✔️

                                                                $dojValid =
                                                                    ($doj <= '2015-07-01');

                                                                if ($educationValid && $dojValid && $ageValid && $row3['is_sup']=='Yes') {
                                                                ?>
                                                                    <button type="button" class="btn btn-primary" id="finalSubmitBtn" name="final_update" data-bs-toggle="modal" data-bs-target="#finalupdateModal">
                                                                        Click here to Final Submit
                                                                    </button>
                                                                <?php } else { ?>
                                                                    <span id="finalSubmitBtn" class="text-danger">आपके द्वारा भरे गए विवरण एवं दस्तावेजों के अनुसार आप सुपरवाइजर पद पर चयन हेतु अर्ह नहीं है।</span>
                                                                <?php } ?>
                                                                <div id="finalupdateMsg" style="display:none; color:red; font-weight:bold; margin-top:8px;">
                                                                    ⚠ अंतिम रूप से सबमिट करने से पहले सभी अनिवार्य विवरण एवं दस्तावेज़ भरना आवश्यक है।
                                                                </div>
                                                            </div>
                                                            <script>
                                                                if (document.querySelector('.blink')) {
                                                                    document.getElementById('finalSubmitBtn').style.display = 'none';
                                                                    document.getElementById('finalupdateMsg').style.display = 'block';
                                                                }
                                                            </script>

                                                        <?php } ?>
                                                    </form>
                                                </div>
                                            </div>
                                        </div> <!-- end col -->
                                        <div class="col-md-1"></div>

                                    </div>

                                    <!-- confirmation modal -->
                                    <div class="modal fade" id="finalModal" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <form method="POST" class="text-center">
                                                    <input type="hidden" value="<?php echo $row['form_id'] ?>" name="form_id">
                                                    <input type="hidden" value="<?php echo $row['adhar_no'] ?>" name="adhar_no">
                                                    <input type="hidden" value="<?php echo $row['filer_name'] ?>" name="filer_name">
                                                    <input type="hidden" value="<?php echo $row['fath_name'] ?>" name="fath_name">
                                                    <input type="hidden" value="<?php echo $row['husb_name'] ?>" name="husb_name">
                                                    <input type="hidden" value="<?php echo $row['filer_mob'] ?>" name="filer_mob">
                                                    <input type="hidden" value="<?php echo $row['awc_name'] ?>" name="awc_name">
                                                    <input type="hidden" value="<?php echo $row['awc_code'] ?>" name="awc_code">
                                                    <input type="hidden" value="<?php echo $row['dob'] ?>" name="dob">
                                                    <input type="hidden" value="<?php echo $row['doj'] ?>" name="doj">
                                                    <input type="hidden" value="<?php echo $row['district'] ?>" name="district">
                                                    <input type="hidden" value="<?php echo $row['project_name'] ?>" name="project_name">
                                                    <input type="hidden" value="<?php echo $row['sector'] ?>" name="sector">
                                                    <div class="modal-body">
                                                        <p style="font-weight:bold;">
                                                            एक बार अन्तिम रूप से जमा करने के बाद आवेदन में किसी प्रकार का संशोधन नहीं किया जा सकता है । क्या आप आवेदन को अंतिम रूप से जमा करना चाहते हैं?
                                                        </p>
                                                    </div>
                                                    <div class="modal-footer justify-content-center">
                                                        <button type="submit" name="final_submit" class="btn btn-success">
                                                            हाँ, अंतिम रूप से जमा करें
                                                        </button>

                                                        <button type="button"
                                                            class="btn btn-danger"
                                                            data-bs-dismiss="modal">
                                                            नहीं, आवेदन पुनः देखें
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Update confirmation modal -->
                                    <div class="modal fade" id="finalupdateModal" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <form method="POST" class="text-center">
                                                    <input type="hidden" value="<?php echo $row['form_id'] ?>" name="form_id">
                                                    <input type="hidden" value="<?php echo $row['adhar_no'] ?>" name="adhar_no">
                                                    <input type="hidden" value="<?php echo $row['awc_code'] ?>" name="awc_code">
                                                    <div class="modal-body">
                                                        <p style="font-weight:bold;">
                                                            एक बार अन्तिम रूप से जमा करने के बाद आवेदन में किसी प्रकार का संशोधन नहीं किया जा सकता है । क्या आप आवेदन को अंतिम रूप से जमा करना चाहते हैं?
                                                        </p>
                                                    </div>
                                                    <div class="modal-footer justify-content-center">
                                                        <button type="submit" name="final_update" class="btn btn-success">
                                                            हाँ, अंतिम रूप से जमा करें
                                                        </button>

                                                        <button type="button"
                                                            class="btn btn-danger"
                                                            data-bs-dismiss="modal">
                                                            नहीं, आवेदन पुनः देखें
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                    <?php
                                }
                            }
                        }
                    }
                    ?>
                    <!-- profile contant section -->

                    <!-- end user profile section -->
                </div>
            </div>
        </div>
    </div>



    <?php
    if (isset($_POST['final_update'])) {

        $user_ip = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        $form_id = $_POST['form_id'];
        $adhar_no = $_POST['adhar_no'];
        $awc_code = $_POST['awc_code'];

        $sql1 = "update aww_final_step set status='Final', updated_on='$date' where form_id='$form_id' and awc_code='$awc_code' and adhar_no='$adhar_no'";
        $sql3 = "update aww_request_log set status='Completed', updated_on='$date' where form_id='$form_id' and awc_code='$awc_code' and adhar_no='$adhar_no'";
        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$new_form_id', 'Final Submit Upadte', 'Center', '$user_ip', '$date')";

        if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2) && mysqli_query($con, $sql3)) {
            echo "<script>
    Swal.fire({
        title: 'Your Form Final Submitted Successfully',
        icon: 'success',
        timer: 5000
    }).then((result) => {
        if (result.isConfirmed) {
            window.open('index.php', '_self');
        }
    });
</script>";
        } else {
            echo "<script>
    Swal.fire({
        title: 'Something went wrong',
        text: 'Error: 527',
        icon: 'error'
    }).then((result) => {
        if (result.isConfirmed) {
            window.open('aww_preview_final.php', '_self');
        }
    });
</script>";
        }
    }


    if (isset($_POST['final_submit'])) {

        $user_ip = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        $form_id = $_POST['form_id'];
        $adhar_no = $_POST['adhar_no'];
        $filer_name = $_POST['filer_name'];
        $fath_name = $_POST['fath_name'];
        $husb_name = $_POST['husb_name'];
        $filer_mob = $_POST['filer_mob'];
        $awc_name = $_POST['awc_name'];
        $awc_code = $_POST['awc_code'];
        $dob = $_POST['dob'];
        $doj = $_POST['doj'];
        $district = $_POST['district'];
        $project_name = $_POST['project_name'];
        $sector = $_POST['sector'];

        // 🔴 Prevent double final submission
        $check_sql = "SELECT id FROM aww_final_step WHERE form_id = '$form_id' LIMIT 1";
        $check_res = mysqli_query($con, $check_sql);

        if (mysqli_num_rows($check_res) > 0) {
            echo "<script>
        Swal.fire({
            title: 'Form Already Final Submitted',
            text: 'इस आवेदन को पहले ही Final Submit किया जा चुका है।',
            icon: 'warning'
        }).then(() => {
            window.open('aww_preview_final.php', '_self');
        });
    </script>";
            exit;
        }

        $sql_last = " SELECT new_form_id FROM aww_final_step ORDER BY id DESC LIMIT 1 ";
        $result_last = mysqli_query($con, $sql_last);
        if ($row_last = mysqli_fetch_assoc($result_last)) {

            // Extract last 5-digit number
            $last_form_id = $row_last['new_form_id'];
            $last_number  = (int) substr($last_form_id, -5);

            $next_number = $last_number + 1;
        } else {
            $next_number = 1; // first entry for this AWC
        }
        $formatted_id = str_pad($next_number, 5, '0', STR_PAD_LEFT);
        $new_form_id = 'SUP/2025-26/' . $awc_code . '/' . $formatted_id;


        $sql1 = "INSERT INTO aww_final_step ( id, new_form_id, form_id, adhar_no, filer_name, fath_name, husb_name, filer_mob, awc_name, awc_code, dob, doj, district, project_name, sector, status, added_on) VALUES(NULL, '$new_form_id', '$form_id', '$adhar_no', '$filer_name', '$fath_name', '$husb_name', '$filer_mob', '$awc_name', '$awc_code', '$dob', '$doj', '$district', '$project_name', '$sector', 'Final', '$date')";

        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$new_form_id', 'Final Submit', 'Center', '$user_ip', '$date')";
        $sql3 = "update aww_step3 set status='Final', updated_on= '$date' where form_id='$form_id'";


        if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2) && mysqli_query($con, $sql3)) {
            echo "<script>
    Swal.fire({
        title: 'Your Form Final Submitted Successfully',
        icon: 'success',
        timer: 5000
    }).then((result) => {
        if (result.isConfirmed) {
            window.open('index.php', '_self');
        }
    });
</script>";
        } else {
            echo "<script>
    Swal.fire({
        title: 'Something went wrong',
        text: 'Error: 527',
        icon: 'error'
    }).then((result) => {
        if (result.isConfirmed) {
            window.open('aww_preview_final.php', '_self');
        }
    });
</script>";
        }
    }
    ?>

    <?php include 'bottom_links.php'; ?>
</body>

</html>