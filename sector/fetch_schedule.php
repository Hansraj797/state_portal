<?php
if (isset($_GET['sch_id'])) {
  require 'head.php'; // Assuming this file includes the database connection setup
  $sch_id = $_GET['sch_id'];

  $district = $_SESSION['district'];
  $db_name = $_SESSION['sdname'];
  $sector = $_SESSION['sector'];


  $sqler = "SELECT * FROM super_schedule WHERE id='$sch_id'";
  $resulter = mysqli_query($con, $sqler);
  if ($resulter) {
    while ($rower = mysqli_fetch_array($resulter)) {
      $_SESSION['visit_to'] = $rower['visit_to'];
      ?>
      <h5 style="text-align:center;">रिपोर्ट विवरण</h5>
      <p>
        <b>सुपरवाइजर का नाम </b>
        :<?= htmlspecialchars($rower['super_inc']) ?>
      </p>
      <p>
        <b>भ्रमण तिथि</b>
        :<?= htmlspecialchars(date('d-M-Y', strtotime($rower['visit_date']))) ?>
      </p>
      <p>
        <b>उद्देश्य</b>
        :<?= htmlspecialchars($rower['purpose']) ?>
      </p>
      <p>
        <b>शेत्र का दौरा</b>
        :<?= htmlspecialchars($rower['visit_to']) ?>
      </p>
      <p>
        <b>विवरण</b>
        :<?= htmlspecialchars($rower['descrip']) ?>
      </p>
      <?php
      if ($_SESSION['visit_to'] == 'Anganwadi Center' ||$_SESSION['visit_to'] == 'आंगनवाड़ी केंद्र') {
        ?>
        <div class="form-group">
          <label>आंगनवाड़ी केंद्र का नाम</label>
          <select name="extra" class="form-control" required>
            <option value="" selected disabled>--Choose your AWC--</option>
            <?php
            $rt = 1;

            $sq = "SELECT * FROM $db_name where sector='$sector'";
            $resu = mysqli_query($con, $sq) or die("Error:databaase not conected 123");
            while ($ro = mysqli_fetch_array($resu)) {
              ?>
              <option value="<?php echo $ro['awc'].'('.$ro['awc_code'].')'?>"><?php echo $ro['awc'].'('.$ro['awc_code'].')'?></option>
            <?php } ?>
          </select>


        </div>
        <?php
      }
    ?>
    <?php
    }
  } else {
    echo "<p>No data found</td>";
  }
  mysqli_close($con);
} else {
  echo "<p>No schedule ID provided</p>";
}
?>