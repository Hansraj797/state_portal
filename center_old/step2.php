<!doctype html>
<html lang="en">


<?php require 'head.php'; ?>
<style>
    /* Optionally, you can style the hidden class */
    .hidden {
        display: none;
    }
</style>

<body data-sidebar="colored">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>
        <?php require 'sidebar.php'; ?>



        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="text-center text-success">आंगनवाड़ी कार्यकर्ती /सहायिका ऑनलाइन व्यक्तिगत पत्रावली <br><br></h4><br>

                                    <div class="row">
                                        <div class="col-md-2"></div>
                                        <div class="col-md-8">
                                            <?php include 'table_top.php'; ?>
                                            <h4 class="card-title text-center">Step 2 : Education Qualification
                                                Details/शिक्षा योग्यता
                                            </h4><br>
                                            <form class="custom-validation" action="form_posting.php" method="POST">

                                            <table class="table mb-0 table-bordered">
    <thead>
        <tr>
            <th>क्रमांक</th>
            <th>शिक्षा</th>
            <th>बोर्ड/विश्वविद्यालय का नाम</th>
            <th>वर्ष</th>
            <th>प्राप्त अंक</th>
            <th>कुल अंक</th>
            <th>प्रतिशत(%)</th>
            <th>श्रेणी</th>
        </tr>
    </thead>
    <tbody>
        <!-- 10th Row -->
        <tr>
            <td>1.</td>
            <td>10th <span style="color:red;">*</span></td>
            <td><input type="text" name="high_board_other" class="form-control" placeholder="Board Name" /></td>
            <td>
                <select name="high_year" class="form-control" required="">
                    <option selected="" disabled="">----</option>
                    <?php for ($i = 1970; $i <= 2024; $i++) { ?>
                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                    <?php } ?>
                </select>
            </td>
            <td><input type="text" name="high_marks" class="form-control" required="" placeholder="Obtained Marks" onblur="calculatePercentage(this)" /></td>
            <td><input type="text" name="high_tot_marks" class="form-control" required="" placeholder="Total Marks" onblur="calculatePercentage(this)" /></td>
            <td><input type="text" name="high_percentage" class="form-control" required="" placeholder="Percentage" style="background-color:aliceblue" readonly /></td>
            <td><select name="div" class="form-control">
                    <option>choose Division</option>
                    <option value="I">I</option>
                    <option value="II">II</option>
                    <option value="III">III</option>
                </select></td>
        </tr>
        <!-- 12th Row -->
        <tr>
            <td>2.</td>
            <td>12th <span style="color:red;">*</span></td>
            <td><input type="text" name="inter_board_other" class="form-control" placeholder="Board Name" /></td>
            <td>
                <select name="inter_year" class="form-control" required="">
                    <option selected="" disabled="">----</option>
                    <?php for ($i = 1970; $i <= 2024; $i++) { ?>
                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                    <?php } ?>
                </select>
            </td>
            <td><input type="text" name="inter_marks" class="form-control" required="" placeholder="Obtained Marks" onblur="calculatePercentage(this)" /></td>
            <td><input type="text" name="inter_tot_marks" class="form-control" required="" placeholder="Total Marks" onblur="calculatePercentage(this)" /></td>
            <td><input type="text" name="inter_percentage" class="form-control" required="" placeholder="Percentage" style="background-color:aliceblue" readonly /></td>
            <td><select name="div" class="form-control">
                    <option>choose Division</option>
                    <option value="I">I</option>
                    <option value="II">II</option>
                    <option value="III">III</option>
                </select></td>
        </tr>
        <!-- Graduation Row -->
        <tr>
            <td>3.</td>
            <td>Graduation <span style="color:red;">*</span></td>
            <td><input type="text" name="grad_university" class="form-control" required="" placeholder="University Name" /></td>
            <td>
                <select name="grad_year" class="form-control" required="">
                    <option selected="" disabled="">----</option>
                    <?php for ($i = 1970; $i <= 2024; $i++) { ?>
                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                    <?php } ?>
                </select>
            </td>
            <td><input type="text" name="grad_marks" class="form-control" required="" placeholder="Obtained Marks" onblur="calculatePercentage(this)" /></td>
            <td><input type="text" name="grad_tot_marks" class="form-control" required="" placeholder="Total Marks" onblur="calculatePercentage(this)" /></td>
            <td><input type="text" name="grad_percentage" class="form-control" required="" placeholder="Percentage" style="background-color:aliceblue" readonly /></td>
            <td><select name="div" class="form-control">
                    <option>choose Division</option>
                    <option value="I">I</option>
                    <option value="II">II</option>
                    <option value="III">III</option>
                </select></td>
        </tr>
        <!-- Post Graduation Row -->
        <tr>
            <td>4.</td>
            <td>Post Graduation</td>
            <td><input type="text" name="pgrad_university" class="form-control" placeholder="University Name" /></td>
            <td>
                <select name="pgrad_year" class="form-control">
                    <option selected="" disabled="">----</option>
                    <?php for ($i = 1970; $i <= 2024; $i++) { ?>
                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                    <?php } ?>
                </select>
            </td>
            <td><input type="text" name="pgrad_marks" class="form-control" placeholder="Obtained Marks" onblur="calculatePercentage(this)" /></td>
            <td><input type="text" name="pgrad_tot_marks" class="form-control" placeholder="Total Marks" onblur="calculatePercentage(this)" /></td>
            <td><input type="text" name="pgrad_percentage" class="form-control" placeholder="Percentage" readonly  style="background-color:aliceblue"/></td>
            <td><select name="div" class="form-control">
                    <option>choose Division</option>
                    <option value="I">I</option>
                    <option value="II">II</option>
                    <option value="III">III</option>
                </select></td>
        </tr>
    </tbody>
</table>

                                               
                                                    <p style="text-align:center;" class="text-info">अन्य जानकारी</p>
                                                    <table class="table table-responsive">
                                                        <tr>
                                                            <td><label>1. यदि आपने समाज शास्त्र/समाज कार्य या गृह
                                                                    विज्ञान में <b>स्नातक</b> किया है ? - </label></td>
                                                            <td><span> हाँ <input type="radio" name="grad_sub"
                                                                        value="yes"></span></td>
                                                            <td><span> नहीं <input type="radio" name="grad_sub"
                                                                        value="no" checked=""></span><br></td>
                                                        </tr>

                                                        <tr>
                                                            <td><label>2. यदि आपको <b>आंगनवाड़ी राष्ट्रीय पुरस्कार</b>
                                                                    प्राप्त हुआ है - </label></td>
                                                            <td><span> हाँ <input type="radio" name="arp"
                                                                        value="yes"></span></td>
                                                            <td><span> नहीं <input type="radio" name="arp" value="no"
                                                                        checked=""></span><br></td>
                                                        </tr>

                                                        <tr>
                                                            <td><label>3. यदि आपको <b>आंगनवाड़ी कार्यकर्त्री राज्य स्तरीय
                                                                        पुरस्कार</b> प्राप्त हुआ है -- </label></td>
                                                            <td><span> हाँ <input type="radio" name="akrp"
                                                                        value="yes"></span></td>
                                                            <td><span> नहीं <input type="radio" name="akrp" value="no"
                                                                        checked=""></span><br></td>
                                                        </tr>
                                                        <!-- <tr><td colspan="3"><input type="submit" class="btn btn-primary" name="apply2" value="Proceed to next Step"></td> </tr> -->
                                                    </table>

                                                    <p style="text-align:center;" class="text-info">प्रशिक्षण की जानकारी</p>
                                                    <table class="table table-responsive">
                                                        <tr>
                                                            <td><label>1. क्या आपको <strong>कार्य प्रशिक्षण</strong> प्राप्त हुआ है - </label></td>
                                                            <td><span> हाँ <input type="radio" id="training_yes" name="grad_sub" value="yes"></span></td>
                                                            <td><span> नहीं <input type="radio" id="training_no" name="grad_sub" value="no" checked></span></td>
                                                        </tr>
                                                        <tr id="year_row" class="hidden">
                                                            <td></td>
                                                            <td>किस वर्ष में </td>
                                                            <td><input type="number" class="form-control" name="pra_year" min="1975" max="<?php echo date('Y'); ?>"></td>
                                                        </tr>


                                                        <tr>
                                                            <td><label>2. क्या आपके द्वारा <strong>रिफ्रेशर ट्रेनिंग</strong> प्राप्त की गई है - </label></td>
                                                            <td>
                                                                <span> हाँ <input type="radio" name="arp" value="yes" id="yes_option"></span>
                                                            </td>
                                                            <td>
                                                                <span> नहीं <input type="radio" name="arp" value="no" id="no_option" checked></span>
                                                            </td>
                                                        </tr>
                                                        <tr id="year_row2" class="hidden">
                                                            <td></td>
                                                            <td> कब से <input type="number" class="form-control" name="pra_year_from" min="1975" max="<?php echo date('Y'); ?>"></td>
                                                            <td> कब तक <input type="number" class="form-control" name="pra_year_to" min="1975" max="<?php echo date('Y'); ?>"></td>
                                                        </tr>

                                                        
                                                        <!-- <tr><td colspan="3"><input type="submit" class="btn btn-primary" name="apply2" value="Proceed to next Step"></td> </tr> -->
                                                    </table>
                                               


                                                <div class="mb-0">
                                                    <center>
                                                        <a href="step3.php" name="update_profile"
                                                            class="btn btn-primary waves-effect waves-light me-1">
                                                            आगे बढ़े
                                                        </a>
                                                        <button type="reset" class="btn btn-secondary waves-effect">
                                                            Cancel
                                                        </button>
                                                    </center>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="col-md-2"></div>

                                    </div>



                                </div>
                            </div>
                        </div> <!-- end col -->

                    </div>

                    <!-- profile contant section -->

                    <!-- end user profile section -->
                </div>
            </div>
        </div>
    </div>
    <script>
   function calculatePercentage(element) {
    const row = element.closest('tr');
    const obtainedMarksField = row.querySelector('input[name$="_marks"]');
    const totalMarksField = row.querySelector('input[name$="tot_marks"]');
    const percentageField = row.querySelector('input[name$="percentage"]');

    const obtainedMarks = parseFloat(obtainedMarksField.value);
    const totalMarks = parseFloat(totalMarksField.value);

    if (!isNaN(obtainedMarks) && !isNaN(totalMarks) && totalMarks > 0) {
        const percentage = (obtainedMarks / totalMarks) * 100;
        
        if (percentage > 100) {
            alert('Percentage cannot exceed 100%. Please check the marks entered.');
            obtainedMarksField.value = '';
            totalMarksField.value = '';
            percentageField.value = '';
        } else {
            percentageField.value = percentage.toFixed(2);  // Rounding to 2 decimal places
        }
    } else {
        percentageField.value = '';
    }
}


</script>
    <script>
        // Function to handle the visibility of the year input field
        function handleTrainingSelection() {
            const yearRow = document.getElementById('year_row');
            const trainingYes = document.getElementById('training_yes');

            if (trainingYes.checked) {
                yearRow.classList.remove('hidden'); // Show the year input field
            } else {
                yearRow.classList.add('hidden'); // Hide the year input field
            }
        }

        // Add event listeners to the radio buttons
        document.getElementById('training_yes').addEventListener('change', handleTrainingSelection);
        document.getElementById('training_no').addEventListener('change', handleTrainingSelection);

        // Initialize the visibility of the year input field on page load
        handleTrainingSelection();
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', (event) => {
            const yesOption = document.getElementById('yes_option');
            const noOption = document.getElementById('no_option');
            const yearRow = document.getElementById('year_row2');
            
            yesOption.addEventListener('change', () => {
                yearRow.classList.remove('hidden');
            });
            
            noOption.addEventListener('change', () => {
                yearRow.classList.add('hidden');
            });
        });
    </script>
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