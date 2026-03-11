<!doctype html>
<html lang="en">

<?php require 'head.php'; ?>
<style>
    .table-scroll {
        /* max-height: 700px; */
        overflow-y: auto;
        position: relative;
    }

    .red {
        background-color: #ffcccc;
    }

    .orange {
        background-color: #ffe5b4;
    }

    .green {
        background-color: #d4edda;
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
                                            <label class="visually-hidden">Choose Limit</label>
                                            <select name="fc_limit" id="limit" class="form-control">
                                                <option selected disabled>Filter Limit</option>
                                                <option value="0-1500">0-1500</option>
                                                <option value="1500-3000">1500-3000</option>
                                                <option value="3000-4500">3000-4500</option>
                                                <option value="4500-6000">4500-6000</option>
                                                <option value="6000-7500">6000-7500</option>
                                                <option value="7500-9000">7500-9000</option>
                                            </select>
                                        </div>

                                        <div class="col-auto">
                                            <button type="submit" name="filter_d"
                                                class="btn btn-primary">Submit</button>
                                        </div>
                                    </form>
                                    <?php
                                    if (isset($_POST['filter_d'])) {
                                        $fc_cat = $_POST['fc_cat'];
                                        $fc_caste = $_POST['fc_caste'];
                                        $fc_limit = $_POST['fc_limit'];
                                        // list($offset, $limit) = explode('-', $fc_limit);

                                        list($start, $end) = explode('-', $fc_limit);
                                        $offset = (int)$start;
                                        $limit  = (int)$end - (int)$start;

                                    ?>
                                        <div class="table-responsive">
                                            <div class="table-scroll">
                                                <?php
                                                if ($fc_caste == '') {
                                                    // All categories
                                                    $sql_vacancy = "SELECT SUM(tot_vacancy) AS tot_vacancy FROM aww_vacancy_details";
                                                } else {
                                                    // Specific caste
                                                    $fc_caste_safe = mysqli_real_escape_string($con, $fc_caste);
                                                    $sql_vacancy = "
                                                        SELECT SUM(tot_vacancy) AS tot_vacancy 
                                                        FROM aww_vacancy_details 
                                                        WHERE category = '$fc_caste_safe'
                                                    ";
                                                }


                                                $result_vacancy = mysqli_query($con, $sql_vacancy) or die('MySQL Error: ' . mysqli_error($con));
                                                while ($row_vacancy = mysqli_fetch_array($result_vacancy)) {
                                                    $tot_vacancy = (int)($row_vacancy['tot_vacancy'] * 5);
                                                }

                                                $sql_final = "select form_id, new_form_id from aww_final_step";
                                                $result_final = mysqli_query($con, $sql_final) or die('MySQL Error: ' . mysqli_error($con));
                                                while ($row_final = mysqli_fetch_array($result_final)) {
                                                    $form_id_final = $row_final['form_id'];
                                                    $new_form_id = $row_final['new_form_id'];
                                                }

                                                function div_point($div)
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


                                                // Step 2: Build main query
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
                IF(IFNULL(t2.high_per,0)>=60,3,IF(IFNULL(t2.high_per,0)>=45,2,IF(IFNULL(t2.high_per,0)>0,1,0))) +
                IF(IFNULL(t2.int_per,0)>=60,3,IF(IFNULL(t2.int_per,0)>=45,2,IF(IFNULL(t2.int_per,0)>0,1,0))) +
                IF(IFNULL(t2.grad_per,0)>=60,3,IF(IFNULL(t2.grad_per,0)>=48,2,IF(IFNULL(t2.grad_per,0)>0,1,0))) +
                IF(IFNULL(t2.pgrad_per,0)>=60,3,IF(IFNULL(t2.pgrad_per,0)>=48,2,IF(IFNULL(t2.pgrad_per,0)>0,1,0))) +
                IF(t4.sociology='Yes',1,0) +
                IF(t4.state_award='Yes',4,0) +
                IF(t4.national_award='Yes',6,0) +
                GREATEST(TIMESTAMPDIFF(YEAR, t1.doj, '2025-07-01') - 10, 0)
            ) AS merit_point_per,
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
        ) AS cdpo_verify_merit_point_div,
         CASE
    WHEN (
        IFNULL(t6.senani_status,'') = 'अमान्य' OR
        IFNULL(t6.andolan_status,'') = 'अमान्य' OR
        IFNULL(t6.divyang_status,'') = 'अमान्य' OR
        IFNULL(t6.ews_status,'') = 'अमान्य' OR
        IFNULL(t6.caste_status,'') = 'अमान्य'
    ) THEN 'red'

    WHEN (
        IFNULL(t6.filer_name_status,'') = 'जाँच योग्य' OR
        IFNULL(t6.dob_status,'') = 'जाँच योग्य' OR
        IFNULL(t6.doj_status,'') = 'जाँच योग्य' OR
        IFNULL(t6.state_award_status,'') = 'जाँच योग्य' OR
        IFNULL(t6.national_award_status,'') = 'जाँच योग्य' OR
        IFNULL(t6.senani_status,'') = 'जाँच योग्य' OR
        IFNULL(t6.andolan_status,'') = 'जाँच योग्य' OR
        IFNULL(t6.divyang_status,'') = 'जाँच योग्य' OR
        IFNULL(t6.ews_status,'') = 'जाँच योग्य' OR
        IFNULL(t6.caste_status,'') = 'जाँच योग्य' OR
        IFNULL(t6.high_status,'') = 'जाँच योग्य' OR
        IFNULL(t6.int_status,'') = 'जाँच योग्य' OR
        IFNULL(t6.grad_status,'') = 'जाँच योग्य' OR
        IFNULL(t6.pgrad_status,'') = 'जाँच योग्य' OR
        IFNULL(t6.sociology_status,'') = 'जाँच योग्य' OR
        IFNULL(t6.ghoshna_status,'') = 'जाँच योग्य' OR
        IFNULL(t6.pp_status,'') = 'जाँच योग्य'
    ) THEN 'orange'

    ELSE 'green'
END AS row_color

        FROM aww_step1 AS t1
        JOIN aww_step3 t3 
        ON t3.form_id = t1.form_id 
        AND t3.status IN ('Final', 'Step3')
        LEFT JOIN aww_step2 AS t2 ON t2.form_id = t1.form_id
        LEFT JOIN aww_step1_other AS t4 ON t4.form_id = t1.form_id
        LEFT JOIN aww_final_step AS t5 ON t5.form_id = t1.form_id
        LEFT JOIN aww_doc_verify AS t6 ON t6.form_id = t1.form_id
        LEFT JOIN aww_step2_other AS t7 ON t7.form_id = t1.form_id AND t7.qual IN ('Graduation','Post Graduation')
        WHERE t2.grad_per IS NOT NULL
        AND t2.grad_per NOT IN ('', '0', '0.00')
        AND t1.status != 'Hide'
        AND COALESCE(NULLIF(t6.doj,''), t1.doj) <= '2015-07-01'

    AND COALESCE(NULLIF(t6.dob,''), t1.dob) BETWEEN
        DATE_SUB('2025-07-01', INTERVAL 59 YEAR)
        AND DATE_SUB('2025-07-01', INTERVAL 31 YEAR)
    ";

                                                // Step 3: Apply caste filter if exists
                                                if ($fc_caste !== '') {
                                                    $fc_caste_safe = mysqli_real_escape_string($con, $fc_caste);

                                                    if ($fc_caste === 'EWS') {
                                                        // EWS requires both caste + EWS flag
                                                        $sql .= " AND t3.is_ews = 'Yes'";
                                                    } else {
                                                        // Normal caste filter
                                                        $sql .= " AND t1.caste_cat = '$fc_caste_safe'";
                                                    }
                                                }


                                                // Step 4: Apply special category filter
                                                if ($fc_cat !== '') {
                                                    switch ($fc_cat) {
                                                        case 'Divyang':
                                                            $sql .= " AND t4.divyang != 'No' AND t4.senani = 'No' AND t4.andolan = 'No'";
                                                            break;
                                                        case 'Senani':
                                                            $sql .= " AND t4.senani = 'Yes' AND t4.divyang = 'No' AND t4.andolan = 'No'";
                                                            break;
                                                        case 'Andolan':
                                                            $sql .= " AND t4.andolan = 'Yes' AND t4.divyang = 'No' AND t4.senani = 'No'";
                                                            break;
                                                    }
                                                }

                                                // $sql .= " ORDER BY
                                                //                     cdpo_verify_merit_point_div DESC,
                                                //                     t6.dob ASC LIMIT $offset,$limit";

                                                $sql .= " ORDER BY
                                                                    cdpo_verify_merit_point_div DESC,
                                                                    COALESCE(NULLIF(t6.dob,''), t1.dob) ASC
                                                                    LIMIT $offset, $limit";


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
                                                ?>

                                                <h4 class="text-center text-danger mt-3 mb-3">
                                                    Filter By Caste Category : <?= (!empty($fc_caste) ? $fc_caste : 'All Categories'); ?>
                                                    and Special Category : <?= ($fc_cat != '' ? $fc_cat : 'All'); ?>
                                                    and limit set from <?= $start; ?> To <?= $end; ?>
                                                </h4>

                                                <h5 class="text-center mt-2 mb-4 d-flex justify-content-center align-items-center gap-4 flex-wrap">
                                                    <!-- <span class="d-flex align-items-center gap-2">
                                                        <strong>Denied To promotion</strong>
                                                        <span style="width:18px;height:14px;background-color:#0000ff2b;border:1px solid #0000ff2b;display:inline-block;"></span>
                                                    </span> -->
                                                    <span class="d-flex align-items-center gap-2">
                                                        <strong>अमान्य</strong>
                                                        <span style="width:18px;height:14px;background-color:#ffcccc;border:1px solid #ffcccc;display:inline-block;"></span>
                                                    </span>

                                                    <span class="d-flex align-items-center gap-2">
                                                        <strong>जाँच योग्य</strong>
                                                        <span style="width:18px;height:14px;background-color:#ffe5b4;border:1px solid #ffe5b4;display:inline-block;"></span>
                                                    </span>

                                                    <span class="d-flex align-items-center gap-2">
                                                        <strong>सुधार योग्य, पूर्णतः सही, अपठनीय</strong>
                                                        <span style="width:18px;height:14px;background-color:#d4edda;border:1px solid #d4edda;display:inline-block;"></span>
                                                    </span>

                                                    <!-- <span class="d-flex align-items-center gap-2">
                                                        <strong>Application without Declaration</strong>
                                                        <span style="width:18px;height:14px;background-color:#f8d7da;border:1px solid #e0b873;display:inline-block;"></span>
                                                    </span> -->

                                                    <!-- <span class="d-flex align-items-center gap-2">
                                                        <strong>Application not in 5%</strong>
                                                        <span style="width:18px;height:14px;background-color:#e0e0e0;border:1px solid #bdbdbd;display:inline-block;"></span>
                                                    </span> -->
                                                </h5>

                                                <!-- MAIN TABLE -->
                                                <div class="table-responsive">
                                                    <table id="datatable-buttons" class="table table-bordered table-striped align-middle text-center">
                                                        <thead class="table-primary">
                                                            <tr>
                                                                <th>S.No</th>
                                                                <th>Form Type</th>
                                                                <th>Status</th>
                                                                <th>View Form</th>
                                                                <th>District</th>
                                                                <th>Project</th>
                                                                <th>Sector</th>
                                                                <th>AWC Name</th>
                                                                <th>AWC Code</th>
                                                                <th>AWW's Name</th>
                                                                <th>Mobile no.</th>
                                                                <th>DOB<br><small style="color:blue">(Age as on 1-July-2025)</small></th>
                                                                <th>DOJ</th>
                                                                <th>Service Period<br><small style="color:blue">(as on 1-July-2025)</small></th>
                                                                <th>Aadhar no.</th>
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
                                                                <th>Initial Score as per Percentage</th>
                                                                <th>Score as per Candidate</th>
                                                                <th>Merit Score after Verification</th>
                                                                <th>Details of Verification done by CDPO</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $rt = 1;

                                                            if (!$res) {
                                                                die("MySQL Query Error: " . mysqli_error($con) . "<br>Query: " . $sql);
                                                            }
                                                            while ($row = mysqli_fetch_assoc($res)):
                                                                $qualification = getQualification($row);
                                                            ?>
                                                                <?php
                                                                $rowColor = "";
                                                                $statusText = "";
                                                                $statusText1 = "";
                                                                $view_verification = "";

                                                                if (!empty($row['cdpo_verify_list'])) {

                                                                    $view_verification = '
                                                                            <a href="step1_static_verify.php?form_id=' . $row['form_id'] . '" 
                                                                                class="btn btn-primary" target="_blank">
                                                                                View verification
                                                                                <i class="fa fa-external-link" aria-hidden="true"></i>
                                                                            </a>';
                                                                }

                                                                // checking forwarding 
                                                                if (!empty($row['final_ghoshna_by_cdpo_img']) && !empty($row['cdpo_verify_list'])) {
                                                                    $statusText1 = "(Forwarded to Dir)";
                                                                } elseif (!empty($row['cdpo_verify_list'])) {
                                                                    $statusText1 = "<span style='color:red;'>(Forwarded Pending)</span>";
                                                                } else {
                                                                    $statusText1 = "-";
                                                                }

                                                                // Rule 3: after 415 rows → GREY
                                                                // if ($rt > 415) {
                                                                //     $rowColor = "style='background-color:#e0e0e0;'";
                                                                //     $statusText = "Count: $rt (After 415)";
                                                                // }
                                                                // Rule 1: form_id exists in aww_final_step → ORANGE
                                                                if (!empty($row['final_form_exists'])) {
                                                                    // $rowColor = "style='background-color:#ffe5b4;'";
                                                                    $statusText = "Count: $rt (Declaration Submitted by Candidate)";
                                                                }
                                                                // Rule 1: Denied to Promotion → Violet
                                                                // elseif ($row['is_sup'] == 'No') {
                                                                //     $rowColor = "style='background-color:#0000ff2b;'";
                                                                //     $statusText = "Count: $rt (Denied To Promotion)";
                                                                // }
                                                                // Rule 2: form_id NOT in aww_final_step → RED
                                                                elseif (!empty($row['cdpo_ghoshna_img'])) {
                                                                    // $rowColor = "style='background-color:#ffe5b4;'";
                                                                    // $rowColor = "style='background-color:#f8d7da;'";
                                                                    $statusText = "Count: $rt (Declaration Uploaded by CDPO)";
                                                                } else {
                                                                    // $rowColor = "style='background-color:#f8d7da;'";
                                                                    $statusText = "Count: $rt (Declaration Not Filled)";
                                                                }
                                                                ?>

                                                                <!-- <tr class="<?= $row['row_color'] ?>"> -->
                                                                <tr style="<?php
                                                                            if (!empty($row['cdpo_verify_list'])) {
                                                                                if ($row['row_color'] == 'red') echo 'background:#ffcccc;';
                                                                                elseif ($row['row_color'] == 'orange') echo 'background:#ffe5b4;';
                                                                                else echo 'background:#d4edda;';
                                                                            }
                                                                            ?>
                                                                            ">

                                                                    <td><?= $rt++ ?></td>
                                                                    <td><?= $statusText ?></td>
                                                                    <td><?= $statusText1 ?></td>
                                                                    <td>
                                                                        <a href="aww_preview_final.php?form_id=<?= urlencode($row['form_id']) ?>" class="btn btn-primary btn-sm" target="_blank">
                                                                            view form <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                    </td>
                                                                    <td><?= htmlspecialchars($row['district']) ?></td>
                                                                    <td><?= htmlspecialchars($row['project_name']) ?></td>
                                                                    <td><?= htmlspecialchars($row['sector']) ?></td>
                                                                    <td><?= htmlspecialchars($row['awc_name']) ?></td>
                                                                    <td><?= htmlspecialchars($row['awc_code']) ?></td>
                                                                    <td>
                                                                        <?= htmlspecialchars($row['filer_name_t6'] ?: ($row['filer_name'] ?? '')) ?>
                                                                    </td>
                                                                    <td><?= htmlspecialchars($row['filer_mob']) ?></td>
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


                                                                    <td><?= htmlspecialchars($row['adhar_no']) ?></td>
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

                                                                    // Intermediate
                                                                    $int_point = (
                                                                        $row['int_status'] === 'अमान्य'
                                                                    ) ? 0 : div_point($row['int_div_t6'] ?? '');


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

                                                                    // $high_point  = ($row['high_div'] === 'First')  ? 3 : (($row['high_div'] === 'Second')  ? 2 : (($row['high_div'] === 'Third')  ? 1 : 0));
                                                                    // $int_point   = ($row['int_div'] === 'First')   ? 3 : (($row['int_div'] === 'Second')   ? 2 : (($row['int_div'] === 'Third')   ? 1 : 0));
                                                                    // $grad_point  = ($row['grad_div'] === 'First')  ? 3 : (($row['grad_div'] === 'Second')  ? 2 : (($row['grad_div'] === 'Third')  ? 1 : 0));
                                                                    // $pgrad_point = ($row['pgrad_div'] === 'First') ? 3 : (($row['pgrad_div'] === 'Second') ? 2 : (($row['pgrad_div'] === 'Third') ? 1 : 0));

                                                                    $soc_point  = ($row['cdpo_sociology'] == 'Yes') ? 1 : 0;
                                                                    $state_award = (
                                                                        $row['state_award_status'] !== 'अमान्य' &&
                                                                        $row['aww_state_award'] === 'Yes'
                                                                    ) ? 4 : 0;

                                                                    $national_award = (
                                                                        $row['national_award_status'] !== 'अमान्य' &&
                                                                        $row['aww_national_award'] === 'Yes'
                                                                    ) ? 6 : 0;
                                                                    $merit_point = $high_point + $int_point + $grad_point + $pgrad_point + $j_point + $soc_point + $state_award + $national_award;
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
                                                                        <span style="<?= $style ?>">
                                                                            <?= htmlspecialchars($high_per_t6) ?>%
                                                                            <small style="color:green;">(<?= $high_point ?>)</small><br>
                                                                            [<?= htmlspecialchars($high_div_t6) ?>]
                                                                        </span>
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
                                                                        <span style="<?= $int_style ?>">
                                                                            <?= htmlspecialchars($int_per_t6) ?>%
                                                                            <small style="color:green;">(<?= $int_point ?>)</small><br>
                                                                            [<?= htmlspecialchars($int_div_t6) ?>]
                                                                        </span>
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
                                                                        <strong style="color:green;">
                                                                            <?= $usedGrad['type'] ?> (Used)
                                                                        </strong><br>
                                                                        <?= $usedGrad['per'] ?>%
                                                                        <small style="color:green;">(<?= $usedGrad['pt'] ?>)</small><br>
                                                                        [<?= $usedGrad['div'] ?: '-' ?>]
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
                                                                        <strong style="color:green;">
                                                                            <?= $usedPGrad['type'] ?> (Used)
                                                                        </strong><br>
                                                                        <?= $usedPGrad['per'] ?>%
                                                                        <small style="color:green;">(<?= $usedPGrad['pt'] ?>)</small><br>
                                                                        [<?= $usedPGrad['div'] ?: '-' ?>]
                                                                    </td>

                                                                    <!-- <td><?= $row['pgrad_per_t6'] ?>% <small style="color:green;">(<?= $pgrad_point ?>)</small><br>
                                                                        [<?= $row['pgrad_div_t6'] ?>]
                                                                    </td> -->
                                                                    <!-- <td><?= $row['cdpo_sociology'] ?> <small style="color:green;">(<?= $soc_point ?>)</small></td> -->
                                                                    <td>
                                                                        <?= htmlspecialchars($row['cdpo_sociology'] ?: ($row['sociology'] ?? '')) ?>
                                                                        <small style="color:green;">(<?= $soc_point ?>)</small>
                                                                    </td>
                                                                    <?php
                                                                    // $aww_state_award  = $row['aww_state_award'];
                                                                    // if ($row['state_award_status'] == 'अमान्य') {
                                                                    //     $aww_state_award = 'No';
                                                                    // }
                                                                    ?>
                                                                    <td><?= showYesNo($row['state_award'], $row['aww_state_award'], $row['state_award_status']) ?>
                                                                        <small style="color:green;">(<?= $state_award ?>)</small>
                                                                    </td>

                                                                    <!-- <td><?= $aww_state_award; ?> <small style="color:green;">(<?= $state_award ?>)</small></td> -->
                                                                    <?php
                                                                    // $aww_national_award  = $row['aww_national_award'];
                                                                    // if ($row['national_award_status'] == 'अमान्य') {
                                                                    //     $aww_national_award = 'No';
                                                                    // }
                                                                    ?>
                                                                    <td><?= showYesNo($row['national_award'], $row['aww_national_award'], $row['national_award_status']) ?>
                                                                        <small style="color:green;">(<?= $national_award ?>)</small>
                                                                    </td>
                                                                    <!-- <td><?= $aww_national_award ?> <small style="color:green;">(<?= $national_award ?>)</small></td> -->
                                                                    <td><small style="color:green;"><?= $j_point ?></small></td>
                                                                    <td><?= $row['merit_point_per'] ?></td>
                                                                    <td><?php
                                                                        if ($row['merit_point_div'] != $row['cdpo_verify_merit_point_div']) { ?>
                                                                            <small style="color:red;"><?php echo $row['merit_point_div'] ?></small>
                                                                        <?php } else {
                                                                        ?>
                                                                            <?php echo $row['merit_point_div']; ?>
                                                                        <?php } ?>
                                                                    </td>
                                                                    <td><?= $row['cdpo_verify_merit_point_div']; ?><br>
                                                                        <!-- <?= $merit_point ?> -->
                                                                    </td>
                                                                    <td><?= $view_verification ?></td>
                                                                </tr>
                                                            <?php endwhile; ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </div>

                                    <?php } ?>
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