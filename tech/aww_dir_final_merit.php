<!doctype html>
<html lang="en">

<?php require 'head.php'; ?>
<style>
    .table-scroll {
        /* max-height: 700px; */
        overflow-y: auto;
        position: relative;
    }

    .red-row {
        background-color: #ffcccc;
    }
</style>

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
                                    <form class="row gy-2 gx-3 align-items-center mb-4" action="" method="post">

                                        <div class="col-auto">
                                            <label class="visually-hidden">Choose Caste</label>
                                            <select name="fc_caste" id="caste" class="form-control">
                                                <option selected disabled>Filter Caste</option>
                                                <option value="">All (UN + SC + ST + OBC + EWS)</option>
                                                <option value="EWS">EWS</option>
                                                <option value="OBC">OBC</option>
                                                <option value="SC">SC</option>
                                                <option value="ST">ST</option>
                                            </select>
                                        </div>

                                        <div class="col-auto">
                                            <label class="visually-hidden">Choose Category</label>
                                            <select name="fc_cat" id="cat" class="form-control">
                                                <option selected disabled>Filter Category</option>
                                                <option value="">All</option>
                                                <option value="Divyang">Divyang</option>
                                                <option value="Senani">Senani</option>
                                                <option value="Andolan">Andolan</option>
                                            </select>
                                        </div>

                                        <div class="col-auto">
                                            <label class="visually-hidden">Choose Filter List</label>
                                            <select name="fc_filter" id="filter" class="form-control">
                                                <option selected disabled>Filter List</option>
                                                <option value="final_list">Approved</option>
                                                <option value="reject_list">Rejected</option>
                                            </select>
                                        </div>

                                        <div class="col-auto">
                                            <button type="submit" name="filter_d"
                                                class="btn btn-primary">Submit</button>
                                        </div>
                                    </form>
                                    <?php
                                    $fc_cat = '';
                                    $fc_caste = '';
                                    if (isset($_POST['filter_d'])) {
                                        $fc_cat = $_POST['fc_cat'];
                                        $fc_caste = $_POST['fc_caste'];
                                        $fc_filter = $_POST['fc_filter'];

                                    ?>
                                        <div class="table-responsive">
                                            <div class="table-scroll">
                                                <?php
                                                $fc_caste_safe = mysqli_real_escape_string($con, $fc_caste);

                                                // Step 2: Build main query
                                                $sql = "
        SELECT t1.form_id, t1.district, t1.project_name, t1.sector, t1.awc_code, t1.awc_name, t1.filer_name, t1.moth_name, t1.fath_name, t1.husb_name, t1.filer_name_status, t1.filer_name_remark, t1.dob, t1.dob_status, t1.dob_remark, t1.doj, t1.doj_status, t1.doj_remark, t1.caste_status, t1.aww_caste_cat, t1.aww_caste_issue_date, t1.cdpo_caste, t1.caste_remark, t1.cdpo_caste_img, t1.cdpo_senani, t1.senani_status, t1.aww_senani, t1.senani_remark, t1.cdpo_senani_img, t1.cdpo_andolan, t1.andolan_status, t1.aww_andolan, t1.andolan_remark, t1.cdpo_andolan_img, t1.state_award_status, t1.aww_state_award, t1.cdpo_state_award, t1.state_award_remark, t1.cdpo_state_award_img, t1.national_award_status, t1.aww_national_award, t1.cdpo_national_award, t1.national_award_remark, t1.cdpo_national_award_img, t1.divyang_status, t1.aww_divyang, t1.cdpo_divyang, t1.divyang_remark, t1.cdpo_divyang_img, t1.ews_status, t1.aww_is_ews, t1.aww_ews_issue_date, t1.cdpo_is_ews, t1.cdpo_ews_img, t1.ews_remark, t1.cdpo_join_img, t1.cdpo_appoint_img, t1.high_status, t1.high_board, t1.high_year, t1.high_div, t1.high_marks, t1.high_tot, t1.high_per, t1.high_remark, t1.cdpo_high_img, t1.int_status, t1.int_board, t1.int_year, t1.int_div, t1.int_marks, t1.int_tot, t1.int_per, t1.int_remark, t1.cdpo_int_img, t1.grad_status, t1.grad_board, t1.grad_year, t1.grad_div, t1.grad_marks, t1.grad_tot, t1.grad_per, t1.grad_remark, t1.cdpo_grad_img, t1.pgrad_status, t1.pgrad_board, t1.pgrad_year, t1.pgrad_div, t1.pgrad_marks, t1.pgrad_tot, t1.pgrad_per, t1.pgrad_remark, t1.cdpo_pgrad_img, t1.sociology_status, t1.sociology_remark, t1.cdpo_sociology, t1.ghoshna_status, t1.ghoshna_remark, t1.cdpo_ghoshna_img, t1.pp_status, t1.pp_remark, t1.cdpo_pp_img, t1.exp_remark, t1.cdpo_exp_img, t1.final_ghoshna_by_cdpo_img, t7.decision_type, t7.decision_text, t1.status, t2.qual, t3.filer_mob, t3.adhar_no,
        /* ===== PERSONAL (STEP 3) ===== */
        t3.filer_name        AS filer_name_t3,
        t3.dob               AS dob_t3,
        t3.doj               AS doj_t3,
        t3.caste_cat         AS caste_cat_t3,

        /* ===== EDUCATION (STEP 4) ===== */
        t4.high_div          AS high_div_t4,
        t4.int_div           AS int_div_t4,
        t4.grad_div          AS grad_div_t4,
        t4.pgrad_div         AS pgrad_div_t4,

        /* ===== RESERVATION / SPECIAL (STEP 5) ===== */
        t5.divyang           AS divyang_t5,
        t5.senani            AS senani_t5,
        t5.andolan           AS andolan_t5,
        t5.state_award       AS state_award_t5,
        t5.national_award    AS national_award_t5,
        t5.sociology         AS sociology_t5,

        /* ===== DECLARATION / EWS (STEP 6) ===== */
        t6.is_ews             AS is_ews_t6,
        t6.ghoshna_img        AS ghoshna_img_t6,
        
        /* ===== Qual (STEP 2 Other) ===== */
        t2.qual             AS qual_t2,
        t2.edu              AS edu_t2,
        t2.cdpo_div              AS cdpo_div,
        t2.other_div              AS other_div,
            
        (
            CASE t4.high_div WHEN 'First' THEN 3 WHEN 'Second' THEN 2 WHEN 'Third' THEN 1 ELSE 0 END +
            CASE t4.int_div  WHEN 'First' THEN 3 WHEN 'Second' THEN 2 WHEN 'Third' THEN 1 ELSE 0 END +

            /* Graduation */

                GREATEST(
                CASE
                    WHEN t2.qual = 'Graduation' THEN
                        CASE t2.other_div
                            WHEN 'First'  THEN 3
                            WHEN 'Second' THEN 2
                            WHEN 'Third'  THEN 1
                            ELSE 0
                        END
                    ELSE 0
                END,

                /* Normal Graduation score */
                CASE t4.grad_div
                        WHEN 'First'  THEN 3
                        WHEN 'Second' THEN 2
                        WHEN 'Third'  THEN 1
                        ELSE 0
                END

            )+

            /* Post-Graduation */
                GREATEST(

                CASE
                    WHEN t2.qual = 'Post Graduation' THEN
                        CASE t2.other_div
                            WHEN 'First'  THEN 3
                            WHEN 'Second' THEN 2
                            WHEN 'Third'  THEN 1
                            ELSE 0
                        END
                    ELSE 0
                END,

                /* Normal Post Graduation score */
                CASE t4.pgrad_div
                        WHEN 'First'  THEN 3
                        WHEN 'Second' THEN 2
                        WHEN 'Third'  THEN 1
                        ELSE 0
                END
            )+

            IF(t5.sociology='Yes',1,0) +
            IF(t5.state_award='Yes',4,0) +
            IF(t5.national_award='Yes',6,0) +
            GREATEST(TIMESTAMPDIFF(YEAR,t3.doj,'2025-07-01')-10,0)
        ) AS aww_point_div,
        (

            /* High School */
                CASE
                    WHEN t1.high_status = 'अमान्य' THEN 0
                    ELSE CASE t1.high_div
                            WHEN 'First'  THEN 3
                            WHEN 'Second' THEN 2
                            WHEN 'Third'  THEN 1
                            ELSE 0
                        END
                END
                +
                /* Intermediate */
                CASE
                    WHEN t1.int_status = 'अमान्य' THEN 0
                    ELSE CASE t1.int_div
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
                    WHEN t2.qual = 'Graduation'
                        AND IFNULL(t2.cdpo_status,'') = 'अमान्य' THEN 0
                    WHEN t2.qual = 'Graduation' THEN
                        CASE t2.cdpo_div
                            WHEN 'First'  THEN 3
                            WHEN 'Second' THEN 2
                            WHEN 'Third'  THEN 1
                            ELSE 0
                        END
                    ELSE 0
                END,

                /* Normal Graduation score */
                CASE
                    WHEN t1.grad_status = 'अमान्य' THEN 0
                    ELSE CASE t1.grad_div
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
                    WHEN t2.qual = 'Post Graduation'
                        AND IFNULL(t2.cdpo_status,'') = 'अमान्य' THEN 0
                    WHEN t2.qual = 'Post Graduation' THEN
                        CASE t2.cdpo_div
                            WHEN 'First'  THEN 3
                            WHEN 'Second' THEN 2
                            WHEN 'Third'  THEN 1
                            ELSE 0
                        END
                    ELSE 0
                END,

                /* Normal Post Graduation score */
                CASE
                    WHEN t1.pgrad_status = 'अमान्य' THEN 0
                    ELSE CASE t1.pgrad_div
                        WHEN 'First'  THEN 3
                        WHEN 'Second' THEN 2
                        WHEN 'Third'  THEN 1
                        ELSE 0
                    END
                END

            )+

            IF(t1.cdpo_sociology='Yes',1,0) +

            IF(t1.state_award_status = 'अमान्य', 0,
                IF(t1.aww_state_award = 'Yes', 4, 0)
            )+
            IF(t1.national_award_status = 'अमान्य', 0,
                IF(t1.aww_national_award = 'Yes', 6, 0)
            )+
            GREATEST(TIMESTAMPDIFF(YEAR,t1.doj,'2025-07-01')-10,0)
        ) AS merit_point_div
        FROM aww_doc_verify AS t1
        LEFT JOIN aww_step2_other t2 ON t2.form_id = t1.form_id AND t2.qual IN ('Graduation','Post Graduation') 
        LEFT JOIN aww_step1 t3 ON t3.form_id = t1.form_id
        LEFT JOIN aww_step2 t4 ON t4.form_id = t1.form_id
        LEFT JOIN aww_step1_other t5 ON t5.form_id = t1.form_id
        LEFT JOIN aww_step3 t6 ON t6.form_id = t1.form_id
        LEFT JOIN aww_final_merit t7 ON t7.form_id = t1.form_id
        WHERE t1.doj <= '2015-07-01'
        AND t1.dob BETWEEN 
            DATE_SUB('2025-07-01', INTERVAL 59 YEAR)
            AND DATE_SUB('2025-07-01', INTERVAL 31 YEAR)
        and t7.decision_type='$fc_filter'
    ";

                                                // Step 3: Apply caste filter if exists
                                                if ($fc_caste !== '') {
                                                    $fc_caste_safe = mysqli_real_escape_string($con, $fc_caste);

                                                    if ($fc_caste === 'EWS') {
                                                        // EWS requires both caste + EWS flag
                                                        $sql .= " AND t7.fc_caste = 'EWS'";
                                                    } else {
                                                        // Normal caste filter
                                                        $sql .= " AND t7.fc_caste = '$fc_caste_safe'";
                                                    }
                                                } else {
                                                    $sql .= " AND t7.fc_caste = 'All'";
                                                }

                                                // if ($fc_caste == '' && $fc_cat == '') {
                                                //     $limit = 48;
                                                // } elseif ($fc_caste == '' && $fc_cat == 'Divyang') {
                                                //     $limit = 2;
                                                // } elseif ($fc_caste == '' && $fc_cat == 'Senani') {
                                                //     $limit = 1;
                                                // } elseif ($fc_caste == '' && $fc_cat == 'Andolan') {
                                                //     $limit = 6;
                                                // } elseif ($fc_caste == 'EWS' && $fc_cat == '') {
                                                //     $limit = 6;
                                                // } elseif ($fc_caste == 'OBC' && $fc_cat == '') {
                                                //     $limit = 9;
                                                // } elseif ($fc_caste == 'OBC' && $fc_cat == 'Andolan') {
                                                //     $limit = 1;
                                                // } elseif ($fc_caste == 'ST' && $fc_cat == '') {
                                                //     $limit = 4;
                                                // } elseif ($fc_caste == 'SC' && $fc_cat == '') {
                                                //     $limit = 10;
                                                // } elseif ($fc_caste == 'SC' && $fc_cat == 'Andolan') {
                                                //     $limit = 1;
                                                // }

                                                // Limit mapping
                                                $limits = [
                                                    '' => ['' => 48, 'Divyang' => 2, 'Senani' => 1, 'Andolan' => 6],
                                                    'EWS' => ['' => 6],
                                                    'OBC' => ['' => 9, 'Andolan' => 1],
                                                    'ST'  => ['' => 4],
                                                    'SC'  => ['' => 10, 'Andolan' => 1]
                                                ];

                                                $limit = (int)($limits[$fc_caste][$fc_cat] ?? 10);

                                                // Step 4: Apply special category filter
                                                if ($fc_cat !== '') {
                                                    switch ($fc_cat) {
                                                        case 'Divyang':
                                                            $sql .= " AND t7.fc_cat = 'Divyang'";
                                                            break;
                                                        case 'Senani':
                                                            $sql .= " AND t7.fc_cat = 'Senani'";
                                                            break;
                                                        case 'Andolan':
                                                            $sql .= " AND t7.fc_cat = 'Andolan'";
                                                            break;
                                                    }
                                                } else {
                                                    $sql .= " AND t7.fc_cat = 'All'";
                                                }

                                                $sql .= " ORDER BY
                                                        merit_point_div DESC,
                                                        t1.dob ASC Limit $limit";

                                                // Step 7: Execute safely
                                                $res = mysqli_query($con, $sql);
                                                if (!$res) {
                                                    die("Main Query Error: " . mysqli_error($con) . "<br>Query: " . $sql);
                                                }

                                                // Qualification function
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

                                                $statusMaster = [
                                                    'पूर्णतः सही' => [
                                                        'class' => 'text-success',
                                                        'icon'  => 'fa-check-circle'
                                                    ],
                                                    'जाँच योग्य' => [
                                                        'class' => 'text-info',
                                                        'icon'  => 'fa-search'
                                                    ],
                                                    'अपठनीय/त्रुटिपूर्ण' => [
                                                        'class' => 'text-warning',
                                                        'icon'  => 'fa-exclamation-triangle'
                                                    ],
                                                    'सुधार योग्य' => [
                                                        'class' => 'text-info',
                                                        'icon'  => 'fa-edit'
                                                    ],
                                                    'अमान्य' => [
                                                        'class' => 'text-danger',
                                                        'icon'  => 'fa-times-circle'
                                                    ],
                                                    'त्रुटिपूर्ण/अमान्य' => [
                                                        'class' => 'text-danger',
                                                        'icon'  => 'fa-times-circle'
                                                    ],
                                                    'त्रुटिपूर्ण' => [
                                                        'class' => 'text-danger',
                                                        'icon'  => 'fa-times-circle'
                                                    ],
                                                ];
                                                function renderStatus($status, $statusMaster)
                                                {
                                                    if (empty($status)) {
                                                        return '<span class="text-muted">—</span>';
                                                    }

                                                    if (isset($statusMaster[$status])) {
                                                        $class = $statusMaster[$status]['class'];
                                                        $icon  = $statusMaster[$status]['icon'];

                                                        return "<span class='{$class} fw-bold'>
                                                                <i class='fa {$icon}'></i> {$status}
                                                            </span>";
                                                    }

                                                    // fallback (unknown status)
                                                    return "<span class='text-secondary'>{$status}</span>";
                                                }

                                                function getDivisionScore($div)
                                                {
                                                    switch ($div) {
                                                        case 'First':
                                                            return 3;
                                                        case 'Second':
                                                            return 2;
                                                        case 'Third':
                                                            return 1;
                                                        default:
                                                            return 0;
                                                    }
                                                }

                                                ?>

                                                <h4 class="text-center text-danger m-3">
                                                    Filter By Caste Category :
                                                    <?= (!empty($fc_caste) ? $fc_caste : 'All Categories'); ?>
                                                    and Special Category :
                                                    <?= ($fc_cat != '' ? $fc_cat : 'All'); ?>
                                                    and Filter by :
                                                    <?= ($fc_filter == 'final_list' ? 'Approved' : ($fc_filter == 'reject_list' ? 'Rejected' : 'All')); ?>
                                                </h4>

                                                <!-- MAIN TABLE -->
                                                <div class="table-responsive">
                                                    <table id="datatable-buttons" class="table table-bordered table-striped align-middle text-center">
                                                        <thead class="table-primary">
                                                            <tr>
                                                                <th>S.No</th>
                                                                <th>View Details</th>
                                                                <th>District</th>
                                                                <th>Project</th>
                                                                <th>Sector</th>
                                                                <th>AWC Name</th>
                                                                <th>AWC Code</th>
                                                                <th>Mobile no.</th>
                                                                <th>Aadhar no.</th>
                                                                <th>AWW's Name Status</th>
                                                                <th>Aww's Name</th>
                                                                <th>Dob Status</th>
                                                                <th style="min-width: 125px;">DOB<br><small style="color:blue">(Age as on 1-July-2025)</small></th>
                                                                <th>DOJ Status</th>
                                                                <th style="min-width: 125px;">Service Time Period<br><small style="color:blue">(as on 1-July-2025)</small></th>
                                                                <th>Caste Category Status</th>
                                                                <th>Caste Category</th>
                                                                <th>EWS Status</th>
                                                                <th>EWS Category</th>
                                                                <th>PwD Status</th>
                                                                <th>Pwd</th>
                                                                <th>Dependent of Freedom Fighter Status</th>
                                                                <th>Dependent of Freedom Fighter</th>
                                                                <th>Rajya Andolankari/ Dependent Status</th>
                                                                <th>Rajya Andolankari/ Dependent</th>
                                                                <th>State Award Status</th>
                                                                <th>State Award</th>
                                                                <th>National Award Status</th>
                                                                <th>National Award</th>
                                                                <th>Highest Qualification</th>
                                                                <th>10th Div Status</th>
                                                                <th>10th Div (points)</th>
                                                                <th>12th Div Status</th>
                                                                <th>12th Div (points)</th>
                                                                <th>Graduation Status</th>
                                                                <th>Graduation (points)</th>
                                                                <th>Post-Graduation Status</th>
                                                                <th>Post-Graduation (points)</th>
                                                                <th>Sociology Status</th>
                                                                <th>Sociology</th>
                                                                <th>Ghoshna Letter Status</th>
                                                                <th>Ghoshna Letter</th>
                                                                <th>Experience Letter</th>
                                                                <th>Ghoshna Of CDPO</th>
                                                                <th>Service Period Points</th>
                                                                <th>Division Points</th>
                                                                <th>Final Decision</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $rt = 1;
                                                            $a = 1;

                                                            if (!$res) {
                                                                die("MySQL Query Error: " . mysqli_error($con) . "<br>Query: " . $sql);
                                                            }
                                                            while ($row = mysqli_fetch_assoc($res)):
                                                                $qualification = getQualification($row);

                                                                $rowStyle  = '';
                                                                $statusColumns = [
                                                                    'filer_name_status',
                                                                    'dob_status',
                                                                    'doj_status',
                                                                    'caste_status',
                                                                    'senani_status',
                                                                    'andolan_status',
                                                                    'state_award_status',
                                                                    'national_award_status',
                                                                    'divyang_status',
                                                                    'ews_status',
                                                                    'high_status',
                                                                    'int_status',
                                                                    'grad_status',
                                                                    'pgrad_status',
                                                                    'sociology_status',
                                                                    'ghoshna_status',
                                                                    'pp_status'
                                                                ];
                                                                $hasJanchYogya = false;

                                                                foreach ($statusColumns as $col) {
                                                                    if (!empty($row[$col])) {
                                                                        if ($row[$col] === 'जाँच योग्य') {
                                                                            $hasJanchYogya = true;
                                                                        }
                                                                    }
                                                                }
                                                                if ($hasJanchYogya) {
                                                                    $rowStyle = "background-color:#ffe0b3;"; // Orange
                                                                }

                                                                $filterApplied = false;

                                                                if (
                                                                    (isset($_POST['fc_caste']) && $_POST['fc_caste'] !== '') ||
                                                                    (isset($_POST['fc_cat']) && $_POST['fc_cat'] !== '')
                                                                ) {
                                                                    $filterApplied = true;
                                                                }
                                                                if ($filterApplied) {

                                                                    if ($_POST['fc_caste'] === 'EWS' && $row['ews_status'] === 'अमान्य') {
                                                                        $rowStyle = "background-color:#ffcccc;";
                                                                    }

                                                                    if (
                                                                        isset($_POST['fc_caste']) &&
                                                                        $_POST['fc_caste'] !== '' &&
                                                                        $_POST['fc_caste'] === $row['aww_caste_cat'] &&
                                                                        $row['caste_status'] === 'अमान्य'
                                                                    ) {
                                                                        $rowStyle = "background-color:#ffcccc;";
                                                                    }

                                                                    if ($_POST['fc_cat'] === 'Divyang' && $row['divyang_status'] === 'अमान्य') {
                                                                        $rowStyle = "background-color:#ffcccc;";
                                                                    }

                                                                    if ($_POST['fc_cat'] === 'Senani' && $row['senani_status'] === 'अमान्य') {
                                                                        $rowStyle = "background-color:#ffcccc;";
                                                                    }

                                                                    if ($_POST['fc_cat'] === 'Andolan' && $row['andolan_status'] === 'अमान्य') {
                                                                        $rowStyle = "background-color:#ffcccc;";
                                                                    }
                                                                }

                                                                if (
                                                                    (isset($_POST['fc_caste']) && $_POST['fc_caste'] !== '') ||
                                                                    (isset($_POST['fc_cat']) && $_POST['fc_cat'] !== '')
                                                                ) {
                                                                    if (empty($rowStyle)) {
                                                                        $rowStyle = "background-color:#d4edda;";
                                                                    }
                                                                }
                                                            ?>
                                                                <!-- <tr class="bg-subtle-primary"> -->
                                                                <!-- <tr style="<?= $rowStyle ?>"> -->
                                                                <tr>
                                                                    <td><?= $rt++ ?></td>

                                                                    <!-- View Form -->
                                                                    <td>
                                                                        <a href="step1_static_verify.php?form_id=<?php echo $row['form_id'] ?>"
                                                                            class="btn btn-primary" target="_blank">
                                                                            View verification remark
                                                                            <i class="fa fa-external-link" aria-hidden="true"></i>
                                                                        </a>
                                                                    </td>
                                                                    <td><?= htmlspecialchars($row['district']) ?></td>
                                                                    <td><?= htmlspecialchars($row['project_name']) ?></td>
                                                                    <td><?= htmlspecialchars($row['sector']) ?></td>
                                                                    <td><?= htmlspecialchars($row['awc_name']) ?></td>
                                                                    <td><?= htmlspecialchars($row['awc_code']) ?></td>

                                                                    <!-- Mobile -->
                                                                    <td><?= htmlspecialchars($row['filer_mob'] ?? '—') ?></td>

                                                                    <!-- Aadhaar -->
                                                                    <td><?= htmlspecialchars($row['adhar_no'] ?? '—') ?></td>

                                                                    <!-- Name Status -->
                                                                    <td><?= renderStatus($row['filer_name_status'], $statusMaster) ?></td>

                                                                    <!-- Worker Name -->
                                                                    <td><?= htmlspecialchars($row['filer_name']) ?></td>

                                                                    <!-- DOB Status -->
                                                                    <td><?= renderStatus($row['dob_status'], $statusMaster) ?></td>

                                                                    <!-- Age -->
                                                                    <td>
                                                                        <?= htmlspecialchars($row['dob']) ?><br>
                                                                        (
                                                                        <?php
                                                                        if (!empty($row['dob'])) {
                                                                            $dob  = new DateTime($row['dob']);
                                                                            $asOn = new DateTime('2025-07-01');
                                                                            $age  = $dob->diff($asOn);
                                                                            echo "{$age->y}Y {$age->m}M {$age->d}D";
                                                                        } else {
                                                                            echo '—';
                                                                        }
                                                                        ?>
                                                                        )
                                                                    </td>

                                                                    <!-- DOJ Status -->
                                                                    <td><?= renderStatus($row['doj_status'], $statusMaster) ?></td>

                                                                    <!-- Joining Period -->
                                                                    <td>
                                                                        <?= htmlspecialchars($row['doj']) ?><br>
                                                                        (
                                                                        <?php
                                                                        if (!empty($row['doj'])) {
                                                                            $doj  = new DateTime($row['doj']);
                                                                            $asOn = new DateTime('2025-07-01');
                                                                            $diff = $doj->diff($asOn);
                                                                            echo "{$diff->y}Y {$diff->m}M {$diff->d}D";
                                                                        } else {
                                                                            echo '—';
                                                                        }
                                                                        ?>
                                                                        )
                                                                    </td>

                                                                    <!-- Caste Status -->
                                                                    <td><?= renderStatus($row['caste_status'], $statusMaster) ?></td>

                                                                    <!-- Caste -->
                                                                    <td><?= htmlspecialchars($row['aww_caste_cat']) ?></td>

                                                                    <!-- EWS Status -->
                                                                    <td><?= renderStatus($row['ews_status'], $statusMaster) ?></td>

                                                                    <!-- EWS -->
                                                                    <td><?= htmlspecialchars($row['aww_is_ews']) ?></td>

                                                                    <!-- Divyang Status -->
                                                                    <td><?= renderStatus($row['divyang_status'], $statusMaster) ?></td>

                                                                    <!-- Divyang -->
                                                                    <td><?= htmlspecialchars($row['aww_divyang']) ?></td>

                                                                    <!-- Senani Status -->
                                                                    <td><?= renderStatus($row['senani_status'], $statusMaster) ?></td>

                                                                    <!-- Senani -->
                                                                    <td><?= htmlspecialchars($row['aww_senani']) ?></td>

                                                                    <!-- Andolan Status -->
                                                                    <td><?= renderStatus($row['andolan_status'], $statusMaster) ?></td>

                                                                    <!-- Andolan -->
                                                                    <td><?= htmlspecialchars($row['aww_andolan']) ?></td>

                                                                    <!-- State Award Status -->
                                                                    <td><?= renderStatus($row['state_award_status'], $statusMaster) ?></td>

                                                                    <!-- State Award -->
                                                                    <td><?= htmlspecialchars($row['aww_state_award']) ?></td>

                                                                    <!-- National Award Status -->
                                                                    <td><?= renderStatus($row['national_award_status'], $statusMaster) ?></td>

                                                                    <!-- National Award -->
                                                                    <td><?= htmlspecialchars($row['aww_national_award']) ?></td>

                                                                    <!-- Highest Qualification -->
                                                                    <td><?= getQualification($row) ?></td>

                                                                    <!-- 10th Status -->
                                                                    <td><?= renderStatus($row['high_status'], $statusMaster) ?></td>

                                                                    <!-- 10th Division -->
                                                                    <td><?= htmlspecialchars($row['high_div']) ?></td>

                                                                    <!-- 12th Status -->
                                                                    <td><?= renderStatus($row['int_status'], $statusMaster) ?></td>

                                                                    <!-- 12th Division -->
                                                                    <td><?= htmlspecialchars($row['int_div']) ?></td>

                                                                    <!-- Graduation Status -->
                                                                    <td><?= renderStatus($row['grad_status'], $statusMaster) ?></td>

                                                                    <!-- Graduation Division -->
                                                                    <?php
                                                                    /* CDPO Graduation */
                                                                    $cdpoGradScore = 0;
                                                                    if ($row['qual'] == 'Graduation') {
                                                                        if (!empty($row['cdpo_status']) && $row['cdpo_status'] == 'अमान्य') {
                                                                            $cdpoGradScore = 0;
                                                                        } else {
                                                                            $cdpoGradScore = getDivisionScore($row['cdpo_div']);
                                                                        }
                                                                    }

                                                                    /* Normal Graduation */
                                                                    $normalGradScore = 0;
                                                                    if ($row['grad_status'] != 'अमान्य') {
                                                                        $normalGradScore = getDivisionScore($row['grad_div']);
                                                                    }

                                                                    /* Compare and show greatest */
                                                                    if ($cdpoGradScore >= $normalGradScore) {
                                                                        $finalGradDiv = $row['cdpo_div'];
                                                                    } else {
                                                                        $finalGradDiv = $row['grad_div'];
                                                                    }
                                                                    ?>

                                                                    <td><?= htmlspecialchars($finalGradDiv) ?></td>


                                                                    <!-- Post Graduation Status -->
                                                                    <td><?= renderStatus($row['pgrad_status'], $statusMaster) ?></td>

                                                                    <!-- Post Graduation Division -->
                                                                    <?php
                                                                    /* CDPO Post Graduation */
                                                                    $cdpoPgradScore = 0;
                                                                    if ($row['qual'] == 'Post Graduation') {
                                                                        if (!empty($row['cdpo_status']) && $row['cdpo_status'] == 'अमान्य') {
                                                                            $cdpoPgradScore = 0;
                                                                        } else {
                                                                            $cdpoPgradScore = getDivisionScore($row['cdpo_div']);
                                                                        }
                                                                    }

                                                                    /* Normal Post Graduation */
                                                                    $normalPgradScore = 0;
                                                                    if ($row['pgrad_status'] != 'अमान्य') {
                                                                        $normalPgradScore = getDivisionScore($row['pgrad_div']);
                                                                    }

                                                                    /* Compare and show greatest */
                                                                    if ($cdpoPgradScore >= $normalPgradScore) {
                                                                        $finalPgradDiv = $row['cdpo_div'];
                                                                    } else {
                                                                        $finalPgradDiv = $row['pgrad_div'];
                                                                    }
                                                                    ?>

                                                                    <td><?= htmlspecialchars($finalPgradDiv) ?></td>


                                                                    <!-- Sociology Status -->
                                                                    <td><?= renderStatus($row['sociology_status'], $statusMaster) ?></td>

                                                                    <!-- Sociology -->
                                                                    <td><?= htmlspecialchars($row['cdpo_sociology']) ?></td>

                                                                    <!-- Ghoshna Letter Status -->
                                                                    <td><?= renderStatus($row['ghoshna_status'], $statusMaster) ?></td>


                                                                    <!-- Ghoshna Letter -->
                                                                    <td>
                                                                        <?php if (!empty($row['cdpo_ghoshna_img'])): ?>
                                                                            <a href="../assets/aww_doc/<?= htmlspecialchars($row['cdpo_ghoshna_img']) ?>"
                                                                                target="_blank"
                                                                                class="d-block text-center small mt-1">
                                                                                View Full <i class="fa fa-external-link"></i>
                                                                            </a>
                                                                        <?php else: ?>
                                                                            <span class="text-muted">-</span>
                                                                        <?php endif; ?>
                                                                    </td>

                                                                    <!-- Experience Letter -->
                                                                    <td>
                                                                        <?php if (!empty($row['cdpo_exp_img'])): ?>
                                                                            <a href="../assets/aww_doc/<?= htmlspecialchars($row['cdpo_exp_img']) ?>"
                                                                                target="_blank"
                                                                                class="d-block text-center small mt-1">
                                                                                View Full <i class="fa fa-external-link"></i>
                                                                            </a>
                                                                        <?php else: ?>
                                                                            <span class="text-muted">-</span>
                                                                        <?php endif; ?>
                                                                    </td>

                                                                    <!-- CDPO Ghoshna Letter -->
                                                                    <td>
                                                                        <?php if (!empty($row['final_ghoshna_by_cdpo_img'])): ?>
                                                                            <a href="../assets/aww_doc/<?= htmlspecialchars($row['final_ghoshna_by_cdpo_img']) ?>"
                                                                                target="_blank"
                                                                                class="d-block text-center small mt-1">
                                                                                View Full <i class="fa fa-external-link"></i>
                                                                            </a>
                                                                        <?php else: ?>
                                                                            <span class="text-muted">-</span>
                                                                        <?php endif; ?>
                                                                    </td>


                                                                    <!-- Joining Points -->
                                                                    <td><?= max(($diff->y ?? 0) - 10, 0) ?></td>

                                                                    <!-- Total Merit -->
                                                                    <td><strong><?= $row['merit_point_div'] ?></strong></td>
                                                                    <td style="min-width:180px;">
                                                                        <?php
                                                                        if ($row['decision_type'] == 'final_list') {
                                                                            $class = "text-success";
                                                                        } else {
                                                                            $class = "text-danger";
                                                                        }
                                                                        ?>
                                                                        <p class=<?= $class; ?>>
                                                                            <?php echo $row['decision_text']; ?>
                                                                        </p>
                                                                    </td>

                                                                </tr>
                                                            <?php endwhile; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                    <?php }
                                    ?>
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