<!doctype html>
<html lang="en">

<?php require 'head.php'; ?>
<style>
    .blink {
        font-weight: bold;
        animation: blinker 1s linear infinite;
    }

    @keyframes blinker {
        50% {
            opacity: 0;
        }
    }
</style>
<?php
$sdname = $_SESSION['district'];
$awc_code = $_SESSION['awc_code'];
$db_use = $_SESSION['db_use'];

// $form_id_aww = '';
// $aww_name = '';
// $aww_dob = '';
// $aww_doj = '';

// $sqler = "SELECT * FROM aww_step1 WHERE awc_code='$awc_code' AND status!='Hide'";
// $resulter = mysqli_query($con, $sqler) or die("Error: database not connected 2");

// while ($rower = mysqli_fetch_assoc($resulter)) {
//     $aww_id = $rower['id'];
//     $_SESSION['aww_name'] = $aww_name = $rower['filer_name'];
//     $_SESSION['aww_mob'] = $aww_mob = $rower['filer_mob'];
//     $aww_adh = $rower['adhar_no'];
//     $aww_dob = $rower['dob'];
//     $aww_doj = $rower['doj'];
//     $form_id_aww = $rower['form_id'];
// }

// // Step 1: Get the relevant data for this AWW
// $sqler = "SELECT s1.form_id, s1.doj, 
//                  s2.high_per, s2.int_per, s2.grad_per, s2.pgrad_per,
//                  s4.sociology, s4.state_award, s4.national_award
//           FROM aww_step1 AS s1
//           LEFT JOIN aww_step2 AS s2 ON s2.form_id = s1.form_id
//           LEFT JOIN aww_step1_other AS s4 ON s4.form_id = s1.form_id
//           WHERE s1.form_id='$form_id_aww' AND s1.status!='Hide'";

// $resulter = mysqli_query($con, $sqler) or die("Error: database not connected");

// $merit_points = 0;

// if ($rower = mysqli_fetch_assoc($resulter)) {
//     $aww_doj = $rower['doj'];

//     // Function to calculate points for each percentage
//     function calc_points($per, $high_threshold = 60, $mid_threshold = 45)
//     {
//         $per = floatval($per);
//         if ($per >= $high_threshold) return 3;
//         if ($per >= $mid_threshold) return 2;
//         if ($per > 0) return 1;
//         return 0;
//     }

//     $merit_points = 0;
//     $merit_points += calc_points($rower['high_per']);
//     $merit_points += calc_points($rower['int_per']);
//     $merit_points += calc_points($rower['grad_per'], 60, 48);  // Grad threshold is slightly different
//     $merit_points += calc_points($rower['pgrad_per'], 60, 48); // PG threshold

//     // Other awards
//     $merit_points += ($rower['sociology'] === 'Yes') ? 1 : 0;
//     $merit_points += ($rower['state_award'] === 'Yes') ? 4 : 0;
//     $merit_points += ($rower['national_award'] === 'Yes') ? 6 : 0;

//     // Years of service after 10 years (using DOJ)
//     $doj_years = (new DateTime($aww_doj))->diff(new DateTime('2025-07-01'))->y;
//     $merit_points += max($doj_years - 10, 0);
// }

// Now $merit_points has the calculated value


$form_id_awh = '';
$awh_name = '';
$awh_dob = '';
$awh_doj = '';
$status_awh = '';

$sqli = "SELECT * FROM awh_step1 WHERE awc_code='$awc_code' AND status!='Hide'";
$resulti = mysqli_query($con, $sqli) or die("Error: database not connected 122");

while ($rowi = mysqli_fetch_assoc($resulti)) {
    $awh_id = $rowi['id'];
    $_SESSION['awh_name'] = $awh_name = $rowi['filer_name'];
    $_SESSION['awh_mob'] = $awh_mob = $rowi['filer_mob'];
    $awh_adh = $rowi['adhar_no'];
    $awh_dob = $rowi['dob'];
    $awh_doj = $rowi['doj'];
    $form_id_awh = $rowi['form_id'];

    $sqli1 = "SELECT * FROM awh_step3 WHERE form_id='$form_id_awh'";
    $resulti1 = mysqli_query($con, $sqli1) or die("Error: database not connected 122");

    while ($rowi1 = mysqli_fetch_assoc($resulti1)) {
        if ($rowi['work_type'] == 'AWH') {
            $status_awh = $rowi1['status'];
        }
    }
    $sqli123 = "SELECT * FROM awh_step1_other WHERE form_id='$form_id_awh'";
    $resulti123 = mysqli_query($con, $sqli123) or die("Error: database not connected 122");

    while ($rowi123 = mysqli_fetch_assoc($resulti123)) {
        $status_awh_other = $rowi123['status'];
    }
}
?>

<body data-sidebar="colored">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>

        <!-- ========== Left Sidebar Start ========== -->
        <?php require 'sidebar.php';
        ?>

        <!-- Left Sidebar End -->

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-12 col-md-12 m-3">
                            <h5 style="text-align:center;"> District : <?php echo $_SESSION['district_new']; ?> ||
                                Project : <?php echo $_SESSION['project_code']; ?> || Sector :
                                <?php echo $_SESSION['sector']; ?> || Center :
                                <?= $_SESSION['awc'] . ' (' . $_SESSION['awc_code'] . ')' ?>
                            </h5>
                        </div>
                    </div>
                    <div class="row">
                        <?php

                        $sqler = "SELECT * FROM aww_step1 WHERE awc_code='$awc_code' AND status!='Hide'";
                        $resulter = mysqli_query($con, $sqler) or die("Error: database not connected 2");
                        while ($rower = mysqli_fetch_assoc($resulter)) {
                            $form_id = $rower['form_id'];



                            $sql = "
                                    SELECT t1.form_id, t1.awc_name, t1.awc_code, t1.filer_name, t1.filer_mob, t3.is_ews,
                                        t1.adhar_no, t1.dob, t1.doj, t1.caste_cat, t1.project_name, t1.district,
                                        t1.sector, t1.dom_no, t1.status, t2.pgrad_board, t2.pgrad_per, t2.grad_board,
                                        t2.grad_per, t2.int_board, t2.int_per, t2.high_board, t2.high_per,
                                        t2.eighth_board, t2.eighth_per, t2.fifth_board, t2.fifth_per, t2.high_div, t2.int_div, t2.grad_div, t2.pgrad_div,
                                        t3.status AS status3,t3.is_sup AS is_sup, t4.senani, t4.andolan, t4.divyang, t4.sociology,
                                        t4.state_award, t4.national_award, t5.form_id AS final_form_exists, t6.cdpo_ghoshna_img, t6.form_id AS cdpo_verify_list,
                                    /* ===== PERSONAL (STEP 6) ===== */
                                    t6.filer_name        AS filer_name_t6,
                                    t6.dob               AS dob_t6,
                                    t6.doj               AS doj_t6,
                                    t6.aww_caste_cat         AS caste_cat_t6,

                                    /* ===== EDUCATION (STEP 6) ===== */
                                    t6.high_div          AS high_div_t6,
                                    t6.int_div           AS int_div_t6,
                                    t6.grad_div          AS grad_div_t6,
                                    t6.pgrad_div         AS pgrad_div_t6,
                                    
                                    t6.high_per          AS high_per_t6,
                                    t6.int_per           AS int_per_t6,
                                    t6.grad_per          AS grad_per_t6,
                                    t6.pgrad_per         AS pgrad_per_t6,

                                    t6.high_status       AS high_status,
                                    t6.int_status        AS int_status,
                                    t6.grad_status       AS grad_status,
                                    t6.pgrad_status      AS pgrad_status,

                                    /* ===== RESERVATION / SPECIAL (STEP 6) ===== */
                                    t6.aww_divyang           AS divyang_t6,
                                    t6.aww_senani            AS senani_t6,
                                    t6.aww_andolan           AS andolan_t6,
                                    
                                    t6.divyang_status           AS divyang_status,
                                    t6.senani_status            AS senani_status,
                                    t6.andolan_status           AS andolan_status,
                                    t6.aww_state_award       AS state_award_t6,
                                    t6.aww_national_award    AS national_award_t6,
                                    t6.cdpo_sociology         AS cdpo_sociology,
                                    t6.state_award_status         AS state_award_status,
                                    t6.national_award_status         AS national_award_status,
                                    t6.aww_state_award         AS aww_state_award,
                                    t6.aww_national_award         AS aww_national_award,

                                    /* ===== DECLARATION / EWS (STEP 6) ===== */
                                    t6.ews_status             AS ews_status,
                                    t6.aww_is_ews             AS aww_is_ews,
                                    t6.cdpo_ghoshna_img        AS cdpo_ghoshna_img,
                                    t6.final_ghoshna_by_cdpo_img        AS final_ghoshna_by_cdpo_img,
                                    
                                    /* ===== Qual (STEP 7 Other) ===== */
                                    t7.qual             AS qual_t7,
                                    t7.edu              AS edu_t7,
                                    t7.cdpo_div              AS cdpo_div,
                                    t7.cdpo_per              AS cdpo_per,

                                    (
                                        CASE t2.high_div WHEN 'First' THEN 3 WHEN 'Second' THEN 2 WHEN 'Third' THEN 1 ELSE 0 END +
                                        CASE t2.int_div  WHEN 'First' THEN 3 WHEN 'Second' THEN 2 WHEN 'Third' THEN 1 ELSE 0 END +
                                        CASE t2.grad_div WHEN 'First' THEN 3 WHEN 'Second' THEN 2 WHEN 'Third' THEN 1 ELSE 0 END +
                                        CASE t2.pgrad_div WHEN 'First' THEN 3 WHEN 'Second' THEN 2 WHEN 'Third' THEN 1 ELSE 0 END +
                                        IF(t4.sociology='Yes',1,0) +
                                        IF(t4.state_award='Yes',4,0) +
                                        IF(t4.national_award='Yes',6,0) +
                                        GREATEST(TIMESTAMPDIFF(YEAR,t1.doj,'2025-07-01')-10,0)
                                    ) AS merit_point_div,
                                    
                                    (
                                        /* High School */
                                            CASE
                                                WHEN t6.high_status = 'अमान्य' THEN 0
                                                ELSE CASE t6.high_div
                                                        WHEN 'First'  THEN 3
                                                        WHEN 'Second' THEN 2
                                                        WHEN 'Third'  THEN 1
                                                        ELSE 0
                                                    END
                                            END
                                            +
                                        /* Intermediate */
                                            CASE
                                                WHEN t6.int_status = 'अमान्य' THEN 0
                                                ELSE CASE t6.int_div
                                                        WHEN 'First'  THEN 3
                                                        WHEN 'Second' THEN 2
                                                        WHEN 'Third'  THEN 1
                                                        ELSE 0
                                                    END
                                            END
                                            +
                                        /* Graduation */
                                            GREATEST(

                                            /* CDPO Graduation score */
                                            CASE
                                                WHEN t7.qual = 'Graduation'
                                                    AND IFNULL(t7.cdpo_status,'') = 'अमान्य' THEN 0
                                                WHEN t7.qual = 'Graduation' THEN
                                                    CASE t7.cdpo_div
                                                        WHEN 'First'  THEN 3
                                                        WHEN 'Second' THEN 2
                                                        WHEN 'Third'  THEN 1
                                                        ELSE 0
                                                    END
                                                ELSE 0
                                            END,

                                            /* Normal Graduation score */
                                            CASE
                                                WHEN t6.grad_status = 'अमान्य' THEN 0
                                                ELSE CASE t6.grad_div
                                                    WHEN 'First'  THEN 3
                                                    WHEN 'Second' THEN 2
                                                    WHEN 'Third'  THEN 1
                                                    ELSE 0
                                                END
                                            END

                                        )+
                                        /* Post-Graduation */
                                            GREATEST(

                                            /* CDPO Post Graduation score */
                                            CASE
                                                WHEN t7.qual = 'Post Graduation'
                                                    AND IFNULL(t7.cdpo_status,'') = 'अमान्य' THEN 0
                                                WHEN t7.qual = 'Post Graduation' THEN
                                                    CASE t7.cdpo_div
                                                        WHEN 'First'  THEN 3
                                                        WHEN 'Second' THEN 2
                                                        WHEN 'Third'  THEN 1
                                                        ELSE 0
                                                    END
                                                ELSE 0
                                            END,

                                            /* Normal Post Graduation score */
                                            CASE
                                                WHEN t6.pgrad_status = 'अमान्य' THEN 0
                                                ELSE CASE t6.pgrad_div
                                                    WHEN 'First'  THEN 3
                                                    WHEN 'Second' THEN 2
                                                    WHEN 'Third'  THEN 1
                                                    ELSE 0
                                                END
                                            END
                                        )+
                                        IF(t6.cdpo_sociology='Yes',1,0) +
                                        IF(t6.state_award_status = 'अमान्य', 0,
                                            IF(t6.aww_state_award = 'Yes', 4, 0)
                                        )+
                                        IF(t6.national_award_status = 'अमान्य', 0,
                                            IF(t6.aww_national_award = 'Yes', 6, 0)
                                        )+
                                        GREATEST(TIMESTAMPDIFF(YEAR,t6.doj,'2025-07-01')-10,0)
                                    ) AS cdpo_verify_merit_point_div

                                    FROM aww_step1 AS t1
                                    JOIN aww_step3 t3 
                                    ON t3.form_id = t1.form_id 
                                    AND t3.status IN ('Final', 'Step3')
                                    LEFT JOIN aww_step2 AS t2 ON t2.form_id = t1.form_id
                                    LEFT JOIN aww_step1_other AS t4 ON t4.form_id = t1.form_id
                                    LEFT JOIN aww_final_step AS t5 ON t5.form_id = t1.form_id
                                    LEFT JOIN aww_doc_verify AS t6 ON t6.form_id = t1.form_id
                                    LEFT JOIN aww_step2_other AS t7 ON t7.form_id = t1.form_id AND t7.qual IN ('Graduation','Post Graduation')
                                    WHERE t1.status != 'Hide'
                                    AND t1.form_id='$form_id'
                            ";
                            // $aww_name    = '';
                            // $dob  = '';
                            // $doj = '';
                            // $verified_data = [];

                            $result = mysqli_query($con, $sql);
                            while ($row = mysqli_fetch_assoc($result)) {

                                if (!empty($row['cdpo_verify_list'])) {
                                    $aww_name = $row['filer_name_t6'];
                                    $aww_dob  = $row['dob_t6'];
                                    $aww_doj  = $row['doj_t6'];
                                } else {
                                    // fallback to step1 data if step6 not verified
                                    $aww_name = $row['filer_name'];
                                    $aww_dob  = $row['dob'];
                                    $aww_doj  = $row['doj'];
                                }
                        ?>
                                <div class="col-xl-6 col-md-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-md flex-shrink-0">
                                                    <span class="avatar-title bg-subtle-primary text-primary rounded fs-2">
                                                        <i class="ri-user-line" style="font-size:42px;"></i>
                                                    </span>
                                                </div>

                                                <div class="flex-grow-1 overflow-hidden ms-4">
                                                    <p class="text-primary text-truncate font-size-15 mb-2">आंगनवाड़ी कार्यकर्त्री</p>
                                                    <h3 class="fs-4 flex-grow-1 mb-3"><?= htmlspecialchars($aww_name) ?></h3>
                                                    <h3 class="fs-4 flex-grow-1"> <span class="text-primary font-size-16"><small>DOB</small> - <?= $aww_dob ?></span></h3>
                                                    <h3 class="fs-4 flex-grow-1"> <span class="text-primary font-size-16"><small>DOJ</small> - <?= $aww_doj ?></span></h3><br>
                                                    <?php if (!empty($row['cdpo_verify_list'])) { ?>
                                                        <p>
                                                            Merit Points: <?= $row['cdpo_verify_merit_point_div'] ?>
                                                            <!-- यह सत्यापित अंक नहीं हैं बल्कि आपके द्वारा अपलोड की गई जानकारी के अनुसार आंकलित हैं।
                                                            जो बाल विकास परियोजना कार्यालय द्वारा सत्यापन के पश्चात पुष्ट किए जा सकेंगे। -->
                                                        </p>
                                                    <?php } else { ?>
                                                        <p>
                                                            Merit Points: <?= $row['merit_point_div'] ?>
                                                            <!-- आपके द्वारा दर्ज जानकारी के आधार पर आपको प्राप्त अंक सत्यापन हेतु जारी कटऑफ अंक से कम हैं अथवा कटऑफ अंक के समान होने की स्थिति आपकी जन्म तिथि कट ऑफ जन्म तिथि से बाद की है । -->
                                                        </p>
                                                    <?php } ?>
                                                    <a href="aww_objection.php?form_id=<?php echo $form_id; ?>" class="btn btn-primary">मेरिट अंको के सम्बन्ध में आपत्ति दर्ज़ करने के लिए यहाँ क्लिक करें। </a>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive mt-4   ">
                                        <table class="table table-bordered table-striped align-middle text-center">
                                            <thead class="table-primary">
                                                <tr>
                                                    <th>District</th>
                                                    <th>Project</th>
                                                    <th>Sector</th>
                                                    <th>AWC Name</th>
                                                    <th>AWC Code</th>
                                                    <th>AWW's Name</th>
                                                    <th>Mobile no.</th>
                                                    <th>Aadhar no.</th>
                                                    <th>DOB<br><small style="color:blue">(Age as on 1-July-2025)</small></th>
                                                    <th>DOJ</th>
                                                    <th>Service Period<br><small style="color:blue">(as on 1-July-2025)</small></th>

                                                    <th>Caste Category</th>
                                                    <th>EWS Category</th>
                                                    <th>Highest Qualification</th>
                                                    <th>PwD</th>
                                                    <th>Dependent of Freedom Fighter</th>
                                                    <th>Rajya Andolankari/ Dependent</th>
                                                    <th>10th % and Division (points)</th>
                                                    <th>12th % and Division (points)</th>
                                                    <th>Graduation and Division (points)</th>
                                                    <th>Post-Graduation and Division (points)</th>
                                                    <th>Sociology/ Social Work/ Home Science in Graduation</th>
                                                    <th>State Award</th>
                                                    <th>National Award</th>
                                                    <th>Service Period Points</th>
                                                    <th>Score as per Candidate</th>
                                                    <?php
                                                    if (!empty($row['cdpo_verify_list'])) {
                                                    ?>
                                                        <th>Merit Score after CDPO Verification</th>
                                                    <?php } ?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                function getQualification($row)
                                                {
                                                    if (!empty($row['pgrad_div']))
                                                        return "Post Graduate";

                                                    if (!empty($row['grad_div']))
                                                        return "Graduate";

                                                    if (!empty($row['int_div']))
                                                        return "Intermediate";

                                                    if (!empty($row['high_div']))
                                                        return "High School";

                                                    if (!empty($row['eighth_div']))
                                                        return "Eighth";

                                                    if (!empty($row['fifth_div']))
                                                        return "Fifth";

                                                    return "Pending";
                                                }

                                                $qualification = getQualification($row);

                                                // yes or no function 
                                                function showYesNo($original, $verified, $status = '')
                                                {
                                                    // If invalid, force No
                                                    if ($status === 'अमान्य') {
                                                        $verified = 'No';
                                                    }

                                                    // Decide value
                                                    $value = !empty($verified) ? $verified : $original;

                                                    // Highlight mismatch
                                                    if (!empty($verified) && $verified !== $original) {
                                                        return '<span style="color:red;">' . htmlspecialchars($value) . '</span>';
                                                    }

                                                    return htmlspecialchars($value);
                                                }


                                                // education function 

                                                function div_point($div)
                                                {
                                                    return match ($div) {
                                                        'First'  => 3,
                                                        'Second' => 2,
                                                        'Third'  => 1,
                                                        default  => 0,
                                                    };
                                                }

                                                function div_point_old($div)
                                                {
                                                    return match ($div) {
                                                        'First'  => 3,
                                                        'Second' => 2,
                                                        'Third'  => 1,
                                                        default  => 0,
                                                    };
                                                }

                                                $divMap = ['First' => 3, 'Second' => 2, 'Third' => 1];
                                                function divPoint($div, $map)
                                                {
                                                    return $map[$div] ?? 0;
                                                }

                                                function getUsedEducation($normal, $cdpo, $qualMatch)
                                                {
                                                    // If CDPO exists AND gives more points → use CDPO
                                                    if ($qualMatch && $cdpo['pt'] > $normal['pt']) {
                                                        return [$cdpo, $normal];
                                                    }
                                                    // Otherwise normal always wins
                                                    return [$normal, $cdpo];
                                                }
                                                ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($row['district']) ?></td>
                                                    <td><?= htmlspecialchars($row['project_name']) ?></td>
                                                    <td><?= htmlspecialchars($row['sector']) ?></td>
                                                    <td><?= htmlspecialchars($row['awc_name']) ?></td>
                                                    <td><?= htmlspecialchars($row['awc_code']) ?></td>
                                                    <td>
                                                        <?= htmlspecialchars($row['filer_name_t6'] ?: ($row['filer_name'] ?? '')) ?>
                                                    </td>
                                                    <td><?= htmlspecialchars($row['filer_mob']) ?></td>
                                                    <td><?= htmlspecialchars($row['adhar_no']) ?></td>

                                                    <td>
                                                        <?php
                                                        $dob_t6   = $row['dob_t6'] ?? '';
                                                        $dob_main = $row['dob'] ?? '';

                                                        $asOnDate = new DateTime('2025-07-01');

                                                        $final_dob = (!empty($dob_t6) && $dob_t6 != '0000-00-00') ? $dob_t6 : $dob_main;

                                                        $dob = new DateTime($final_dob);
                                                        $ageInterval = $dob->diff($asOnDate);

                                                        $style = (!empty($dob_t6) && $dob_t6 != $dob_main) ? "color:red;" : "";

                                                        echo "<span style='{$style}'>" . htmlspecialchars($final_dob) . "</span><br>";
                                                        echo "<small style='color:green;'>(" .
                                                            $ageInterval->y . " Yr " .
                                                            $ageInterval->m . " Mo " .
                                                            $ageInterval->d . " Dy)</small>";
                                                        ?>
                                                    </td>

                                                    <td>
                                                        <?php
                                                        $doj_t6   = $row['doj_t6'] ?? '';
                                                        $doj_main = $row['doj'] ?? '';

                                                        $useDoj = !empty($doj_t6) ? $doj_t6 : $doj_main;
                                                        $style  = (!empty($doj_t6) && $doj_t6 !== $doj_main) ? "color:red;" : "";

                                                        echo "<span style='$style'>" . htmlspecialchars($useDoj) . "</span>";
                                                        ?>
                                                    </td>

                                                    <td>
                                                        <?php
                                                        $doj_t6   = $row['doj_t6'] ?? '';
                                                        $doj_main = $row['doj'] ?? '';

                                                        $as_on = new DateTime('2025-07-01');

                                                        // Decide which DOJ to use
                                                        $final_doj = (!empty($doj_t6) && $doj_t6 != '0000-00-00') ? $doj_t6 : $doj_main;

                                                        $doj  = new DateTime($final_doj);
                                                        $diff = $doj->diff($as_on);

                                                        // IMPORTANT: keep j_point
                                                        $j_point = $diff->y - 10;

                                                        // Highlight only if changed
                                                        $style = (!empty($doj_t6) && $doj_t6 != $doj_main) ? "color:red;" : "";

                                                        echo "<span style='{$style}'>";
                                                        echo $diff->y . " years " . $diff->m . " months " . $diff->d . " days";
                                                        echo "</span>";
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?= htmlspecialchars($row['caste_cat_t6'] ?: ($row['caste_cat'] ?? '')) ?>
                                                    </td>
                                                    <td><?= showYesNo($row['is_ews'], $row['aww_is_ews'], $row['ews_status']) ?></td>
                                                    <td><?= $qualification ?></td>

                                                    <td><?= showYesNo($row['divyang'], $row['divyang_t6'], $row['divyang_status']) ?></td>

                                                    <td><?= showYesNo($row['senani'], $row['senani_t6'], $row['senani_status']) ?></td>

                                                    <td><?= showYesNo($row['andolan'], $row['andolan_t6'], $row['andolan_status']) ?></td>

                                                    <?php
                                                    // High School
                                                    $high_point = (
                                                        $row['high_status'] === 'अमान्य'
                                                    ) ? 0 : div_point($row['high_div_t6'] ?? '');

                                                    $high_point_old =  div_point_old($row['high_div']);

                                                    // Intermediate
                                                    $int_point = (
                                                        $row['int_status'] === 'अमान्य'
                                                    ) ? 0 : div_point($row['int_div_t6'] ?? '');

                                                    $int_point_old =  div_point_old($row['int_div']);

                                                    // CDPO Graduation score (Step 7 override)
                                                    $cdpo_grad_point = 0;

                                                    if ($row['qual_t7'] === 'Graduation') {
                                                        if (($row['cdpo_status'] ?? '') !== 'अमान्य') {
                                                            $cdpo_grad_point = div_point($row['cdpo_div'] ?? '');
                                                        }
                                                    }

                                                    // Normal Graduation score (Step 6)
                                                    $normal_grad_point = (
                                                        $row['grad_status'] === 'अमान्य'
                                                    ) ? 0 : div_point($row['grad_div_t6'] ?? '');

                                                    // FINAL Graduation point (same as SQL GREATEST)
                                                    $grad_point = max($cdpo_grad_point, $normal_grad_point);
                                                    $grad_point_old =  div_point_old($row['grad_div']);

                                                    // CDPO Post Graduation score (Step 7 override)
                                                    $cdpo_pgrad_point = 0;

                                                    if ($row['qual_t7'] === 'Post Graduation') {
                                                        if (($row['cdpo_status'] ?? '') !== 'अमान्य') {
                                                            $cdpo_pgrad_point = div_point($row['cdpo_div'] ?? '');
                                                        }
                                                    }

                                                    // Normal Post Graduation score (Step 6)
                                                    $normal_pgrad_point = (
                                                        $row['pgrad_status'] === 'अमान्य'
                                                    ) ? 0 : div_point($row['pgrad_div_t6'] ?? '');

                                                    // FINAL Post Graduation point (same as SQL GREATEST)
                                                    $pgrad_point = max($cdpo_pgrad_point, $normal_pgrad_point);
                                                    $pgrad_point_old =  div_point_old($row['pgrad_div']);

                                                    $soc_point  = ($row['cdpo_sociology'] == 'Yes') ? 1 : 0;
                                                    $soc_point_old  = ($row['sociology'] == 'Yes') ? 1 : 0;
                                                    $state_award = (
                                                        $row['state_award_status'] !== 'अमान्य' &&
                                                        $row['aww_state_award'] === 'Yes'
                                                    ) ? 4 : 0;

                                                    $state_award_old = (
                                                        $row['state_award'] === 'Yes'
                                                    ) ? 4 : 0;

                                                    $national_award = (
                                                        $row['national_award_status'] !== 'अमान्य' &&
                                                        $row['aww_national_award'] === 'Yes'
                                                    ) ? 6 : 0;

                                                    $national_award_old = (
                                                        $row['national_award'] === 'Yes'
                                                    ) ? 6 : 0;
                                                    $merit_point = $high_point + $int_point + $grad_point + $pgrad_point + $j_point + $soc_point + $state_award + $national_award;
                                                    
                                                    $merit_point_old = $high_point_old + $int_point_old + $grad_point_old + $pgrad_point_old + $j_point + $soc_point_old + $state_award_old + $national_award_old;
                                                    ?>
                                                    <?php
                                                    $high_per_main = $row['high_per'] ?? '';
                                                    $high_div_main = $row['high_div'] ?? '';

                                                    $high_per_t6 = $row['high_per_t6'] ?? '';
                                                    $high_div_t6 = $row['high_div_t6'] ?? '';

                                                    // Compare (any difference = red)
                                                    $is_mismatch = (
                                                        ($high_per_t6 !== '' && $high_per_t6 != $high_per_main) ||
                                                        ($high_div_t6 !== '' && $high_div_t6 != $high_div_main)
                                                    );

                                                    $style = $is_mismatch ? 'color:red;' : '';
                                                    ?>

                                                    <td>
                                                        <?php
                                                        if (!empty($row['cdpo_verify_list'])) {
                                                        ?>
                                                            <span style="<?= $style ?>">
                                                                <?= htmlspecialchars($high_per_t6) ?>%
                                                                <small style="color:green;">(<?= $high_point ?>)</small><br>
                                                                [<?= htmlspecialchars($high_div_t6) ?>]
                                                            </span>
                                                        <?php } else { ?>
                                                            <span>
                                                                <?= htmlspecialchars($row['high_per']) ?>%
                                                                <small style="color:green;">(<?= $high_point_old ?>)</small><br>
                                                                [<?= htmlspecialchars($row['high_div']) ?>]
                                                            </span>
                                                        <?php } ?>
                                                    </td>
                                                    <?php
                                                    $int_per_main = $row['int_per'] ?? '';
                                                    $int_div_main = $row['int_div'] ?? '';

                                                    $int_per_t6 = $row['int_per_t6'] ?? '';
                                                    $int_div_t6 = $row['int_div_t6'] ?? '';

                                                    // Compare: if % OR division differs → red
                                                    $is_int_mismatch = (
                                                        ($int_per_t6 !== '' && $int_per_t6 != $int_per_main) ||
                                                        ($int_div_t6 !== '' && $int_div_t6 != $int_div_main)
                                                    );

                                                    $int_style = $is_int_mismatch ? 'color:red;' : '';
                                                    ?>

                                                    <td>
                                                        <?php
                                                        if (!empty($row['cdpo_verify_list'])) {
                                                        ?>
                                                            <span style="<?= $int_style ?>">
                                                                <?= htmlspecialchars($int_per_t6) ?>%
                                                                <small style="color:green;">(<?= $int_point ?>)</small><br>
                                                                [<?= htmlspecialchars($int_div_t6) ?>]
                                                            </span>
                                                        <?php } else { ?>
                                                            <span>
                                                                <?= htmlspecialchars($row['int_per']) ?>%
                                                                <small style="color:green;">(<?= $int_point_old ?>)</small><br>
                                                                [<?= htmlspecialchars($row['int_div']) ?>]
                                                            </span>
                                                        <?php } ?>
                                                    </td>

                                                    <?php
                                                    // ---------- GRADUATION ----------

                                                    // Normal Graduation
                                                    $normalGrad = [
                                                        'type' => 'Normal Graduation',
                                                        'per'  => $row['grad_per_t6'],
                                                        'div'  => $row['grad_div_t6'],
                                                        'pt'   => ($row['grad_status'] === 'अमान्य') ? 0 : divPoint($row['grad_div_t6'], $divMap),
                                                    ];

                                                    // CDPO Graduation
                                                    $cdpoGrad = [
                                                        'type' => 'Add row Graduation',
                                                        'per'  => $row['cdpo_per'],
                                                        'div'  => $row['cdpo_div'],
                                                        'pt'   => (
                                                            $row['qual_t7'] === 'Graduation' &&
                                                            ($row['cdpo_status'] ?? '') !== 'अमान्य'
                                                        ) ? divPoint($row['cdpo_div'], $divMap) : 0,
                                                    ];

                                                    // Decide USED vs OTHER
                                                    [$usedGrad, $otherGrad] = getUsedEducation(
                                                        $normalGrad,
                                                        $cdpoGrad,
                                                        $row['qual_t7'] === 'Graduation'
                                                    );
                                                    ?>
                                                    <td>
                                                        <?php
                                                        if (!empty($row['cdpo_verify_list'])) {
                                                        ?>
                                                            <span>
                                                                <?= $usedGrad['per'] ?>%
                                                                <small style="color:green;">(<?= $usedGrad['pt'] ?>)</small><br>
                                                                [<?= $usedGrad['div'] ?: '-' ?>]
                                                            </span>
                                                        <?php } else { ?>
                                                            <span>
                                                                <?= htmlspecialchars($row['grad_per']) ?>%
                                                                <small style="color:green;">(<?= $grad_point_old ?>)</small><br>
                                                                [<?= htmlspecialchars($row['grad_div']) ?>]
                                                            </span>
                                                        <?php } ?>
                                                    </td>


                                                    <?php
                                                    // ---------- POST GRADUATION ----------

                                                    // Normal Post Graduation
                                                    $normalPGrad = [
                                                        'type' => 'Normal Post Graduation',
                                                        'per'  => $row['pgrad_per_t6'],
                                                        'div'  => $row['pgrad_div_t6'],
                                                        'pt'   => ($row['pgrad_status'] === 'अमान्य') ? 0 : divPoint($row['pgrad_div_t6'], $divMap),
                                                    ];

                                                    // CDPO Post Graduation
                                                    $cdpoPGrad = [
                                                        'type' => 'Add row Post Graduation',
                                                        'per'  => $row['cdpo_per'],
                                                        'div'  => $row['cdpo_div'],
                                                        'pt'   => (
                                                            $row['qual_t7'] === 'Post Graduation' &&
                                                            ($row['cdpo_status'] ?? '') !== 'अमान्य'
                                                        ) ? divPoint($row['cdpo_div'], $divMap) : 0,
                                                    ];

                                                    // Decide USED vs OTHER
                                                    [$usedPGrad, $otherPGrad] = getUsedEducation(
                                                        $normalPGrad,
                                                        $cdpoPGrad,
                                                        $row['qual_t7'] === 'Post Graduation'
                                                    );
                                                    ?>
                                                    <td>
                                                        <?php
                                                        if (!empty($row['cdpo_verify_list'])) {
                                                        ?>
                                                            <span>
                                                                <?= $usedPGrad['per'] ?>%
                                                                <small style="color:green;">(<?= $usedPGrad['pt'] ?>)</small><br>
                                                                [<?= $usedPGrad['div'] ?: '-' ?>]
                                                            </span>
                                                        <?php } else { ?>
                                                            <span>
                                                                <?= htmlspecialchars($row['pgrad_per']) ?>%
                                                                <small style="color:green;">(<?= $pgrad_point_old ?>)</small><br>
                                                                [<?= htmlspecialchars($row['pgrad_div']) ?>]
                                                            </span>
                                                    </td>
                                                <?php } ?>
                                                </td>

                                                <td>
                                                    <?php
                                                    if (!empty($row['cdpo_verify_list'])) {
                                                    ?>
                                                        <?= htmlspecialchars($row['cdpo_sociology']) ?>
                                                        <small style="color:green;">(<?= $soc_point ?>)</small>
                                                    <?php } else { ?>
                                                        <?= htmlspecialchars($row['sociology']) ?>
                                                        <small style="color:green;">(<?= $soc_point_old ?>)</small>
                                                    <?php } ?>
                                                </td>

                                                <td>
                                                    <?= showYesNo($row['state_award'], $row['aww_state_award'], $row['state_award_status']) ?>

                                                    <?php
                                                    if (!empty($row['cdpo_verify_list'])) {
                                                    ?>
                                                        <small style="color:green;">(<?= $state_award ?>)</small>
                                                    <?php } else { ?>
                                                        <small style="color:green;">(<?= $state_award_old ?>)</small>
                                                    <?php } ?>
                                                </td>
                                                <td><?= showYesNo($row['national_award'], $row['aww_national_award'], $row['national_award_status']) ?>
                                                    <?php
                                                    if (!empty($row['cdpo_verify_list'])) {
                                                    ?>
                                                        <small style="color:green;">(<?= $national_award ?>)</small>
                                                    <?php } else { ?>
                                                        <small style="color:green;">(<?= $national_award_old ?>)</small>
                                                    <?php } ?>
                                                </td>
                                                <td><small style="color:green;"><?= $j_point ?></small></td>
                                                <td><?php
                                                    if ($row['merit_point_div'] != $row['cdpo_verify_merit_point_div']) { ?>
                                                        <small style="color:red;"><?php echo $row['merit_point_div'] ?></small>
                                                    <?php } else {
                                                    ?>
                                                        <?php echo $row['merit_point_div']; ?>
                                                    <?php } ?>
                                                </td>
                                                <?php
                                                if (!empty($row['cdpo_verify_list'])) {
                                                ?>
                                                    <td><?= $row['cdpo_verify_merit_point_div']; ?><br>
                                                        <!-- <?= $merit_point ?> -->
                                                    </td>
                                                <?php } ?>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                        <?php
                            }
                        }
                        ?>

                        <div class="col-xl-6 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-md flex-shrink-0">
                                            <span class="avatar-title bg-subtle-primary text-primary rounded fs-2">
                                                <i class="ri-user-line" style="font-size:42px;"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <p class="text-primary text-truncate font-size-15 mb-2"> आंगनवाड़ी सहायिका
                                            </p>
                                            <h3 class="fs-4 flex-grow-1 mb-3"><?= $awh_name ?> </h3>
                                            <h3 class="fs-4 flex-grow-1"> <span
                                                    class="text-primary font-size-16"><small>DOB</small> -
                                                    <?= $awh_dob ?></span></h3>
                                            <h3 class="fs-4 flex-grow-1"> <span
                                                    class="text-primary font-size-16"><small>DOJ</small> -
                                                    <?= $awh_doj ?></span></h3><br>


                                            <!-- <?php
                                                    if ($status_awh != 'Final' && $form_id_awh != '') { ?>
                                                <a href="redirect_awh.php?form_id=<?php echo $form_id_awh; ?>"
                                                    target="_blank" class="btn btn-primary btn-sm">
                                                    Fill Form <i class="fa fa-external-link-alt"></i>
                                                </a>
                                            <?php } elseif ($status_awh == 'Final' && $status_awh_other != '') { ?>
                                                <a href="awh_preview.php?form_id=<?php echo $form_id_awh; ?>"
                                                    target="_blank" class="btn btn-primary btn-sm">
                                                    View Form <i class="fa fa-external-link-alt"></i>
                                                </a>
                                            <?php } elseif ($status_awh == 'Final' && $status_awh_other == '') { ?>
                                                <a href="redirect_awh.php?form_id=<?php echo $form_id_awh; ?>"
                                                    target="_blank" class="btn btn-primary btn-sm">
                                                    Fill Form <i class="fa fa-external-link-alt"></i>
                                                </a>
                                            <?php } elseif ($form_id_awh == '') { ?>
                                                <p>There are no Helper details we have. Contact your Supervisor to add
                                                    Helper Details.</p>
                                                <p>हमारे पास हेल्पर का कोई विवरण नहीं है। हेल्पर विवरण जोड़ने के लिए अपने
                                                    Supervisor से संपर्क करें।</p>
                                            <?php } ?> -->

                                        </div>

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
            <?php include 'footer.php'; ?>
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