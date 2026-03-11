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

                        // $sql_vacancy = "SELECT SUM(tot_vacancy) AS tot_vacancy FROM aww_vacancy_details;";
                        $sql_vacancy = "SELECT * FROM aww_vacancy_details";
                        $res_vacancy = mysqli_query($con, $sql_vacancy);

                        $tot_vacancy = 0;
                        $andolan = $senani = $divyang = $ur = $ews = $obc = $sc = $st = 0;

                        while ($row_vacancy = mysqli_fetch_assoc($res_vacancy)) {
                            // Total vacancies (all categories)
                            $tot_vacancy += (int)$row_vacancy['tot_vacancy'] * 5; // if you want to multiply each by 5

                            // Assign per category
                            if ($row_vacancy['category'] == 'UR') {
                                $ur = (int)$row_vacancy['tot_vacancy'];
                                $senani = (int)$row_vacancy['senani'];
                                $divyang = (int)$row_vacancy['divyang'];
                                $andolan = (int)$row_vacancy['andolan'];
                            } elseif ($row_vacancy['category'] == 'EWS') {
                                $ews = (int)$row_vacancy['tot_vacancy'];
                            } elseif ($row_vacancy['category'] == 'OBC') {
                                $obc = (int)$row_vacancy['tot_vacancy'];
                            } elseif ($row_vacancy['category'] == 'SC') {
                                $sc = (int)$row_vacancy['tot_vacancy'];
                            } elseif ($row_vacancy['category'] == 'ST') {
                                $st = (int)$row_vacancy['tot_vacancy'];
                            }
                        }

                        $ur_limit  = $ur  * 5;
                        $senani_limit = $senani * 5;
                        $divyang_limit = $divyang * 5;
                        $andolan_limit = $andolan * 5;

                        $sc_limit  = $sc  * 5;
                        $st_limit  = $st  * 5;
                        $obc_limit = $obc * 5;
                        $ews_limit = $ews * 5;

                        $merit_point = "(
                IF(IFNULL(t2.high_per,0)>=60,3,IF(IFNULL(t2.high_per,0)>=45,2,IF(IFNULL(t2.high_per,0)>0,1,0))) +
                IF(IFNULL(t2.int_per,0)>=60,3,IF(IFNULL(t2.int_per,0)>=45,2,IF(IFNULL(t2.int_per,0)>0,1,0))) +
                IF(IFNULL(t2.grad_per,0)>=60,3,IF(IFNULL(t2.grad_per,0)>=48,2,IF(IFNULL(t2.grad_per,0)>0,1,0))) +
                IF(IFNULL(t2.pgrad_per,0)>=60,3,IF(IFNULL(t2.pgrad_per,0)>=48,2,IF(IFNULL(t2.pgrad_per,0)>0,1,0))) +
                IF(t4.sociology='Yes',1,0) +
                IF(t4.state_award='Yes',4,0) +
                IF(t4.national_award='Yes',6,0) +
                GREATEST(TIMESTAMPDIFF(YEAR, t1.doj, '2025-07-01') - 10, 0)
            ) AS merit_point";

                        $order_by = "
                                                        ORDER BY
                                                            merit_point DESC,
                                                            t1.dob ASC
                                                        ";
                        $where = " 
                                            AND t2.grad_per IS NOT NULL
                                            AND t2.grad_per NOT IN ('', '0', '0.00')
                                            AND t1.status != 'Hide'
                                            AND t1.doj <= '2015-07-01'
                                            AND t1.dob BETWEEN 
                                                DATE_SUB('2025-07-01', INTERVAL 59 YEAR)
                                                AND DATE_SUB('2025-07-01', INTERVAL 31 YEAR)";

                        $sql = "
                                            SELECT *
FROM (
    SELECT 
        q.*,
        ROW_NUMBER() OVER (
            PARTITION BY form_id
            ORDER BY 
                CASE vacancy_cat
    WHEN 'SENANI' THEN 1
    WHEN 'ANDOLAN' THEN 2
    WHEN 'DIVYANG' THEN 3
    WHEN 'UR' THEN 4
    WHEN 'EWS' THEN 5
    WHEN 'OBC' THEN 6
    WHEN 'SC' THEN 7
    WHEN 'ST' THEN 8
END
        ) AS rn
    FROM (


/* ===================== Senani ===================== */
(
    SELECT 
        'SENANI' AS vacancy_cat,
        t1.form_id,
        t1.district,
        t1.project_name,
        t1.sector,
        t1.awc_name,
        t1.awc_code,
        t1.filer_name,
        t1.filer_mob,
        t1.dob,
        t1.doj,
        t1.adhar_no,
        t1.caste_cat,

        $merit_point

    FROM aww_step1 t1
    JOIN aww_step3 t3 ON t3.form_id = t1.form_id AND t3.status IN ('Final','Step3')
    LEFT JOIN aww_step2 t2 ON t2.form_id = t1.form_id
    LEFT JOIN aww_step1_other t4 ON t4.form_id = t1.form_id

    WHERE t1.caste_cat IN ('UN','SC','ST','OBC')
      AND t4.senani='Yes'
      AND t4.divyang='No'
      AND t4.andolan='No'
      $where
    $order_by
    LIMIT $senani_limit
)
    
UNION ALL
/* ===================== Andolan ===================== */
(
    SELECT 
        'ANDOLAN' AS vacancy_cat,
        t1.form_id,
        t1.district,
        t1.project_name,
        t1.sector,
        t1.awc_name,
        t1.awc_code,
        t1.filer_name,
        t1.filer_mob,
        t1.dob,
        t1.doj,
        t1.adhar_no,
        t1.caste_cat,

        $merit_point

    FROM aww_step1 t1
    JOIN aww_step3 t3 ON t3.form_id = t1.form_id AND t3.status IN ('Final','Step3')
    LEFT JOIN aww_step2 t2 ON t2.form_id = t1.form_id
    LEFT JOIN aww_step1_other t4 ON t4.form_id = t1.form_id

    WHERE t1.caste_cat IN ('UN','SC','ST','OBC')
      AND t4.andolan='Yes'
      AND t4.divyang ='No'
      AND t4.senani ='No'
      $where
    $order_by
    LIMIT $andolan_limit
)

UNION ALL
/* ===================== Divyang ===================== */
(
    SELECT 
        'DIVYANG' AS vacancy_cat,
        t1.form_id,
        t1.district,
        t1.project_name,
        t1.sector,
        t1.awc_name,
        t1.awc_code,
        t1.filer_name,
        t1.filer_mob,
        t1.dob,
        t1.doj,
        t1.adhar_no,
        t1.caste_cat,

        $merit_point

    FROM aww_step1 t1
    JOIN aww_step3 t3 ON t3.form_id = t1.form_id AND t3.status IN ('Final','Step3')
    LEFT JOIN aww_step2 t2 ON t2.form_id = t1.form_id
    LEFT JOIN aww_step1_other t4 ON t4.form_id = t1.form_id

    WHERE t1.caste_cat IN ('UN','SC','ST','OBC')
      AND t4.divyang !='No'
      AND t4.divyang IS NOT NULL
      AND t4.andolan='No'
      AND t4.senani='No'
      $where
    $order_by
    LIMIT $divyang_limit
)
UNION ALL
/* ===================== UR ===================== */
(
    SELECT 
        'UR' AS vacancy_cat,
        t1.form_id,
        t1.district,
        t1.project_name,
        t1.sector,
        t1.awc_name,
        t1.awc_code,
        t1.filer_name,
        t1.filer_mob,
        t1.dob,
        t1.doj,
        t1.adhar_no,
        t1.caste_cat,

        $merit_point

    FROM aww_step1 t1
    JOIN aww_step3 t3 ON t3.form_id = t1.form_id AND t3.status IN ('Final','Step3')
    LEFT JOIN aww_step2 t2 ON t2.form_id = t1.form_id
    LEFT JOIN aww_step1_other t4 ON t4.form_id = t1.form_id

    WHERE t1.caste_cat IN ('UN','SC','ST','OBC')
      $where
    $order_by
    LIMIT $ur_limit
)


/* ===================== SC ===================== */
UNION ALL
(
    SELECT 
        'SC' AS vacancy_cat,
        t1.form_id,
        t1.district,
        t1.project_name,
        t1.sector,
        t1.awc_name,
        t1.awc_code,
        t1.filer_name,
        t1.filer_mob,
        t1.dob,
        t1.doj,
        t1.adhar_no,
        t1.caste_cat,

        $merit_point

    FROM aww_step1 t1
    JOIN aww_step3 t3 ON t3.form_id = t1.form_id AND t3.status IN ('Final','Step3')
    LEFT JOIN aww_step2 t2 ON t2.form_id = t1.form_id
    LEFT JOIN aww_step1_other t4 ON t4.form_id = t1.form_id

    WHERE t1.caste_cat='SC' $where
    $order_by
    LIMIT $sc_limit
)

/* ===================== ST ===================== */
UNION ALL
(
    SELECT 
        'ST' AS vacancy_cat,
        t1.form_id,
        t1.district,
        t1.project_name,
        t1.sector,
        t1.awc_name,
        t1.awc_code,
        t1.filer_name,
        t1.filer_mob,
        t1.dob,
        t1.doj,
        t1.adhar_no,
        t1.caste_cat,

        $merit_point

    FROM aww_step1 t1
    JOIN aww_step3 t3 ON t3.form_id = t1.form_id AND t3.status IN ('Final','Step3')
    LEFT JOIN aww_step2 t2 ON t2.form_id = t1.form_id
    LEFT JOIN aww_step1_other t4 ON t4.form_id = t1.form_id

    WHERE t1.caste_cat='ST'
    $where
    $order_by
    LIMIT $st_limit
)

/* ===================== OBC ===================== */
UNION ALL
(
    SELECT 
        'OBC' AS vacancy_cat,
        t1.form_id,
        t1.district,
        t1.project_name,
        t1.sector,
        t1.awc_name,
        t1.awc_code,
        t1.filer_name,
        t1.filer_mob,
        t1.dob,
        t1.doj,
        t1.adhar_no,
        t1.caste_cat,

        $merit_point

    FROM aww_step1 t1
    JOIN aww_step3 t3 ON t3.form_id = t1.form_id AND t3.status IN ('Final','Step3')
    LEFT JOIN aww_step2 t2 ON t2.form_id = t1.form_id
    LEFT JOIN aww_step1_other t4 ON t4.form_id = t1.form_id

    WHERE t1.caste_cat='OBC'
    $where
    $order_by
    LIMIT $obc_limit
)

/* ===================== EWS ===================== */
UNION ALL
(
    SELECT 
        'EWS' AS vacancy_cat,
        t1.form_id,
        t1.district,
        t1.project_name,
        t1.sector,
        t1.awc_name,
        t1.awc_code,
        t1.filer_name,
        t1.filer_mob,
        t1.dob,
        t1.doj,
        t1.adhar_no,
        t1.caste_cat,

        $merit_point

    FROM aww_step1 t1
    JOIN aww_step3 t3 ON t3.form_id = t1.form_id AND t3.status IN ('Final','Step3')
    LEFT JOIN aww_step2 t2 ON t2.form_id = t1.form_id
    LEFT JOIN aww_step1_other t4 ON t4.form_id = t1.form_id

    WHERE t3.is_ews='Yes'
    $where
    $order_by
    LIMIT $ews_limit
)
) q
) final
WHERE rn = 1
ORDER BY sector ASC, filer_name ASC
";

                        $eligible_forms = [];

                        $res_merit = mysqli_query($con, $sql);
                        if ($res_merit) {
                            while ($r = mysqli_fetch_assoc($res_merit)) {
                                $eligible_forms[] = $r['form_id'];
                            }
                        }
                        // $fixed_form_ids = "'AWW_008293','AWW_007818','AWW_007447','AWW_008470','AWW_007127','AWW_007604'";
                        $fixed_form_ids = "'AWW_004982','AWW_004898','AWW_008009','AWW_016714','AWW_008931','AWW_006579','AWW_007635'";
                        // Convert fixed_form_ids string to array
                        $fixed_forms_array = explode(',', str_replace("'", "", $fixed_form_ids));

                        // Merge both arrays
                        $eligible_forms = array_merge($eligible_forms, $fixed_forms_array);
                        ?>
                        <?php
                        // $fixed_form_ids = "'AWW_008293','AWW_007818','AWW_007447','AWW_008470','AWW_007127','AWW_007604'";
                        $fixed_form_ids = "'AWW_004982','AWW_004898','AWW_008009','AWW_016714','AWW_008931','AWW_006579','AWW_007635'";
                        $sqler = " SELECT * FROM aww_step1 WHERE awc_code = '$awc_code' AND ( status != 'Hide' OR form_id IN ($fixed_form_ids) ) ";
                        $resulter = mysqli_query($con, $sqler) or die("Query failed: " . mysqli_error($con));

                        // Function to calculate points for percentages
                        function calc_points($per, $high_threshold = 60, $mid_threshold = 45)
                        {
                            $per = floatval($per);
                            if ($per >= $high_threshold) return 3;
                            if ($per >= $mid_threshold) return 2;
                            if ($per > 0) return 1;
                            return 0;
                        }

                        // Loop through all AWWs
                        while ($rower = mysqli_fetch_assoc($resulter)) {
                            $aww_name = $rower['filer_name'];
                            $aww_mob  = $rower['filer_mob'];
                            $aww_adh  = $rower['adhar_no'];
                            $aww_dob  = $rower['dob'];
                            $aww_doj  = $rower['doj'];
                            $form_id_aww = $rower['form_id'];
                            $show_merit_note = in_array($form_id_aww, $eligible_forms);
                            // Step 2: Get educational/award info for this AWW
                            $sqler2 = "
        SELECT s2.high_per, s2.int_per, s2.grad_per, s2.pgrad_per,
               s4.sociology, s4.state_award, s4.national_award, s5.is_objection
        FROM aww_step2 AS s2
        LEFT JOIN aww_step1_other AS s4 ON s4.form_id = s2.form_id
        LEFT JOIN aww_step3 AS s5 ON s5.form_id = s2.form_id
        WHERE s2.form_id='$form_id_aww'
    ";

                            $resulter2 = mysqli_query($con, $sqler2) or die("Error : " . mysqli_error($con));

                            $merit_points = 0;

                            if ($row2 = mysqli_fetch_assoc($resulter2)) {
                                $merit_points += calc_points($row2['high_per']);
                                $merit_points += calc_points($row2['int_per']);
                                $merit_points += calc_points($row2['grad_per'], 60, 48);
                                $merit_points += calc_points($row2['pgrad_per'], 60, 48);

                                $merit_points += ($row2['sociology'] === 'Yes') ? 1 : 0;
                                $merit_points += ($row2['state_award'] === 'Yes') ? 4 : 0;
                                $merit_points += ($row2['national_award'] === 'Yes') ? 6 : 0;
                            }

                            // Calculate service years after 10 years
                            $doj_years = (new DateTime($aww_doj))->diff(new DateTime('2025-07-01'))->y;
                            $merit_points += max($doj_years - 10, 0);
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
                                                <?php if ($show_merit_note) { ?>
                                                    <p>
                                                        Merit Points: <?= $merit_points ?>
                                                        यह सत्यापित अंक नहीं हैं बल्कि आपके द्वारा अपलोड की गई जानकारी के अनुसार आंकलित हैं।
                                                        जो बाल विकास परियोजना कार्यालय द्वारा सत्यापन के पश्चात पुष्ट किए जा सकेंगे।
                                                    </p>
                                                <?php } else { ?>
                                                    <p>
                                                        Merit Points: <?= $merit_points ?>
                                                        आपके द्वारा दर्ज जानकारी के आधार पर आपको प्राप्त अंक सत्यापन हेतु जारी कटऑफ अंक से कम हैं अथवा कटऑफ अंक के समान होने की स्थिति आपकी जन्म तिथि कट ऑफ जन्म तिथि से बाद की है ।
                                                    </p>
                                                <?php } ?>
                                                <?php if (empty($row2['is_objection'])) { ?>
                                                    <form action="form_posting.php" method="POST">
                                                        <input type="hidden" name="form_id" value="<?php echo $form_id_aww; ?>">
                                                        <input type="hidden" name="district" value="<?php echo $rower['district']; ?>">
                                                        <input type="hidden" name="project_name" value="<?php echo $rower['project_name']; ?>">
                                                        <input type="hidden" name="sector" value="<?php echo $rower['sector']; ?>">
                                                        <input type="hidden" name="awc_name" value="<?php echo $rower['awc_name']; ?>">
                                                        <input type="hidden" name="awc_code" value="<?php echo $rower['awc_code']; ?>">
                                                        <label class="text-bold">
                                                            क्या उक्त संबंध में आपकी कोई प्रत्यक्ष आपत्ति है?
                                                        </label>
                                                        <select name="is_objection" id="" class="form-select" required>
                                                            <option selected disabled>Choose Option</option>
                                                            <option value="Yes">Yes</option>
                                                            <option value="No">No</option>
                                                        </select>
                                                        <button type="submit" class="btn btn-primary m-2" name="submit_is_objection">Submit</button>
                                                    </form>
                                                <?php } elseif ($row2['is_objection'] == 'Yes') { ?>
                                                    <a href="aww_objection.php?form_id=<?php echo $form_id_aww; ?>" class="btn btn-primary">आपत्ति दर्ज़ करें</a>
                                                <?php } elseif ($row2['is_objection'] == 'No') { ?>
                                                    <p>You Denied to Objection</p>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php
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