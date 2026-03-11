<?php
include 'connection/config.php';
if (!empty($_POST["district"])) {
	$district = $_POST['district'];
	?>
	<option selected="" disabled="" value="">Choose Sector</option>
	<?php
	$sql = mysqli_query($con, "select distinct project from $district");
	while ($row = mysqli_fetch_array($sql)) {
		$project = $row['project'];
		?>
		<optgroup label="<?php echo $row['project']; ?>">
			<?php
			$sqla = mysqli_query($con, "select distinct sector from $district where project='$project'");
			while ($rowa = mysqli_fetch_array($sqla)) {
				?>
				<option value="<?php echo $rowa['sector']; ?>"><?php echo $rowa['sector']; ?></option>
				<?php
			} ?>

		</optgroup>
		<?php
	}
}

if (!empty($_POST["district2"])) {
	$district = $_POST['district2'];
	?>
	<option selected="" disabled="" value="">Choose Project</option>
	<?php
	?>

	<?php
	$sql = mysqli_query($con, "select distinct project from $district");
	while ($row = mysqli_fetch_array($sql)) {
		$project = $row['project'];
		?>
		<option value="<?= $project; ?>"><?= $project; ?></option>
		<?php
	}
}
if (!empty($_POST["district3"])) {
	$district = $_POST['district3'];
	?>
	<option selected="" disabled="" value="">Choose Center</option>
	<?php

	?>

	<?php
	$sql = mysqli_query($con, "select distinct project from $district");
	while ($row = mysqli_fetch_array($sql)) {
		$project = $row['project'];
		?>
		?>
		<optgroup label="<?php echo $row['project']; ?>">
			<?php
			$sqla = mysqli_query($con, "select * from $district where project='$project'");
			while ($rowa = mysqli_fetch_array($sqla)) {
				?>
				<option value="<?php echo $rowa['awc_code']; ?>"><?php echo $rowa['awc'] . '(' . $rowa['awc_code'] . ')'; ?>
				</option>
				<?php
			} ?>

		</optgroup>
		<?php
	}
}
?>