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
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">Edit/Update Mahalaxmi Kit Demand 2024-25</h3>
                                        </div>
                                        <!-- <button type="button" style="float:right;" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".bs-example-modal-lg"><i class="fa fa-plus"></i> Register New Child</button> -->
                                    </div>
                                    <div class="table-responsive">
                                        <?php
                                        $district = $_SESSION['district'];
                                        $db_name = $_SESSION['sdname'];
                                        $sector = $_SESSION['sector'];
                                        
                                        ?>
                                           
                                           

                                    <!---- Edit form -------------------->
                                    <!-- Second Modal -->
                                    
                                              
                                                <div class="row" style="min-height:500px;">
                                                    <div class="col-md-12">
                                                        <div class="col-md-2">

                                                        </div>
                                                        <div class="col-md-8">
                                                        <?php 
                                                if(isset($_GET['id'])) {
                                                   $id = $_GET['id'];
                                                   $_SESSION['id']=$id;
                                                   $edit_id=$_SESSION['id'];
                                                   $sql = "SELECT * FROM mahalaxmi_demand where sector='$sector' and id='$id'";
                                                   $result = mysqli_query($con, $sql) or die("Error:databaase not conected 123");
                                                   while ($row = mysqli_fetch_array($result)) {
                                                    // Database connection
                                                    // Fetch item data from the database
                                                   
                                                ?>
                                                <form id="editForm" action="" method="post">
                                                    <input type="hidden" id="itemId" name="id">
                                                    <div class="form-group">
                                                        <label for="sector">Sector</label>
                                                        <input type="text" class="form-control" id="sector" value="<?php echo $row['sector']; ?>" readonly  name="sector">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="quarter">Quarter</label>
                                                        <select name="quarter" class="form-control" required>
                                                                <option selected  disabled value> Select Any One</option>
                                                            <option value="Apr-May-June">First Quater(Apr/May/June)</option>
                                                            <option value="July-Aug-Sept">Second Quater(July/Aug/Sept)</option>
                                                            <option value="Oct-Nov-Dec">Third Quater(Oct/Nov/Dec)</option>
                                                            <option value="Jan-Feb-March">Fourth Quater(Jan/Feb/March)</option>
                                                            
                                                            </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="eggs">Beneficiary(in No)</label>
                                                        <input type="text" class="form-control" id="bene" name="bene" value="<?php echo $row['bene']; ?>">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="khajur">Kits Requirement</label>
                                                        <input type="text" class="form-control" id="kit" name="req_kit" value="<?php echo $row['req_kit']; ?>">
                                                    </div>
                                                    <div class="form-group">
                                                    <button type="submit" class="btn btn-primary form-control" name="save">Save Changes</button>
                                                    </div>
                                                </form>
                                                <?php } }?>   
                                                         </div>
                                                     <div class="col-md-2">
                                                            
                                                    </div>
                                                    </div>
                                               
                                            </div>
                                          <?php 
                                          if(isset($_POST['save']))
                                          {
                                            $edit_id=$_SESSION['id'];
                                            $bene=$_POST['bene'];
                                            $req_kit=$_POST['req_kit'];
                                            $quarter=$_POST['quarter'];
                                            $sql="update mahalaxmi_demand set bene='$bene', quarter='$quarter', req_kit='$req_kit', sec_status='Pending', cdpo_status='Pending' where id='$edit_id'";
                                            $result=mysqli_query($con, $sql)or die("Error:database not connected:Edited info");
                                            if ($result) {
                                                
                                                echo "<script>
                                                    Swal.fire({
                                                        title: 'Information Submitted Successfully',
                                                        icon: 'success'
                                                    }).then((result) => {
                                                        if (result.isConfirmed) {
                                                            window.open('demand_mahalaxmi.php', '_self');
                                                        }
                                                    });
                                                </script>";
                                            } else {
                            
                                                echo "<script>
                                                    Swal.fire({
                                                        title: 'Something went wrong:Edit only Pending Status',
                                                        text: 'Error: 527',
                                                        icon: 'error'
                                                    }).then((result) => {
                                                        if (result.isConfirmed) {
                                                            window.open('demand_mahalaxmi.php', '_self');
                                                        }
                                                    });
                                                </script>";
                                            }

                                          }
                                          
                                          ?>

                                    <!--- End of Edit Form ---------------->
                               <!------###########------ Delete Query ------#################--------->
                               <?php 
                               if(isset($_GET['delete']))
                               {
                                $id=$_GET['delete'];
                                $sql="delete from mahalaxmi_demand where id='$id'";
                                $result=mysqli_query($con, $sql)or die("Error:database not connected");
                                if ($result) {
                                                
                                    echo "<script>
                                        Swal.fire({
                                            title: 'Deleted Submitted Successfully',
                                            icon: 'success'
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                window.open('demand_mahalaxmi.php', '_self');
                                            }
                                        });
                                    </script>";
                                } else {
                
                                    echo "<script>
                                        Swal.fire({
                                            title: 'Something went wrong:Delete only Pending Status',
                                            text: 'Error: 527',
                                            icon: 'error'
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                window.open('demand_mahalaxmi.php', '_self');
                                            }
                                        });
                                    </script>";
                                }

                               }
                               

                                ?>

                                          
                                    </div>

                                </div>
                            </div>

                            <!-- END ROW -->

                        </div>
                        <!-- container-fluid -->
                    </div>
                    <!-- End Page-content -->
                  

                   




<!--- Edit Java Script ---------

!--- End of Edit Java Script --------->
                </div>
                <!-- end main content-->

            </div>
            <!-- END layout-wrapper -->

            <!-- Right Sidebar -->
           
            <!-- /Right-bar -->

            <?php include 'bottom_links.php'; ?>
</body>

</html>