<!doctype html>
<html lang="en">

<?php require 'head.php'; ?>
<style>
    .table-scroll {
        /* max-height: 700px; */
        overflow-y: auto;
        position: relative;
    }
</style>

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
                        <div class="col-xl-12 col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-5">
                                        <div class="avatar-md flex-shrink-0">
                                            <span class="avatar-title bg-subtle-primary text-primary rounded fs-2">
                                                <i class="ri-user-follow-fill"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3">Add vacancy Details for AWW to Supervisor (2025-26)</h3>
                                        </div>
                                    </div>


                                    <!-- MAIN TABLE -->
                                    <form method="POST" action="">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped text-center align-middle">

                                                <thead class="table-primary">
                                                    <tr>
                                                        <th>क्रम</th>
                                                        <th>संवर्ग</th>
                                                        <th>सम्बंधित श्रेणी के रिक्त पदों की संख्या</th>
                                                        <th>स्वतंत्रता संग्राम सेनानी (02%)</th>
                                                        <th>भूतपूर्व सैनिक (05%)</th>
                                                        <th>विकलांग (04%)</th>
                                                        <th>विशिष्ठ खिलाडी (04%)</th>
                                                        <th>उत्तराखंड राज्य आन्दोलनकारी (10%)</th>
                                                        <th>क्षैतिज आरक्षण से भिन्न रिक्त पद</th>
                                                        <th>योग</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    <?php
                                                    $dbData = [];
                                                    $count = 0;

                                                    $sql = "SELECT * FROM aww_vacancy_details WHERE fin_year='2025-26'";
                                                    $result = mysqli_query($con, $sql);

                                                    while ($row = mysqli_fetch_assoc($result)) {
                                                        $dbData[$row['category']] = [
                                                            $row['tot_vacancy'],  // सम्बंधित श्रेणी के रिक्त पदों की संख्या
                                                            $row['senani'],
                                                            $row['ret_army'],
                                                            $row['divyang'],
                                                            $row['player'],
                                                            $row['andolan'],
                                                            $row['rem_vacancy']  // क्षैतिज आरक्षण से भिन्न रिक्त पद (calculated)
                                                        ];
                                                        $count++;
                                                    }

                                                    $categories = [
                                                        'SC' => 'अनुसूचित जाति',
                                                        'ST' => 'अनुसूचित जन जाति',
                                                        'OBC' => 'पिछड़ी जाति',
                                                        'EWS' => 'आर्थिक रूप से कमजोर वर्ग',
                                                        'UR' => 'अनारक्षित'
                                                    ];

                                                    $sr = 1;
                                                    foreach ($categories as $key => $label):
                                                        $vals = $dbData[$key] ?? array_fill(0, 7, 0);
                                                    ?>
                                                        <tr>
                                                            <td><?= $sr++ ?></td>
                                                            <td><?= $label ?></td>

                                                            <input type="hidden" name="category[]" value="<?= $key ?>">

                                                            <!-- Editable inputs -->
                                                            <td><input type="number" name="data[<?= $key ?>][]" value="<?= $vals[0] ?>" class="form-control data-cell text-center" data-col="0"></td>
                                                            <td><input type="number" name="data[<?= $key ?>][]" value="<?= $vals[1] ?>" class="form-control data-cell text-center" data-col="1"></td>
                                                            <td><input type="number" name="data[<?= $key ?>][]" value="<?= $vals[2] ?>" class="form-control data-cell text-center" data-col="2"></td>
                                                            <td><input type="number" name="data[<?= $key ?>][]" value="<?= $vals[3] ?>" class="form-control data-cell text-center" data-col="3"></td>
                                                            <td><input type="number" name="data[<?= $key ?>][]" value="<?= $vals[4] ?>" class="form-control data-cell text-center" data-col="4"></td>
                                                            <td><input type="number" name="data[<?= $key ?>][]" value="<?= $vals[5] ?>" class="form-control data-cell text-center" data-col="5"></td>

                                                            <!-- Calculated horizontal vacancy -->
                                                            <td class="calculated-cell text-center fw-bold">0</td>

                                                            <!-- योग column -->
                                                            <td class="grand-total text-center fw-bold">0</td>
                                                        </tr>
                                                    <?php endforeach; ?>

                                                    <!-- Totals row -->
                                                    <tr class="table-secondary fw-bold">
                                                        <td colspan="2">योग</td>
                                                        <?php for ($i = 0; $i < 8; $i++): ?>
                                                            <td class="total-col" data-col="<?= $i ?>">0</td>
                                                        <?php endfor; ?>
                                                    </tr>
                                                </tbody>

                                            </table>
                                        </div>

                                        <div class="text-center mt-3">
                                            <?php if ($count == 0) { ?>
                                                <button type="submit" name="add_vacancy" class="btn btn-success px-4">💾 Save Data</button>
                                            <?php } else { ?>
                                                <button type="submit" name="update_vacancy" class="btn btn-warning px-4">💾 Update Data</button>
                                            <?php } ?>
                                        </div>
                                    </form>

                                    <script>
                                        function calculateHorizontalAndTotal() {
                                            const rows = document.querySelectorAll('tbody tr:not(.table-secondary)');

                                            let colTotals = Array(8).fill(0); // 8 numeric columns including calculated
                                            rows.forEach(tr => {
                                                const senani = parseInt(tr.querySelector('input[data-col="1"]').value) || 0;
                                                const retArmy = parseInt(tr.querySelector('input[data-col="2"]').value) || 0;
                                                const divyang = parseInt(tr.querySelector('input[data-col="3"]').value) || 0;
                                                const player = parseInt(tr.querySelector('input[data-col="4"]').value) || 0;
                                                const andolan = parseInt(tr.querySelector('input[data-col="5"]').value) || 0;
                                                const totalPosts = parseInt(tr.querySelector('input[data-col="0"]').value) || 0;

                                                // क्षैतिज आरक्षण से भिन्न रिक्त पद
                                                const horizontalVacancy = totalPosts - (senani + retArmy + divyang + player + andolan);
                                                const hVac = horizontalVacancy >= 0 ? horizontalVacancy : 0;
                                                tr.querySelector('.calculated-cell').innerText = hVac;

                                                // योग column
                                                const grandTotal = senani + retArmy + divyang + player + andolan + hVac;
                                                tr.querySelector('.grand-total').innerText = grandTotal;

                                                // Add to column totals
                                                const colValues = [totalPosts, senani, retArmy, divyang, player, andolan, hVac, grandTotal];
                                                colValues.forEach((val, index) => colTotals[index] += val);
                                            });

                                            // Update totals row
                                            document.querySelectorAll('.total-col').forEach((cell, index) => {
                                                cell.innerText = colTotals[index];
                                            });
                                        }

                                        document.querySelectorAll('.data-cell').forEach(input => {
                                            input.addEventListener('input', calculateHorizontalAndTotal);
                                        });

                                        // Initial calculation
                                        calculateHorizontalAndTotal();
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

            <?php include 'footer.php';
            ?>

        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->
    <?php
    if (isset($_POST['add_vacancy'])) {

        $fin_year = '2025-26';
        $user_ip  = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        if (!isset($_POST['category'], $_POST['data'])) {
            die("Invalid form submission");
        }

        $sql = "INSERT INTO aww_vacancy_details
            (fin_year, category, tot_vacancy, senani, ret_army, divyang,
             player, andolan, rem_vacancy, user_ip, added_on)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $con->prepare($sql);

        foreach ($_POST['category'] as $cat) {

            if (!isset($_POST['data'][$cat])) {
                continue;
            }

            // Ensure exactly 7 values
            $vals = array_pad(array_map('intval', $_POST['data'][$cat]), 7, 0);

            // Calculate remaining vacancy
            $rem_vacancy = $vals[0] - (
                $vals[1] + $vals[2] + $vals[3] + $vals[4] + $vals[5]
            );

            if ($rem_vacancy < 0) {
                $rem_vacancy = 0;
            }

            $stmt->bind_param(
                "ssiiiiiiiss",
                $fin_year,
                $cat,
                $vals[0],        // tot_vacancy
                $vals[1],        // senani
                $vals[2],        // ret_army
                $vals[3],        // divyang
                $vals[4],        // player
                $vals[5],        // andolan
                $rem_vacancy,    // calculated
                $user_ip,
                $date
            );

            $stmt->execute();
        }

        $stmt->close();

        echo "<script>
            alert('Data saved successfully');
            window.location.href='add_vacancy_aw.php';
          </script>";
    }


    if (isset($_POST['update_vacancy'])) {

        $fin_year = '2025-26';
        $user_ip  = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        if (!isset($_POST['category'], $_POST['data'])) {
            die("Invalid form submission");
        }

        $updateSql = "UPDATE aww_vacancy_details SET 
        tot_vacancy=?,
        senani=?,
        ret_army=?,
        divyang=?,
        player=?,
        andolan=?,
        rem_vacancy=?,
        updated_on=?
        WHERE fin_year=? AND category=?";

        $stmt = $con->prepare($updateSql);

        foreach ($_POST['category'] as $cat) {

            if (!isset($_POST['data'][$cat])) {
                continue;
            }

            // Ensure exactly 7 values
            $vals = array_pad(array_map('intval', $_POST['data'][$cat]), 7, 0);

            // Calculate remaining vacancy
            $rem_vacancy = $vals[0] - (
                $vals[1] + $vals[2] + $vals[3] + $vals[4] + $vals[5]
            );

            if ($rem_vacancy < 0) {
                $rem_vacancy = 0;
            }

            $stmt->bind_param(
                "iiiiiiisss",
                $vals[0],        // tot_vacancy
                $vals[1],        // senani
                $vals[2],        // ret_army
                $vals[3],        // divyang
                $vals[4],        // player
                $vals[5],        // andolan
                $rem_vacancy,    // calculated
                $date,
                $fin_year,
                $cat
            );

            $stmt->execute();
        }

        $stmt->close();

        echo "<script>
            alert('Data updated successfully');
            window.location.href='add_vacancy_aw.php';
          </script>";
    }

    ?>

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