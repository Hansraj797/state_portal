<!doctype html>
<html lang="en">


<?php require 'head.php'; ?>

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
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">डिमांड पैनल </h3>
                                        </div>
                               
                                    </div>
                                    <div class="table-responsive">
                                        <?php
                                        $district = $_SESSION['district'];
                                        $db_name = $_SESSION['sdname'];
                                        $project_name = $_SESSION['project_name'];
                                        $sector = $_SESSION['sector'];
                                        
                                
                                        ?>
                                            <h3 class="text-center text-danger"> मुख्यमंत्री बाल पोषण योजना हेतु मांग</h3>
                                          
                                        
                                           
                                          
                                    </div>
                                            <hr>
                                            <div class="row">
                                            <form method="POST" action="form_posting.php">
                                                <div class="row">
                                                    <div class="col-md-1">
                                                    </div>
                                                    <div class="col-md-10 row" style="border:2px solid blue; border-radius:5px; padding:10px 0px;">
                                                        <h5 class="text-center text-success">सैक्टर डिमांड 2024-25 <i class="mdi mdi-stack-overflow"></i></h5>
                                                        <!---- add New fields------------------>
                                                        <div class="col-md-4">
                                                        <label class="text-center text-info">वित्तीय वर्ष</label>
                                                            <select name="fin_yr" class="form-control mb-3" required>
                                                                <option disabled selected value=""> वित्तीय वर्ष चुनें</option>
                                                            <option value="2024-25">2024-25</option>
                                                            <option value="2025-26">2025-26</option>
                                                            <option value="2026-27">2026-27</option>
                                                           
                                                            </select>
                                                        </div>

                                                        
                                                        

                                                        <div class="col-md-4">
                                                            <label class="text-info">त्रैमासिक मांग</label>
                                                            <select name="qtr_dmd" class="form-control mb-3" required>
                                                                <option selected  disabled value="">त्रैमास चुनें</option>
                                                            <option value="Apr-May-June">First Quater(Apr/May/June)</option>
                                                            <option value="July-Aug-Sept">Second Quater(July/Aug/Sept)</option>
                                                            <option value="Oct-Nov-Dec">Third Quater(Oct/Nov/Dec)</option>
                                                            <option value="Jan-Feb-March">Fourth Quater(Jan/Feb/March)</option>
                                                            
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4">
                                                        <label class="text-info">पिछला अवशेष</label>
                                                            <input type="number" name="old_bal" class="form-control mb-3" min="0" placeholder="Not applicable" readonly>
                                                        </div><br>
                                                        <hr>
                                                      

                                                        <!---- end of add new fields- --------------->
                                                        <div class="col-md-4">
                                                            <p class="text-info">केला खाने वाले लाभार्थियों की सं0 (समस्त लाभार्थी)</p>
                                                            <input type="number" name="kela_chips_bene" id="input1"  class="form-control" min="0"  required>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <p class="text-info">अण्डा खाने वाले लाभार्थियों की सं0(समस्त लाभार्थी)</p>
                                                            <input type="number" name="egg_bene" id="input2"  class="form-control" min="0"  required>
                                                        </div>
                                                        

                                                        <div class="col-md-4">
                                                            <p class="text-info">अण्डा ना खाने वाले लाभाथियों की संख्या</p>
                                                            <input type="number" name="not_eat_egg_bene" id="result"  class="form-control" min="0"  required>
                                                        </div>
                                                       
                                                       
                                                        <div class="col-md-12 p-4">
                                                           
                                                            <center> <input type="submit" class="btn btn-info" name="b_p_demand"></center>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-1">
                                                    </div>
                                                </div>
                                            </form>
                                            </div>
                                            
                                    <!---- Edit form -------------------->
                                    <script>
                                        // Function to calculate the difference
                                        function calculateDifference() {
                                            var input1 = document.getElementById("input1").value;
                                            var input2 = document.getElementById("input2").value;

                                            // Ensure both inputs have values before calculating
                                            if (input1 !== '' && input2 !== '') {
                                                var result = parseFloat(input1) - parseFloat(input2);
                                                document.getElementById("result").value = result;
                                            } else {
                                                document.getElementById("result").value = ''; // Clear result if inputs are empty
                                            }
                                        }

                                        // Add event listeners to both input boxes to trigger calculation on input
                                        document.getElementById("input1").addEventListener("input", calculateDifference);
                                        document.getElementById("input2").addEventListener("input", calculateDifference);
                                    </script>
                                    <!---- Display the demand layout------------->
                                        <div class="row">
                                            <div class="col-md-12">
                                                <p class="text-center text-info">त्रैमासिक मांग </p>
                                          <div class="table-responsive">
                                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; font-size:11px; width: 100%;">
                                        <?php
                                        $status=0;
                                        
                                            $sqler = "SELECT * FROM b_p_demand where sector='$sector' and sec_status='Pending'";
                                        $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                        if(empty($resulter))
                                        {
                                            echo "Data found";
                                        }
                                        else
                                        if(mysqli_num_rows($resulter))
                                        {

                                       
                                        ?>
                                            <thead>
                                                <tr>
                                                    <th>क्रस0</th>
                                                    <th>वित्तीय वर्ष</th>
                                                    <th>त्रैमास</th>
                                                    <th>केला खाने वाले लाभार्थियों की सं0 </th>
                                                    <th>अण्डा खाने वाले लाभार्थी </th>
                                                    <th>अण्डा ना खाने वाले लाभार्थी </th>
                                                    <th>CDPO Approval Status</th>
                                                    <th>Edit</th>
                                                    <th>Delete</th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $rt = 1;

                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                    $status=$rower['sec_status'];
                                                    if($status=='Pending')
                                                    {
 
                                                ?>
                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $rower['fin_yr'] ?></td>
                                                        <td><?php echo $rower['qtr_dmd'] ?></td>
                                                        <td><?php echo $rower['kela_chips_bene'] ?></td>
                                                        <td><?php echo $rower['egg_bene'] ?></td>
                                                        <td><?php echo $rower['not_eat_egg_bene'] ?></td>
                                                        <td><?php echo $rower['sec_status'] ?></td>
                                                        
                                                        <td><a href="edit_bal_poshan.php?edit=<?php echo $rower['id']; ?>" class="edit-link switch-modal">Edit</a></td>
                                                        <td><a href="demand_bal_poshan.php?delete=<?php echo $rower['id']; ?>" class="edit-link switch-modal">Delete</a></td>
                                                        
                                                        

                                                    </tr>
                                                    
                                                    
                                                <?php
                                                } 
                                                 }
                                             }
                                             

                                          // End if statment of Approve         
                                        
                                            ?>

                                            </tbody>
                                        </table>    
                                            </div>

                                        </div><!----- End of Pending data display------>


                                        <!------Approve list by cdpo------->
                                        <div class="table-responsive bg-subtle-primary">
                                        <?php
                                        $sqler = "SELECT * FROM b_p_demand where sector='$sector' and sec_status='Approve'";
                                        $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                        if(empty($resulter))
                                        {
                                            echo "Data found";
                                        }
                                        else if(mysqli_num_rows($resulter))
                                        {
                                        ?>
                                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; font-size:11px; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>क्रस0</th>
                                                    <th>वित्तीय वर्ष</th>
                                                    <th>त्रैमास</th>
                                                    <th>केला खाने वाले लाभार्थियों की सं0 </th>
                                                    <th>अण्डा खाने वाले लाभार्थी </th>
                                                    <th>अण्डा ना खाने वाले लाभार्थी </th>
                                                    <th>CDPO Approval Status</th>
                                                    <th>DPO Status</th>
                                                    

                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $rt = 1;

                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                    $status=$rower['sec_status'];
                                                    
 
                                                ?>
                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $rower['fin_yr'] ?></td>
                                                        <td><?php echo $rower['qtr_dmd'] ?></td>
                                                        <td><?php echo $rower['kela_chips_bene'] ?></td>
                                                        <td><?php echo $rower['egg_bene'] ?></td>
                                                        <td><?php echo $rower['not_eat_egg_bene'] ?></td>
                                                        <td><?php echo $rower['sec_status'] ?></td>
                                                        <td><?php echo $rower['cdpo_status'] ?></td>
                                                    </tr>
                                                    
                                                    
                                                <?php
                                                
                                                 }
                                             }
                                             

                                          // End if statment of Approve         
                                        
                                            ?>

                                            </tbody>
                                        </table>    
                                            </di>

                                        </div> <!------End of Approve list cdpo ------->
                                       

                                    </div>
                                    <!--- End of Display the layout -------------->
                                    <!-- Second Modal -->
                                   <?php 
                                   if(isset($_GET['delete']))
                                   {
                                    $delete=$_GET['delete'];
                                    $sql="delete from b_p_demand where id='$delete'";
                                    $result=mysqli_query($con, $sql)or die("Error:database not connected");
                                    if ($result) {
                                                
                                        echo "<script>
                                            Swal.fire({
                                                title: 'Information Deleted Successfully',
                                                icon: 'success'
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    window.open('demand_bal_poshan.php', '_self');
                                                }
                                            });
                                        </script>";
                                    } else {
                    
                                        echo "<script>
                                            Swal.fire({
                                                title: 'Something went wrong',
                                                text: 'Error: 527',
                                                icon: 'error'
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    window.open('demand_bal_poshan.php', '_self');
                                                }
                                            });
                                        </script>";
                                    }
                                   }
                                   ?>
                                    <!--- End of Edit Form ---------------->


                                          
                                  

                                </div>
                            </div>

                            <!-- END ROW -->

                        </div><!----Cart End----->
                        <!-- container-fluid -->
                    </div>
                    <!-- End Page-content -->
                    

<!--- Edit Java Script --------->


                </div>
                <!-- end main content-->

            </div>
            </div>
            </div>
            <!-- END layout-wrapper -->

            <!-- Right Sidebar -->
           
            <!-- /Right-bar -->

            <?php include 'bottom_links.php'; ?>
</body>

</html>