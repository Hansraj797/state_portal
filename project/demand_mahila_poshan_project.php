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
                        <?php  $project_code = $_SESSION['project_code'];
                                                $project_name=$_SESSION['project_name'];
                                             $district = $_SESSION['district']; 
                                             $sdname = $_SESSION['sdname'];
                                             ?>
                        <div class="col-xl-12 col-md-12">
                            <div class="card">
                                <div class="card-body" style="min-height:600px;">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-md flex-shrink-0">
                                            <span class="avatar-title bg-subtle-primary text-primary rounded fs-2">
                                                <i class="ri-building-line"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h4 class="fs-4 flex-grow-1 mb-3 py-3">मुख्यमंत्री महिला पोषण योजना अवलोकन(डिमांड पैनल)<br> <small><?php echo $district."/".$project_name;  ?></small><hr></h4>

                                        </div>
                                    </div>


                            <!----Pending List--->
                                    <div class="table-responsive">
                                    <strong> <p class="text-info px-4">Depamd from Supervisor(Pending)</p></strong>
                                        <table id="datatable-buttons"  class="table table responsive nowrap" style="border-collapse: collapse; border-spacing: 0; font-size:10px; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>S.no</th>
                                                    <th>District</th>
                                                    <th>Project name</th>
                                                    <th>Sector name</th>
                                                    <th>Financial Year</th>
                                                    <th>Qtr Demand</th>
                                                    <th>Khajur Bene</th>
                                                    <th>Egg Bene</th>
                                                    <th>Not Cosume Egg Bene</th>
                                                    <th>Current Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $rt = 1;
                                               
                                            //   echo  $sqler = "SELECT * FROM m_p_demand where sdname='$district' and project_name='$project_name' and sec_status='Pending'";
                                            //     $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
                                            //     if(empty($resulter))
                                            //         {
                                            //             echo "<center><p class='text-danger'>-----Data Not Found------</p></center>";
                                                        
                                            //         }  
                                            //         else if($rower = mysqli_fetch_array($resulter))

                                               
                                            //      {
                                                     
                                                $sqler = "SELECT * FROM m_p_demand where project_name='$project_name' and sec_status='Pending'";
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                ?>
                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $rower['district'] ?></td>
                                                        <td><?php echo $rower['project_name'] ?></td>
                                                        <td><?php echo $rower['sector'] ?></td>
                                                        <td><?php echo $rower['fin_yr'] ?></td>
                                                        <td><?php echo $rower['qtr_dmd'] ?></td>
                                                        <td><?php echo $rower['khajur_bene'] ?></td>
                                                        <td><?php echo $rower['egg_bene'] ?></td>
                                                       
                                                        <td><?php echo $rower['tot_noteat_egg_bene'] ?></td>
                                                        <td><?php echo $rower['sec_status'] ?></td>
                                                        <td>   
                                                        <a href='demand_mahila_poshan_project.php?update=<?php echo $rower['id'] ?>' class="btn btn-success">Click to Approve</a></td>
                                                        
                                                        
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>

                                    </div><!----End of Pending List--->

                                    <!----#####----- Approve list -------->

                                    <div class="table-responsive bg-subtle-primary">
                                       <strong> <p class="text-info px-3">Approve List By CDPO</p></strong>
                                        <table id="datatable-buttons" class="table table responsive nowrap" style="border-collapse: collapse; border-spacing: 0; font-size:10px; width: 100%;">
                                        <thead>
                                                <tr>
                                                    <th>S.no</th>
                                                    <th>District</th>
                                                    <th>Project name</th>
                                                    <th>Sector name</th>
                                                    <th>Financial Year</th>
                                                    <th>Qtr Demand</th>
                                                    <th>Khajur Bene</th>
                                                    <th>Egg Bene</th>
                                                    <th>Not Cosume Egg Bene</th>
                                                    <th>CDPO Status</th>
                                                    <th>DPO Status</th>
                                                    <th>Action</th>
                                                    
                                                </tr>
                                            </thead>
                                        <?php
                                                $rt = 1;
                                               
                                                $sqler = "SELECT * FROM m_p_demand where project_name='$project_name' and sec_status='Approve'";
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                    if($rower)
                                                    {
                                                ?>   
                                        
                                            <tbody>
                                               
                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $rower['district'] ?></td>
                                                        <td><?php echo $rower['project_name'] ?></td>
                                                        <td><?php echo $rower['sector'] ?></td>
                                                        <td><?php echo $rower['fin_yr'] ?></td>
                                                        <td><?php echo $rower['qtr_dmd'] ?></td>
                                                        <td><?php echo $rower['khajur_bene'] ?></td>
                                                        <td><?php echo $rower['egg_bene'] ?></td>
                                                       
                                                        <td><?php echo $rower['tot_noteat_egg_bene'] ?></td>
                                                        <td><?php echo $rower['sec_status'] ?></td>
                                                        <td><?php echo $rower['cdpo_status'] ?></td>
                                                        <td>   
                                                        <a href='demand_mahila_poshan_project.php?disapprove=<?php echo $rower['id'] ?>' class="btn btn-success">Disapprove</a></td>
                                                         
                                                       
                                                        
                                                        
                                                    </tr>
                                               <?php } 
                                                else{
                                                    ?>
                                                    <tr>
                                                        <td colspan="11" style="text-align:center;">no data found</td>
                                                        
                                                        
                                                    </tr>
                                                    <?php
                                                }
                                                }?>
                                            </tbody>
                                        </table>

                                    </div>
                                    <!---- End of Approve List ---------->
                                </div>
                            </div>
                        </div>
                        <?php 
                         if (isset($_GET['update'])) {
                            $id=$_GET['update'];
                            $sqler = "UPDATE m_p_demand  SET sec_status='Approve', cdpo_status='Pending' where id='$id'";
                            $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
                            if ($resulter) {
                                // Success message with SweetAlert
                                echo "<script>
                                    Swal.fire({
                                        title: 'Information Updated',
                                        icon: 'success',
                                        timer: 5000
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.open('demand_mahila_poshan_project.php', '_self');
                                        }
                                    });
                                </script>";
                              
                            } else {
                                // Error message with SweetAlert
                                echo "<script>
                                    Swal.fire({
                                        title: 'Something went wrong',
                                        text: 'Error: 527',
                                        icon: 'error'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.open('demand_mahila_poshan_project.php', '_self');
                                        }
                                    });
                                </script>";
                            }
                        }
                        ?>
                        
                        
                        <?php 
                         if (isset($_GET['disapprove'])) {
                            $id=$_GET['disapprove'];
                            $sqler = "UPDATE m_p_demand  SET sec_status='Pending', cdpo_status='Pending' where id='$id'";
                            $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
                            if ($resulter) {
                                // Success message with SweetAlert
                                echo "<script>
                                    Swal.fire({
                                        title: 'Information Updated',
                                        icon: 'success',
                                        timer: 5000
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.open('demand_mahila_poshan_project.php', '_self');
                                        }
                                    });
                                </script>";
                              
                            } else {
                                // Error message with SweetAlert
                                echo "<script>
                                    Swal.fire({
                                        title: 'Something went wrong',
                                        text: 'Error: 527',
                                        icon: 'error'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.open('demand_mahila_poshan_project.php', '_self');
                                        }
                                    });
                                </script>";
                            }
                        }
                        ?>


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
  
    <!-- /Right-bar -->

    <?php include 'bottom_links.php'; ?>
</body>

</html>