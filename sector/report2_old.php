<!doctype html>
<html lang="en">

<?php require 'head.php'; ?>

<body data-sidebar="colored">
  <div id="layout-wrapper">
    <?php require 'navbar.php'; ?>
    <?php require 'sidebar.php'; ?>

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
                        <i class="mdi mdi-human-male-child"></i>
                      </span>
                    </div>

                    <div class="flex-grow-1 overflow-hidden ms-4">
                      <h3 class="fs-4 flex-grow-1 mb-3 text-center">वास्तविक यात्रा/भ्रमण लॉग </h3>
                     
                    </div>
                  </div>
                  <?php
                  if (isset($_SESSION['act_sub'])) {
                    ?>
                    <div class="alert alert-success alert-solid" role="alert">
                      <span class="fw-medium"><?= $_SESSION['act_sub'] ?> <span class="fw-medium">सफलतापूर्वक
                          !!!</span>
                    </div>
                    <?php
                    unset($_SESSION['act_sub']);
                  }
                  ?>

                  <div class="table-responsive">
                    <?php
                    $district = $_SESSION['district'];
                    $db_name = $_SESSION['sdname'];
                    $sector = $_SESSION['sector'];
                    ?>
<form action="" Method="POST">
                                        <div class="row">
                                            <div class="col-md-2"></div>

                                            <div class="row col-md-8">
                                                <div class="col-md-12 mb-3 position-relative">
                                                    <label>महीना चुनें</label>
                                                    <select name="month" class="form-control" required>
                                                        <option value="">--महीने का चयन करें--</option>
                                                        <?php

                                                        $sqler = "SELECT * FROM month where status='show'";
                                                        $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                        while ($rower = mysqli_fetch_array($resulter)) {
                                                            ?>
                                                            <option value="<?= $rower['show_name'] ?>">
                                                                <?= $rower['month_name'] ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                </div>

                                                <center>
                                                    <button type="submit" name="sub_month"
                                                        class="btn btn-success waves-effect waves-light me-1">
                                                        इस महीने के लिए शेड्यूल बनाएं
                                                    </button>
                                                </center>
                                    </form>
                                    <?php
                                     if (isset($_POST['sub_month'])) {
                                        $_SESSION['month'] = $month = $_POST['month'];


                                        // Convert the month name to a numeric value
                                    

                                    }
                                    if (!empty($_SESSION['month'])) {
                                        $year = date('Y');
                                        $month = $_SESSION['month'];
                                        $monthNum = date('m', strtotime($month));

                                        // Get the number of days in the month
                                        $numDays = cal_days_in_month(CAL_GREGORIAN, $monthNum, $year);
                                        ?>
                                     <h2 class="fs-4 flex-grow-1 mb-3 text-center"><?= $month = date('M'); ?> 2024-25</h2>
                                     <script>
          function showImagePopup(imageUrl) {
            Swal.fire({
              imageUrl: imageUrl,
              imageAlt: 'Document Image',
              showCloseButton: true,
              showConfirmButton: false,
              width: 'auto'
            });
          }
        </script>
        <!-- Modal -->
        <div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="reportModalLabel">वास्तविक रिपोर्ट प्रस्तुत करें</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form id="reportForm" action="form_posting.php" method="POST" enctype="multipart/form-data">
                  <input type="hidden" name="sch_id" id="sch_id">
                  <!-- <p>Are you sure you want to submit the actual report for schedule ID <span id="schIdDisplay"></span>?</p> -->


                  <div id="scheduleData">
                    <!-- Data will be populated here via AJAX -->
                  </div>
                  <div class="form-group">
                    <label>गतिविधि का फोटो अपलोड करें</label>
                    <input type="file" class="form-control" name="up_photo" accept="image/*,application/pdf">

                  </div>
                  <div class="form-group">
                    <label>निरीक्षण/भ्रमण टिप्पणियाँ</label>
                    <textarea name="remarks" required class="form-control"></textarea>
                  </div>

                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="actual_sub" class="btn btn-primary">जमा करे </button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
                    <table id="" class="table table-striped table-bordered dt-responsive nowrap"
                      style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                      <thead>
                        <tr>
                          <th>क्रम संख्या</th>
                          <th>नाम</th>
                          <th>यात्रा की तिथि</th>
                          <th>उद्देश्य</th>
                          <th>क्षेत्र का दौरा</th>
                          <th>विवरण</th>
                          <th style="text-align:center;"><small>टिप्पणी देखें/जोड़ें</small></th>
                          <th style="text-align:center"><small>Click to View <i
                                class="fa fa-external-link-alt"></i></small></th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $rt = 1;
                        $month = $_SESSION['month'];
                        $todate = date('Y-m-d');
                        $sqler = "SELECT * FROM super_schedule WHERE sector='$sector' AND month='$month'";
                        $resulter = mysqli_query($con, $sqler) or die("Error: database not connected");

                        while ($rower = mysqli_fetch_array($resulter)) {
                          ?>
                          <tr>
                            <td><?php echo $rt++; ?></td>
                            <td><?php echo $rower['super_inc']; ?></td>
                            <td><?php echo date('d-M-Y', strtotime($rower['visit_date'])); ?></td>
                            <td><?php echo $rower['purpose']; ?></td>
                            <td><?php echo $rower['visit_to']; ?></td>
                            <td><?php echo $rower['descrip']; ?></td>

                            <?php if ($rower['visit_date'] <= $todate) {
                              if ($rower['status'] == 'Completed') {
                                ?>
                                <td style="text-align:center;"><?= $rower['remarks'] ?></td>
                                <td style="text-align:center;">
                                  <?php if ($rower['up_photo'] != '-') { ?>
                                    <a href="javascript:void(0);"
                                      onclick="showImagePopup('assets/doc/<?= $rower['up_photo'] ?>')">
                                      <img src="assets/doc/<?= $rower['up_photo'] ?>" style="width:60px;"
                                        class="img img-thumbnail">
                                    </a>
                                  <?php } else {
                                    ?>
                                    <small class="text-danger">Not Uploaded</small>
                                    <?php
                                  }
                                  ?>
                                </td>
                                <?php
                              } else {
                                ?>
                                <td colspan="2">
                                  <center><a href="report2.php?sch_id=<?= $rower['id'] ?>" class="btn btn-info btn-sm">Submit
                                      Actual
                                      Report <i class="ri-external-link-line"></i></a></center>
                                </td>
                              <?php }
                            } else { ?>
                            <td colspan="2">
                              <center><small class="text-danger">भविष्य की तारीखों के लिए डेटा नहीं भरा जा सकता!</small></center>
                              </td>
                            <?php } ?>

                          </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                    <?php } ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        

        <?php include 'bottom_links.php'; ?>

        <!-- Right bar overlay-->

        <!-- Modal Trigger Script -->
        <script>
          $(document).ready(function () {
            $('.btn-info').click(function (event) {
              event.preventDefault();
              var schId = $(this).attr('href').split('sch_id=')[1];
              $('#sch_id').val(schId);
              $('#schIdDisplay').text(schId);
              $('#reportModal').modal('show');

              // Fetch data via AJAX and populate the table
              $.ajax({
                url: 'fetch_schedule.php',
                type: 'GET',
                data: { sch_id: schId },
                success: function (response) {
                  $('#scheduleData').html(response);
                }
              });
            });
          });
        </script>
      </div>
    </div>
  </div>
</body>

</html>