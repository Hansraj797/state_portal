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
                                                                    <?php echo $new_form_id; ?> <span class="text-success">(Final Submitted)</span>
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
                                                                $ext = pathinfo($pp_img, PATHINFO_EXTENSION);
                                                                if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                ?>
                                                                    <img src="../assets/aww_doc/<?php echo $row3['pp_img']; ?>"
                                                                        class="img-responsive img-thumbnail"
                                                                        style="width:100px; height:120px;">
                                                                <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                    <iframe src=" ../assets/aww_doc/<?php echo $pp_img; ?>" style="width:100px; height:120px;"></iframe>
                                                                    <a href="../assets/aww_doc/<?php echo $pp_img; ?>"
                                                                        target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                    </a>
                                                                <?php } ?>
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
                                                                <td><?php
                                                                    $fifth_img = $row3['fifth_img'];
                                                                    $ext = pathinfo($fifth_img, PATHINFO_EXTENSION);
                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                    ?>
                                                                        <img src="../assets/aww_doc/<?php echo $row3['fifth_img']; ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:50px; height:50px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <iframe src=" ../assets/aww_doc/<?php echo $fifth_img; ?>" style="width:50px; height:50px;"></iframe>
                                                                        <a href="../assets/aww_doc/<?php echo $fifth_img; ?>"
                                                                            target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                    <?php } ?>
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
                                                                    $ext = pathinfo($eight_img, PATHINFO_EXTENSION);
                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                    ?>
                                                                        <img src="../assets/aww_doc/<?php echo $row3['eight_img']; ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:50px; height:50px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <iframe src=" ../assets/aww_doc/<?php echo $eight_img; ?>" style="width:50px; height:50px;"></iframe>
                                                                        <a href="../assets/aww_doc/<?php echo $eight_img; ?>"
                                                                            target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                    <?php } ?>
                                                                </td>
                                                            </tr>
                                                        <?php } ?>
                                                        <?php
                                                        if (
                                                            $row2['high_per'] != NULL &&
                                                            $row2['high_per'] != '' &&
                                                            $row2['high_per'] > 0
                                                        ) {
                                                        ?>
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
                                                                    $ext = pathinfo($ten_img, PATHINFO_EXTENSION);
                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                    ?>
                                                                        <img src="../assets/aww_doc/<?php echo $row3['ten_img']; ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:50px; height:50px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <iframe src=" ../assets/aww_doc/<?php echo $ten_img; ?>" style="width:50px; height:50px;"></iframe>
                                                                        <a href="../assets/aww_doc/<?php echo $ten_img; ?>"
                                                                            target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                    <?php } ?>
                                                                </td>
                                                                </td>
                                                            </tr>
                                                        <?php } ?>

                                                        <?php
                                                        if (
                                                            $row2['int_per'] != NULL &&
                                                            $row2['int_per'] != '' &&
                                                            $row2['int_per'] > 0
                                                        ) {
                                                        ?>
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
                                                                    $ext = pathinfo($twel_img, PATHINFO_EXTENSION);
                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                    ?>
                                                                        <img src="../assets/aww_doc/<?php echo $row3['twel_img']; ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:50px; height:50px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <iframe src=" ../assets/aww_doc/<?php echo $twel_img; ?>" style="width:50px; height:50px;"></iframe>
                                                                        <a href="../assets/aww_doc/<?php echo $twel_img; ?>"
                                                                            target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                    <?php } ?>
                                                                </td>
                                                            </tr>
                                                        <?php } ?>

                                                        <?php
                                                        if (
                                                            $row2['grad_per'] != NULL &&
                                                            $row2['grad_per'] != '' &&
                                                            $row2['grad_per'] > 0
                                                        ) {
                                                        ?>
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
                                                                    $ext = pathinfo($grad_img, PATHINFO_EXTENSION);
                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                    ?>
                                                                        <img src="../assets/aww_doc/<?php echo $row3['grad_img']; ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:50px; height:50px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <iframe src=" ../assets/aww_doc/<?php echo $grad_img; ?>" style="width:50px; height:50px;"></iframe>
                                                                        <a href="../assets/aww_doc/<?php echo $grad_img; ?>"
                                                                            target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                    <?php } ?>
                                                                </td>
                                                            </tr>
                                                        <?php } ?>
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
                                                                    $ext = pathinfo($pgrad_img, PATHINFO_EXTENSION);
                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                    ?>
                                                                        <img src="../assets/aww_doc/<?php echo $row3['pgrad_img']; ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:50px; height:50px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <iframe src=" ../assets/aww_doc/<?php echo $pgrad_img; ?>" style="width:50px; height:50px;"></iframe>
                                                                        <a href="../assets/aww_doc/<?php echo $pgrad_img; ?>"
                                                                            target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                    <?php } ?>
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
                                                                    $ext = pathinfo($other_img, PATHINFO_EXTENSION);
                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                    ?>
                                                                        <img src="../assets/aww_doc/<?php echo $row1['other_img']; ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:50px; height:50px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <iframe src=" ../assets/aww_doc/<?php echo $other_img; ?>" style="width:50px; height:50px;"></iframe>
                                                                        <a href="../assets/aww_doc/<?php echo $other_img; ?>"
                                                                            target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                    <?php } ?>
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
                                                                <?php if (!empty($row3['niwas_img'])) {
                                                                    $niwas_img = $row3['niwas_img'];
                                                                    $ext = pathinfo($niwas_img, PATHINFO_EXTENSION);
                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {    ?>
                                                                        <img src="../assets/aww_doc/<?php echo $row3['niwas_img']; ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:100px; height:100px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <iframe src=" ../assets/aww_doc/<?php echo $niwas_img; ?>" style="width:100px; height:100px;"></iframe>
                                                                        <a href="../assets/aww_doc/<?php echo $niwas_img; ?>"
                                                                            target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                    <?php }
                                                                } else { ?>
                                                                    <span style="color:black;"> Not Applicable</span>
                                                                <?php } ?>
                                                            </td>

                                                            <td>योगदान आख्या</td>
                                                            <td>
                                                                <?php if (!empty($row3['join_img'])) {
                                                                    $join_img = $row3['join_img'];
                                                                    $ext = pathinfo($join_img, PATHINFO_EXTENSION);
                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {    ?>
                                                                        <img src="../assets/aww_doc/<?php echo $row3['join_img']; ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:100px; height:100px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <iframe src=" ../assets/aww_doc/<?php echo $join_img; ?>" style="width:100px; height:100px;"></iframe>
                                                                        <a href="../assets/aww_doc/<?php echo $join_img; ?>"
                                                                            target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                    <?php }
                                                                } else { ?>
                                                                    <span style="color:black;"> Not Applicable</span>
                                                                <?php } ?>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td>नियुक्ति पत्र </td>
                                                            <td>
                                                                <?php if (!empty($row3['appoint_img'])) {
                                                                    $appoint_img = $row3['appoint_img'];
                                                                    $ext = pathinfo($appoint_img, PATHINFO_EXTENSION);
                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {    ?>
                                                                        <img src="../assets/aww_doc/<?php echo $row3['appoint_img']; ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:100px; height:100px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <iframe src=" ../assets/aww_doc/<?php echo $appoint_img; ?>" style="width:100px; height:100px;"></iframe>
                                                                        <a href="../assets/aww_doc/<?php echo $appoint_img; ?>"
                                                                            target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                    <?php }
                                                                } else { ?>
                                                                    <span style="color:black;"> Not Applicable</span>
                                                                <?php } ?>
                                                            </td>


                                                            <td>राज्य स्तरीय पुरस्कार</td>
                                                            <td>
                                                                <?php if (!empty($row3['state_award_img'])) {
                                                                    $state_award_img = $row3['state_award_img'];
                                                                    $ext = pathinfo($state_award_img, PATHINFO_EXTENSION);
                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {    ?>
                                                                        <img src="../assets/aww_doc/<?php echo $row3['state_award_img']; ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:100px; height:100px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <iframe src=" ../assets/aww_doc/<?php echo $state_award_img; ?>" style="width:100px; height:100px;"></iframe>
                                                                        <a href="../assets/aww_doc/<?php echo $state_award_img; ?>"
                                                                            target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                    <?php }
                                                                } else { ?>
                                                                    <span style="color:black;"> Not Applicable</span>
                                                                <?php } ?>
                                                            </td>
                                                        </tr>

                                                        <tr>


                                                            <td>राष्ट्रीय पुरस्कार</td>
                                                            <td>
                                                                <?php if (!empty($row3['national_award_img'])) {
                                                                    $national_award_img = $row3['national_award_img'];
                                                                    $ext = pathinfo($national_award_img, PATHINFO_EXTENSION);
                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {    ?>
                                                                        <img src="../assets/aww_doc/<?php echo $row3['national_award_img']; ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:100px; height:100px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <iframe src=" ../assets/aww_doc/<?php echo $national_award_img; ?>" style="width:100px; height:100px;"></iframe>
                                                                        <a href="../assets/aww_doc/<?php echo $national_award_img; ?>"
                                                                            target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                    <?php }
                                                                } else { ?>
                                                                    <span style="color:black;"> Not Applicable</span>
                                                                <?php } ?>
                                                            </td>
                                                            <td>दिव्यांग प्रमाणपत्र</td>
                                                            <td>
                                                                <?php if (!empty($row3['divyang_img'])) {
                                                                    $divyang_img = $row3['divyang_img'];
                                                                    $ext = pathinfo($divyang_img, PATHINFO_EXTENSION);
                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {    ?>
                                                                        <img src="../assets/aww_doc/<?php echo $row3['divyang_img']; ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:100px; height:100px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <iframe src=" ../assets/aww_doc/<?php echo $divyang_img; ?>" style="width:100px; height:100px;"></iframe>
                                                                        <a href="../assets/aww_doc/<?php echo $divyang_img; ?>"
                                                                            target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                    <?php }
                                                                } else { ?>
                                                                    <span style="color:black;"> Not Applicable</span>
                                                                <?php } ?>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td>स्वतंत्रता संग्राम सेनानी प्रमाणपत्र</td>
                                                            <td>
                                                                <?php if (!empty($row3['senani_img'])) {
                                                                    $senani_img = $row3['senani_img'];
                                                                    $ext = pathinfo($senani_img, PATHINFO_EXTENSION);
                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {    ?>
                                                                        <img src="../assets/aww_doc/<?php echo $row3['senani_img']; ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:100px; height:100px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <iframe src=" ../assets/aww_doc/<?php echo $senani_img; ?>" style="width:100px; height:100px;"></iframe>
                                                                        <a href="../assets/aww_doc/<?php echo $senani_img; ?>"
                                                                            target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                    <?php }
                                                                } else { ?>
                                                                    <span style="color:black;"> Not Applicable</span>
                                                                <?php } ?>
                                                            </td>
                                                            <td>उत्तराखंड आंदोलनकारी प्रमाणपत्र</td>
                                                            <td>
                                                                <?php if (!empty($row3['andolan_img'])) {
                                                                    $andolan_img = $row3['andolan_img'];
                                                                    $ext = pathinfo($andolan_img, PATHINFO_EXTENSION);
                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {    ?>
                                                                        <img src="../assets/aww_doc/<?php echo $row3['andolan_img']; ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:100px; height:100px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <iframe src=" ../assets/aww_doc/<?php echo $andolan_img; ?>" style="width:100px; height:100px;"></iframe>
                                                                        <a href="../assets/aww_doc/<?php echo $andolan_img; ?>"
                                                                            target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                    <?php }
                                                                } else { ?>
                                                                    <span style="color:black;"> Not Applicable</span>
                                                                <?php } ?>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td>EWS प्रमाण पत्र</td>
                                                            <td>
                                                                <?php if (!empty($row3['ews_img'])) {
                                                                    $ews_img = $row3['ews_img'];
                                                                    $ext = pathinfo($ews_img, PATHINFO_EXTENSION);
                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {    ?>
                                                                        <img src="../assets/aww_doc/<?php echo $row3['ews_img']; ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:100px; height:100px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <iframe src=" ../assets/aww_doc/<?php echo $ews_img; ?>" style="width:100px; height:100px;"></iframe>
                                                                        <a href="../assets/aww_doc/<?php echo $ews_img; ?>"
                                                                            target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                    <?php }
                                                                } else { ?>
                                                                    <span style="color:black;"> Not Applicable</span>
                                                                <?php } ?>
                                                            </td>

                                                            <td>जाति प्रमाणपत्र</td>
                                                            <td>
                                                                <?php if (!empty($row3['caste_img'])) {
                                                                    $caste_img = $row3['caste_img'];
                                                                    $ext = pathinfo($caste_img, PATHINFO_EXTENSION);
                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {    ?>
                                                                        <img src="../assets/aww_doc/<?php echo $row3['caste_img']; ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:100px; height:100px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <iframe src=" ../assets/aww_doc/<?php echo $caste_img; ?>" style="width:100px; height:100px;"></iframe>
                                                                        <a href="../assets/aww_doc/<?php echo $caste_img; ?>"
                                                                            target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                    <?php }
                                                                } else { ?>
                                                                    <span style="color:black;"> Not Applicable</span>
                                                                <?php } ?>
                                                            </td>

                                                            <td style="display:none;">अनुभव प्रमाण पत्र</td>
                                                            <td style="display:none;">
                                                                <?php if (!empty($row3['workexp_img'])) {
                                                                    $workexp_img = $row3['workexp_img'];
                                                                    $ext = pathinfo($workexp_img, PATHINFO_EXTENSION);
                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {    ?>
                                                                        <img src="../assets/aww_doc/<?php echo $row3['workexp_img']; ?>"
                                                                            class="img-responsive img-thumbnail"
                                                                            style="width:100px; height:100px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <iframe src=" ../assets/aww_doc/<?php echo $workexp_img; ?>" style="width:100px; height:100px;"></iframe>
                                                                        <a href="../assets/aww_doc/<?php echo $workexp_img; ?>"
                                                                            target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                        </a>
                                                                    <?php }
                                                                } else { ?>
                                                                    <span style="color:black;"> Not Applicable</span>
                                                                <?php } ?>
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
                                                            if (!empty($row3['ghoshna_img'])) {
                                                                $ghoshna_img = $row3['ghoshna_img'];
                                                                $ext = strtolower(pathinfo($ghoshna_img, PATHINFO_EXTENSION));

                                                                if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                                            ?>
                                                                    <img src="../assets/aww_doc/<?php echo $ghoshna_img; ?>"
                                                                        class="img-thumbnail"
                                                                        style="width:50px; height:40px;">
                                                                <?php
                                                                } elseif ($ext === 'pdf') {
                                                                ?>
                                                                    <iframe src="../assets/aww_doc/<?php echo $ghoshna_img; ?>"
                                                                        style="width:50px; height:40px; border:1px solid #ccc;"></iframe>
                                                                    <a href="../assets/aww_doc/<?php echo $ghoshna_img; ?>"
                                                                        target="_blank" style="margin-left:5px;">
                                                                        view <i class="fa fa-expand"></i>
                                                                    </a>
                                                            <?php
                                                                }
                                                            } else {
                                                                echo '<span class="blink">! Not Filled</span>';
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
                                                                $ext = pathinfo($sign_img, PATHINFO_EXTENSION);
                                                                if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                ?>
                                                                    <img src="../assets/aww_doc/<?php echo $row3['sign_img']; ?>"
                                                                        class="img-responsive img-thumbnail"
                                                                        style="width:50px; height:40px;">
                                                                <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                    <iframe src=" ../assets/aww_doc/<?php echo $sign_img; ?>" style="width:50px; height:40px;"></iframe>
                                                                    <a href="../assets/aww_doc/<?php echo $sign_img; ?>"
                                                                        target="_blank">view <i class="fa fa-expand" aria-hidden="true"></i>
                                                                    </a>
                                                                <?php } ?>
                                                                <br>
                                                                <?php echo $row['filer_name']; ?>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div> <!-- end col -->
                                        <div class="col-md-1"></div>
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

    <?php include 'bottom_links.php'; ?>
</body>

</html>