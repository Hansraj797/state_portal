<!doctype html>
<html lang="en">

<?php require 'head.php'; ?>
<style>
    .table-scroll {
        /* max-height: 700px; */
        overflow-y: auto;
        position: relative;
    }

    td {
        min-width: 80px;
    }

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
<?php $fc_project = $_SESSION['project_code']; ?>

<body data-sidebar="colored">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>

        <!-- ========== Left Sidebar Start ========== -->
        <?php require 'sidebar.php'; ?>

        <!-- Left Sidebar End -->
        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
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
                                    <div class="border m-2">
                                        <a href="../assets/documents/cut_off_list.pdf"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="btn btn-primary m-4">
                                            View Cut Off List
                                            <i class="fa fa-external-link-square blink" aria-hidden="true"></i>
                                        </a>
                                    </div>

                                    <hr>

                                    <?php
                                    $ghoshna_uploaded = false;

                                    $q = mysqli_query(
                                        $con,
                                        "SELECT final_ghoshna_by_cdpo_img 
                                                    FROM aww_doc_verify 
                                                    WHERE project_name='$fc_project' 
                                                    LIMIT 1"
                                    );

                                    if ($row_verify = mysqli_fetch_assoc($q)) {
                                        if (!empty($row_verify['final_ghoshna_by_cdpo_img'])) {
                                            $ghoshna_uploaded = true;
                                        }
                                    }
                                    $fc_cat = '';
                                    $fc_caste = '';

                                    ?>
                                    <div class="table-responsive">
                                        <div class="table-scroll">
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

                                            // $fixed_form_ids = "'AWW_008293','AWW_007818','AWW_007447','AWW_008470','AWW_007127','AWW_007604','AWW_004982'";
                                            $fixed_form_ids = "'AWW_004982','AWW_004898','AWW_008009','AWW_016714','AWW_008931','AWW_006579','AWW_007635'";
                                            $sql = "
                                            SELECT * FROM (
 /* ===================== MAIN VACANCY CATEGORIES ===================== */
   SELECT *FROM (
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
) final_main
WHERE rn = 1
UNION ALL

    /* ===================== FIXED FORM IDS ===================== */
    SELECT 
    'FIXED' AS vacancy_cat,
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
    $merit_point,
    0 AS rn   
    FROM aww_step1 t1
    JOIN aww_step3 t3 ON t3.form_id=t1.form_id
    LEFT JOIN aww_step2 t2 ON t2.form_id=t1.form_id
    LEFT JOIN aww_step1_other t4 ON t4.form_id=t1.form_id
    WHERE t1.form_id IN ($fixed_form_ids)

) final_result
ORDER BY sector ASC, filer_name ASC
";

                                            $res = mysqli_query($con, $sql);
                                            ?>

                                            <!-- MAIN TABLE -->
                                            <div class="table-responsive">
                                                <table id="datatable-buttons"
                                                    class="table table-bordered table-striped align-middle text-center">
                                                    <thead class="table-primary">

                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Status</th>
                                                            <th>Verify Form</th>
                                                            <th>District</th>
                                                            <th>Project</th>
                                                            <th>Sector</th>
                                                            <th>AWC Name</th>
                                                            <th>AWC Code</th>
                                                            <th>Worker Name</th>
                                                            <th>Mobile</th>
                                                            <th>Age<br><small style="color:blue">(as on 1-July-2025)</small>
                                                            </th>
                                                            <th>DOJ<br><small style="color:blue">(as on 1-July-2025)</small>
                                                            </th>
                                                            <th>Aadhar</th>
                                                            <th>Caste</th>
                                                            <th>View Form</th>
                                                            <!-- <th>Points</th> -->
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $sn = 1;
                                                        $state_rank = 1;

                                                        while ($row = mysqli_fetch_assoc($res)):

                                                            /* ============================
                                                                PROJECT FILTER (DISPLAY ONLY)
                                                            //     ============================ */
                                                            if ($row['project_name'] !== $fc_project) {
                                                                $state_rank++;
                                                                continue;
                                                            }

                                                            /* ============================
                                                                    AGE CALCULATION
                                                                    ============================ */
                                                            $ageText = '';
                                                            if (!empty($row['dob']) && $row['dob'] != '0000-00-00') {
                                                                $dob = new DateTime($row['dob']);
                                                                $asOn = new DateTime('2025-07-01');
                                                                $age = $dob->diff($asOn);
                                                                $ageText = $row['dob'] . "<br><small style='color:green;'>({$age->y} Yr {$age->m} Mo {$age->d} Dy)</small>";
                                                            }

                                                            /* ============================
                                                                DOJ / JOINING POINTS
                                                                ============================ */
                                                            $doj = new DateTime($row['doj']);
                                                            $asOn = new DateTime('2025-07-01');
                                                            $dojDiff = $doj->diff($asOn);
                                                            $joining_points = max($dojDiff->y - 10, 0);

                                                            /* ============================
                                                                MERIT POINT CALC
                                                                ============================ */
                                                            // $high_point  = ($row['high_per'] >= 60) ? 3 : (($row['high_per'] >= 45) ? 2 : (($row['high_per'] > 0) ? 1 : 0));
                                                            // $int_point   = ($row['int_per'] >= 60)  ? 3 : (($row['int_per'] >= 45)  ? 2 : (($row['int_per'] > 0)  ? 1 : 0));
                                                            // $grad_point  = ($row['grad_per'] >= 60) ? 3 : (($row['grad_per'] >= 48) ? 2 : (($row['grad_per'] > 0) ? 1 : 0));
                                                            // $pgrad_point = ($row['pgrad_per'] >= 60) ? 3 : (($row['pgrad_per'] >= 48) ? 2 : (($row['pgrad_per'] > 0) ? 1 : 0));
                                                            // $soc_point   = ($row['sociology'] == 'Yes') ? 1 : 0;
                                                            // $state_award = ($row['state_award'] == 'Yes') ? 4 : 0;
                                                            // $national_award = ($row['national_award'] == 'Yes') ? 6 : 0;

                                                            // $merit_point = $high_point + $int_point + $grad_point + $pgrad_point
                                                            // + $joining_points + $soc_point + $state_award + $national_award;

                                                            $form_id = $row['form_id'];
                                                            $sql_cdpo = "SELECT * FROM aww_doc_verify WHERE form_id='$form_id'";
                                                            $res_cdpo = mysqli_query($con, $sql_cdpo);
                                                            if ($res_cdpo && mysqli_num_rows($res_cdpo) > 0) {
                                                                $doc_verify = mysqli_fetch_assoc($res_cdpo);
                                                            } else {
                                                                $doc_verify = [];
                                                            }
                                                        ?>
                                                            <tr>
                                                                <td>
                                                                    <?= $sn++ ?>
                                                                </td>
                                                                <?php if (empty($row_verify['final_ghoshna_by_cdpo_img'])) { ?>
                                                                    <?php if (!empty($doc_verify) && ($doc_verify['status'] == 'Final')) { ?>
                                                                        <td class="text-success">Completed</td>
                                                                    <?php } elseif (!empty($doc_verify) && ($doc_verify['status'] == 'Active')) { ?>
                                                                        <td class="text-warning blink">In Progress !!!</td>
                                                                    <?php } else { ?>
                                                                        <td class="text-danger blink">Pending !!!</td>
                                                                    <?php }
                                                                } else { ?>
                                                                    <td class="text-success">Final Verified</td>
                                                                <?php } ?>

                                                                <?php if (empty($row_verify['final_ghoshna_by_cdpo_img'])) { ?>
                                                                    <td>
                                                                        <a href="aww_step1_verify.php?form_id=<?php echo $row['form_id'] ?>"
                                                                            class="btn btn-primary">
                                                                            Verify Form
                                                                            <i class="fa fa-external-link" aria-hidden="true"></i>
                                                                        </a>
                                                                    </td>

                                                                <?php } else { ?>
                                                                    <td class="text-success">
                                                                        <a href="step1_static_verify.php?form_id=<?php echo $row['form_id'] ?>"
                                                                            class="btn btn-primary" target="_blank">
                                                                            View verification remark
                                                                            <i class="fa fa-external-link" aria-hidden="true"></i>
                                                                        </a>
                                                                    </td>
                                                                <?php } ?>
                                                                <td>
                                                                    <?= htmlspecialchars($row['district']) ?>
                                                                </td>
                                                                <td>
                                                                    <?= htmlspecialchars($row['project_name']) ?>
                                                                </td>
                                                                <td>
                                                                    <?= htmlspecialchars($row['sector']) ?>
                                                                </td>
                                                                <td>
                                                                    <?= htmlspecialchars($row['awc_name']) ?>
                                                                </td>
                                                                <td>
                                                                    <?= htmlspecialchars($row['awc_code']) ?>
                                                                </td>
                                                                <!-- <td>abc</td>
                                                                <td>123</td> -->
                                                                <td>
                                                                    <?= htmlspecialchars($row['filer_name']) ?>
                                                                </td>
                                                                <td>
                                                                    <?= htmlspecialchars($row['filer_mob']) ?>
                                                                </td>
                                                                <td>
                                                                    <?= $ageText ?>
                                                                </td>
                                                                <td>
                                                                    <?= htmlspecialchars($row['doj']) ?> <br>
                                                                    <small style='color:green;'>(<?= $dojDiff->y ?> Yr <?= $dojDiff->m ?> Mo <?= $dojDiff->d ?> Dy) </small>

                                                                </td>
                                                                <td>
                                                                    <?= htmlspecialchars($row['adhar_no']) ?>
                                                                </td>
                                                                <td>
                                                                    <?= htmlspecialchars($row['caste_cat']) ?>
                                                                </td>

                                                                <td>
                                                                    <a href="aww_preview_final.php?form_id=<?= urlencode($row['form_id']) ?>"
                                                                        target="_blank" class="btn btn-sm btn-primary">
                                                                        <i class="fa fa-external-link"></i>
                                                                    </a>
                                                                </td>
                                                                <!-- <td><strong><?= $merit_point ?></strong></td> -->
                                                                <!-- <td><strong><?= $row['merit_point'] ?></strong></td> -->

                                                            </tr>

                                                        <?php
                                                            $state_rank++;
                                                        endwhile;
                                                        ?>
                                                    </tbody>

                                                </table>
                                            </div>

                                        </div>
                                    </div>
                                    <hr>
                                    <?php if (empty($row_verify['final_ghoshna_by_cdpo_img'])) { ?>
                                        <div class="row justify-content-center mb-3">
                                            <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
                                                <div class="card mt-3 shadow-lg border">
                                                    <form class="p-3" id="docUploadForm" method="POST" enctype="multipart/form-data" action="form_posting.php">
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
                                    <?php } ?>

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
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- END ROW -->

                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <?php
            include 'footer.php';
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
</body>

</html>