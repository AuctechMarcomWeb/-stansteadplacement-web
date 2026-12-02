 <?php include 'check_session.php' ?>
 <?php include 'header.php' ?>
  <?php include 'db_con.php' ?>
 <?php


// Query to get total employee count
$sql = "SELECT COUNT(*) AS total FROM employees";
$result = $con->query($sql);


    $row = $result->fetch_assoc();
    $tot_employee = $row["total"];
    
    // Query to get total employers count
$sql = "SELECT COUNT(*) AS total FROM employerr";
$result = $con->query($sql);


    $row = $result->fetch_assoc();
    $tot_employers = $row["total"];
    
    // Query to get total contact count
$sql = "SELECT COUNT(*) AS total FROM contact";
$result = $con->query($sql);


    $row = $result->fetch_assoc();
    $tot_contact = $row["total"];


// Close connection
$con->close();
?>

        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
            <div class="container-fluid">
                <div class="row page-titles mx-0">
                    <div class="col-sm-6 p-md-0">
                        <div class="welcome-text">
                            <h4>Hi, Super Admin</h4>
                            <p class="mb-0">Stanstead Placement dashboard</p>
                        </div>
                    </div>
                    <!--<div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">-->
                    <!--    <ol class="breadcrumb">-->
                    <!--        <li class="breadcrumb-item"><a href="javascript:void(0)">Layout</a></li>-->
                    <!--        <li class="breadcrumb-item active"><a href="javascript:void(0)">Blank</a></li>-->
                    <!--    </ol>-->
                    <!--</div>-->
                </div>

                <div class="row">
                    <!--<div class="col-lg-3 col-sm-6">-->
                    <!--    <div class="card">-->
                    <!--        <div class="stat-widget-one card-body">-->
                    <!--            <div class="stat-icon d-inline-block">-->
                    <!--                <i class="ti-money text-success border-success"></i>-->
                    <!--            </div>-->
                    <!--            <div class="stat-content d-inline-block">-->
                    <!--                <div class="stat-text">Employers</div>-->
                    <!--                <div class="stat-digit">1,012</div>-->
                    <!--            </div>-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</div>-->
                    <div class="col-lg-4 col-sm-6">
                        <div class="card">
                            <div class="stat-widget-one card-body">
                                <div class="stat-icon d-inline-block">
                                    <i class="ti-layout-grid2 text-pink border-pink"></i>
                                </div>
                                 <a href="employeeList.php">
                                <div class="stat-content d-inline-block">
                                    <div class="stat-text">Total Employees Inquiry</div>
                                    <div class="stat-digit"><?php echo $tot_employee ?></div>
                                </div>
                                 </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        <div class="card">
                            <div class="stat-widget-one card-body">
                                <div class="stat-icon d-inline-block">
                                    <i class="ti-user text-primary border-primary"></i>
                                </div>
                          <a href="employersList.php">
                                <div class="stat-content d-inline-block">
                                    <div class="stat-text">Employers</div>
                                    <div class="stat-digit"><?php echo $tot_employers ?></div>
                                </div>
                                 </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-sm-6">
                        <div class="card">
                            <div class="stat-widget-one card-body">
                                <div class="stat-icon d-inline-block">
                                    <i class="ti-link text-danger border-danger"></i>
                                </div>
                                 <a href="contactList.php">
                                <div class="stat-content d-inline-block">
                                    <div class="stat-text">Contact Us</div>
                                    <div class="stat-digit"><?php echo $tot_contact ?></div>
                                </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
               
                
               
            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->

 <?php include 'footer.php' ?>
     