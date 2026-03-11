<!doctype html>
<html lang="en">


<?php require 'head.php'; ?>

<body data-sidebar="colored">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>
        <?php require 'sidebar.php'; ?>



        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <?php
                    $district = $_SESSION['district'];
                    $awc_code = $_SESSION['awc_code'];
                    $aww_mob = $_SESSION['aww_mob'];

                    $sqler = "select * from promo_application where mobile='$aww_mob' Limit 1";
                    $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
                    while ($row = mysqli_fetch_array($resulter)) {

                        ?>
                        <div class="row">
                            <div class="col-md-1"></div>
                            <div class="col-md-10">
                                <div class="card">
                                    <div class="card-body">
                                        <!-- <h2 class="text-center text-warning">Worker / Helper Profile Page</h2><br> -->
                                        <table class="table">
                                            <tr>
                                                <td rowspan="2"> <img src="assets/images/icds.jpg" class="img-responsive"
                                                        style="border: 1px solid #ddd; border-radius: 4px; padding: 5px; width: 100px; height: 105px;">
                                                </td>
                                                <td style="padding-left: 40px;"><h2>महिला सशक्तिकरण एवं बाल विकास विभाग </h2>
                                                </td>
                                            </tr>
                                        </table>
                                        <table class="table">
                                            <th colspan="3">आवेदक का विवरण:</th>


                                            <tr>
                                                <td><b>आवेदन फार्म संख्या:</b></td>
                                                <td><?php echo $row['form_id']; ?></td>
                                                <td></td>
                                                <td></td>
                                            </tr>

                                            <tr>
                                                <td><b>आवेदक का नाम:</b></td>
                                                <td><?php echo $row['aavedak_name']; ?></td>
                                                <td></td>
                                                <td rowspan="3"><img src="https://www.wecduk.in/icds_promotion/doc/<?php echo $row['photo_img']; ?>"
                                                        style="width:100px; height:120px;"></td>
                                            </tr>
                                            <tr>
                                                <td><b>जन्म तिथि:</b></td>
                                                <td><?php echo $row['dob_num']; ?></td>
                                                <td></td>
                                                <td></td>
                                            </tr>

                                            <tr>
                                                <td> पति/पिता का नाम:</td>
                                                <td><?php echo $row['husb_name']; ?></td>
                                                <td><b></b></td>
                                                <td></td>
                                            </tr>

                                            <tr>
                                                <td> माता का नाम:</td>
                                                <td><?php echo $row['mother_name']; ?></td>
                                                <td><b></b></td>
                                                <td></td>
                                            </tr>

                                            <tr>
                                                <td> धर्म:</td>
                                                <td><?php echo $row['religion']; ?></td>
                                                <td><b></b></td>
                                                <td></td>
                                            </tr>

                                            <tr>
                                                <td> आरक्षण श्रेणी:</td>
                                                <td><?php echo $row['caste_category']; ?></td>
                                                <td><b></b></td>
                                                <td></td>
                                            </tr>

                                            <tr>
                                                <td> दिव्यांग श्रेणी:</td>
                                                <td><?php echo $row['divyang']; ?></td>
                                                <td><b></b></td>
                                                <td></td>
                                            </tr>

                                            <tr>
                                                <td> स्वतंत्रता संग्राम सैनानी के आश्रित:</td>
                                                <td><?php echo $row['swatantra']; ?></td>
                                                <td><b></b></td>
                                                <td></td>
                                            </tr>

                                            <tr>
                                                <td>आंगनबाडी/मिनी आंगनबाडी केंद्र का नाम:</td>
                                                <td><?php echo $row['work_place']; ?>(<?php echo $row['awc_type']; ?>)</td>
                                                <td><b></b></td>
                                                <td></td>
                                            </tr>

                                            <tr>
                                                <td> योगदान तिथि:</td>
                                                <td><?php echo $row['joindate']; ?></td>
                                                <td><b></b></td>
                                                <td></td>
                                            </tr>

                                            <tr>
                                                <td> पता:</td>
                                                <td><?php echo $row['line1']; ?>,<?php echo $row['line2']; ?></td>
                                                <td></td>
                                                <td></td>
                                            </tr>

                                            <tr>
                                                <td> शहर:</td>
                                                <td><?php echo $row['city']; ?></td>
                                                <td><b>पिन कोड</b></td>
                                                <td><?php echo $row['pincode']; ?></td>
                                            </tr>


                                        </table>
                                        <table>
	<tr>
	<td><label>1. यदि  आपने समाज शास्त्र/समाज कार्य या गृह विज्ञान में <b>स्नातक</b> किया है ? - </label></td>
	<?php
	if($row['grad_sub']=='yes')
	{
	?>
	<td><span> हाँ </span></td>
	<?php 
	}
	else 
	{?>
	<td><span> नहीं </span><br></td>
	<?php }?>
	</tr>
	
	<tr>
	
	<td><label>2. यदि  आपको <b>आंगनवाड़ी राष्ट्रीय  पुरस्कार</b> प्राप्त हुआ  है - </label></td>
	<?php
	if($row['arp']=='yes')
	{
	?>
	<td><span> हाँ</span></td>
	<?php 
	}
	else 
	{?>
	<td><span> नहीं</span><br></td>
	<?php }?>
	</tr>
	
	<tr>
	<td><label>3. यदि  आपको <b>आंगनवाड़ी कार्यकर्त्री राज्य स्तरीय पुरस्कार</b> प्राप्त हुआ  है - </label></td>
	<?php
	if($row['akrp']=='yes')
	{
	?>
	<td><span> हाँ</span></td>
	<?php 
	}
	else 
	{?>
	<td><span> नहीं</span><br></td>
	<?php }?>	</tr>
		
		</table>
		<!----#############################- Education Detail----->
		<br><br><h4><b><u>शैक्षिक सूचना के बारे में दी जानकारी</u></b></h4>
		<table class="table" border="1">
		<th>कक्षा</th><th>बोर्ड/विश्वविद्यालय का नाम</th><th>उत्तीर्ण वर्ष</th><th>प्रप्तांक</th><th>पूर्णांक</th><th>प्रतिशत अंक</th><th>श्रेणी</th><th>प्रमाण पत्र</th>
		
		
		
		<tr>
		<td>दसवी कक्षा</td>
		<td><?php echo $row['high_board']; ?></td>
		<td><?php echo $row['high_year']; ?></td>
		<td><?php echo $row['high_marks']; ?></td>
		<td><?php echo $row['high_tot_marks']; ?></td>
		<td><?php echo $row['high_per']; ?></td>
		<td><?php echo $row['high_class']; ?></td>
		<td><img src="https://www.wecduk.in/icds_promotion/doc/<?php echo $row['tenth']; ?>" style="width:50px; height:50px;"></td>
		</tr>
		
		<tr>
		<td>इण्टंरमीडियट</td>
		<td><?php echo $row['inter_board']; ?></td>
		<td><?php echo $row['inter_year']; ?></td>
		<td><?php echo $row['inter_marks']; ?></td>
		<td><?php echo $row['inter_tot_marks']; ?></td>
		<td><?php echo $row['inter_per']; ?></td>
		<td><?php echo $row['inter_class']; ?></td>
		<td><img src="https://www.wecduk.in/icds_promotion/doc/<?php echo $row['twelvth']; ?>" style="width:50px; height:50px;"></td>
		</tr>
		 
		<tr>
		<td>स्नातक</td>
		<td><?php echo $row['grad_university']; ?></td>
		<td><?php echo $row['grad_year']; ?></td>
		<td><?php echo $row['grad_marks']; ?></td>
		<td><?php echo $row['grad_tot_marks']; ?></td>
		<td><?php echo $row['grad_per']; ?></td>
		<td><?php echo $row['grad_class']; ?></td>
		<td><img src="https://www.wecduk.in/icds_promotion/doc/<?php echo $row['grad']; ?>" style="width:50px; height:50px;"></td>
		</tr>
		
		<?php
		if(!empty($row['pgrad_university']))
		{
		?>
		<tr>
		<td>स्नातकोत्तर</td>
		<td><?php echo $row['pgrad_university']; ?></td>
		<td><?php echo $row['pgrad_year']; ?></td>
		<td><?php echo $row['pgrad_marks']; ?></td>
		<td><?php echo $row['pgrad_tot_marks']; ?></td>
		<td><?php echo $row['pgrad_per']; ?></td>
		<td><?php echo $row['pgrad_class']; ?></td>
		<td><img src="https://www.wecduk.in/icds_promotion/doc/<?php echo $row['pg']; ?>" style="width:50px; height:50px;"></td>
		</tr>
		<?php } ?>
	</table>
	
	<!----#############################- Document Detail----->
		<b><u><h4>अपलोड दस्तावेजों का विवरण</h4></u></b>
	<table class="table" border="1">
		<?php
				 if($row['caste_category']!='UN')
				{
			?>
		<tr>
			
			<td>आरक्षित श्रेणी प्रमाण पत्र</td>
			<td><img src="https://www.wecduk.in/icds_promotion/doc/<?php echo $row['caste_cert']; ?>" style="width:100px; height:100px;"></td>
		</tr>
		<?php } ?>
		<tr>
			<td>सक्षम अधिकारी द्वारा जारी स्थाई निवास/मूल निवास प्रमाण पत्र की छाया प्रति संलग्न करें।</td>
			<td><img src="https://www.wecduk.in/icds_promotion/doc/<?php echo $row['domicile']; ?>" style="width:100px; height:100px;"></td>
			
			<td>आंगनबाड़ी कार्यकर्ती के पद पर कार्य करने विषयक  अनुभव प्रमाण पत्र </td>
			<td><img src="https://www.wecduk.in/icds_promotion/doc/<?php echo $row['exp_crt']; ?>" style="width:100px; height:100px;"></td>
		</tr>
		
		<tr>
		<?php
							
							 if($row['divyang']!='no')
							 {
							  ?>
			<td>दिव्यांग श्रेणी प्रमाण पत्र</td>
			<td><img src="https://www.wecduk.in/icds_promotion/doc/<?php echo $row['divyang_up']; ?>" style="width:100px; height:100px;"></td>
			<?php } 
			if($row['swatantra']=='yes')
							 {?>
			<td>स्वतंत्रता संग्राम सैनानी प्रमाण पत्र</td>
			<td><img src="https://www.wecduk.in/icds_promotion/doc/<?php echo $row['swatantra_up']; ?>" style="width:100px; height:100px;"></td>
			<?php } ?>
		</tr>
		
		<tr>
		<?php 
		if(empty($row['arp_up']))
		{
			?>
			<td></td>
			<td></td>
			<?php
		}
		else{
			
		?>
			<td>आंगनवाड़ी राष्ट्रीय पुरस्कार प्रमाण पत्र </td>
			<td>
		<img src="https://www.wecduk.in/icds_promotion/doc/<?php echo $row['arp_up']; ?>" style="width:100px; height:100px;">
			</td>
			<?php } ?>
			
			<?php 
		if(empty($row['akrp_up']))
		{
			?>
			<td></td>
			<td></td>
			<?php
		}
		else{
			
		?>
			<td>आंगनवाड़ी कार्यकर्त्री राज्य स्तरीय पुरस्कार प्रमाण पत्र  </td>
			<td><img src="https://www.wecduk.in/icds_promotion/doc/<?php echo $row['akrp_up']; ?>" style="width:100px; height:100px;"></td>
			
			<?php } ?>
		</tr>
		
		
		
	</table>
	
	<table class="table">
		<th>घोषणा </th>
		<tr><td><b>आवेदक द्वारा दी गई जानकारी, पूर्णतया सत्यापित एवं सही है। यदि कोई जानकारी उपरोक्त में अंकित है और  गलत पाई जाती है तो विभाग द्वारा नियामानुसार कार्यवाही की जा सकती है जिसकी सम्पूर्ण जिम्मेदारी प्रार्थी की होगी।
		</b>
		</td>
		</tr>
		<tr><td><img src="https://www.wecduk.in/icds_promotion/doc/<?php echo $row['signature']; ?>" style="width:50px; height:40px;"><br><?php echo $row['aavedak_name']; ?></td>
		</tr>
	</table>
	
	
                                    </div>
                                </div>
                            </div> <!-- end col -->
                            <div class="col-md-1"></div>

                        </div>

                    <?php } ?>
                    <!-- profile contant section -->

                    <!-- end user profile section -->
                </div>
            </div>
        </div>
    </div>
    <?php
    if (isset($_POST['update'])) {

        $sector_incharge = $_POST['sector_incharge'];
        $password = $_POST['password'];
        $incharge_mob = $_POST['incharge_mob'];

        $user_ip = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        $sqler = "update sector_login set sector_incharge='$sector_incharge', password='$password',incharge_mob='$incharge_mob', updated_on='$date' where id='$edi_id'";

        $result = mysqli_query($con, $sqler) or die("Error:database not connected");
        if ($result) {
            echo "<script>alert('Mahalakshmi Kit Data Updated Successfully...')</script>";
            echo "<script>window.open('mahalakshmi_stock.php','_self')</script>";
        } else {
            echo "<script>alert('Something went Wrong...')</script>";
            echo "<script>window.open('mahalakshmi_stock.php','_self')</script>";
        }
    }
    ?>

    <?php include 'bottom_links.php'; ?>
</body>

</html>