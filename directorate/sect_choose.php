<?php
include '../connection/config.php';

if (($_POST["district"]) == "All") { ?>

	<option selected="" disabled="" value="">Select Projects</option>
	<option value="All">All Projects</option>

<?php } else if (!empty($_POST["district"])) {
	echo $district = $_POST['district'];
	?>
		<option selected="" disabled="" value="">Choose Project</option>
		<option value="all_project">Select All Projects of <?php echo $district ?></option>
		<?php
		$sql = mysqli_query($con, "SELECT DISTINCT project_name FROM poshan_abhiyan_project where district='$district'");
		while ($row = mysqli_fetch_array($sql)) {
			$project = $row['project_name'];
			?>
			
			<option value="<?php echo $row['project_name']; ?>"><?php echo $row['project_name']; ?></option>
		<?php

		}
}
?>