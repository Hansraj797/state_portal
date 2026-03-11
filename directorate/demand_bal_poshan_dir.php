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
                                <div class="card-body" style="min-height:600px;">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-md flex-shrink-0">
                                            <span class="avatar-title bg-subtle-primary text-primary rounded fs-2">
                                                <i class="ri-building-line"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h4 class="fs-4 flex-grow-1 mb-3 py-3">मुख्यमंत्री बाल पोषण योजना अवलोकन(डिमांड पेनल)<br><hr></h4>

                                        </div>
                                    </div>


                            <!----Pending List--->
                                    <div class="table-responsive">
                                    <strong> <p class="text-info px-4">Bal Poshan Demand</p></strong>
                                        <table id="datatable-buttons" class="table table responsive nowrap" style="border-collapse: collapse; border-spacing: 0; font-size:10px; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>S.no</th>
                                                    <th>District</th>
                                                    <th>Project name</th>
                                                    <th>Sector name</th>
                                                  <!--  <th>Financial Year</th>--->
                                                    <th>Qtr</th>
                                                    <th>Banana Bene</th>
                                                    <th>Egg Bene</th>
                                                    <th>Not Consume Egg</th>
                                                  <th>Sector Status</th> 
                                                    <th>CDPO Status</th>
                                                    <th>DPO Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $rt = 1;
                                               
                                                $sqler = "SELECT * FROM b_p_demand";
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                    if($rower)
                                                    {
                                                ?>
                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $rower['district'] ?></td>
                                                        <td><?php echo $rower['project_name'] ?></td>
                                                        <td><?php echo $rower['sector'] ?></td>
                                                      <!--  <td><?php // echo $rower['fin_yr'] ?></td> --->
                                                        <td><?php echo $rower['qtr_dmd'] ?></td>
                                                        <td><?php echo $rower['kela_chips_bene'] ?></td>
                                                        <td><?php echo $rower['egg_bene'] ?></td>
                                                       
                                                        <td><?php echo $rower['not_eat_egg_bene'] ?></td>
                                                       <td><?php  echo $rower['sec_status'] ?></td> 
                                                        <td><?php echo $rower['cdpo_status'] ?></td>
                                                        <td><?php echo $rower['dir_status'] ?></td>
                                                        
                                                        
                                                        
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

                                    </div><!----End of Pending List--->

                                    <!----#####----- Approve list -------->

                                    <div class="table-responsive bg-subtle-primary">
                                       <strong> <p class="text-info px-3">Approve By DPO</p></strong>
                                        <table id="datatable-buttons" class="table table responsive nowrap" style="border-collapse: collapse; border-spacing: 0; font-size:10px; width: 100%;">
                                        <thead>
                                                <tr>
                                                    <th>S.no</th>
                                                    <th>District</th>
                                                    <th>Project name</th>
                                                    <th>Sector name</th>
                                                    <th>Financial Year</th>
                                                    <th>Qtr</th>
                                                    <th>Banana Bene</th>
                                                    <th>Egg Bene</th>
                                                    <th>Not Consume Egg</th>
                                                    <th>CDPO Status</th>
                                                    <th>DPO Status</th>
                                                    
                                                </tr>
                                            </thead>
                                        <?php
                                                $rt = 1;
                                               
                                                $sqler = "SELECT * FROM b_p_demand where sec_status='Approve' and cdpo_status='Approve' and dir_status='Approve'";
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
                                                        <td><?php echo $rower['kela_chips_bene'] ?></td>
                                                        <td><?php echo $rower['egg_bene'] ?></td>
                                                       
                                                        <td><?php echo $rower['not_eat_egg_bene'] ?></td>
                                                        <td><?php echo $rower['sec_status'] ?></td>
                                                        <td><?php echo $rower['cdpo_status'] ?></td>
                                                         
                                                       
                                                        
                                                        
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