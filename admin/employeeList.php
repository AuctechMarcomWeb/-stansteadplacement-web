 
 <?php include 'check_session.php' ?>
 <?php include 'header.php' ?>
  
 
 <?php
include 'db_con.php';

$from = $_GET['from_date'] ?? '';
$to = $_GET['to_date'] ?? '';

$sql = "SELECT * FROM employees WHERE 1";

if (!empty($from) && !empty($to)) {
    $sql .= " AND DATE(created_at) BETWEEN '" . $con->real_escape_string($from) . "' AND '" . $con->real_escape_string($to) . "'";
}

$sql .= " ORDER BY created_at DESC";

$result = $con->query($sql);


if (!$result) {
    echo "Error: " . $con->error;
}
?>
  
 
  <div class="content-body">
            <div class="container-fluid">
                <div class="row page-titles mx-0">
                    <div class="col-sm-6 p-md-0">
                        <div class="welcome-text">
                            <h4>Hi, Super Admin!</h4>
                            <span class="ml-1">Employee Inquiry List</span>
                        </div>
                    </div>
                    <!--<div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">-->
                    <!--    <ol class="breadcrumb">-->
                    <!--        <li class="breadcrumb-item"><a href="javascript:void(0)">Table</a></li>-->
                    <!--        <li class="breadcrumb-item active"><a href="javascript:void(0)">Datatable</a></li>-->
                    <!--    </ol>-->
                    <!--</div>-->
                </div>
                <!-- row -->
                
               <form method="GET" class="mb-3">
    <div class="row">
        <div class="col-md-3">
            <label>From Date:</label>
            <input type="date" name="from_date" class="form-control" value="<?php echo isset($_GET['from_date']) ? $_GET['from_date'] : ''; ?>">
        </div>
        <div class="col-md-3">
            <label>To Date:</label>
            <input type="date" name="to_date" class="form-control" value="<?php echo isset($_GET['to_date']) ? $_GET['to_date'] : ''; ?>">
        </div>
        <div class="col-md-3 align-self-end">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="employeeList.php" class="btn btn-secondary">Reset</a>
        </div>
    </div>
</form>


                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Employee List</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="example" class="display" style="min-width: 845px">
                                        <thead >
                                            <tr>
                                                <th>S. No.</th>
                                                <th>Date</th>
                                                 <th>Name</th>
                                                <th>Mobile</th>
                                                <th>Email</th>
                                                <th>Age</th>
                                                <th>Education</th>
                                                <th>Industry</th>
                                                 <th>Preferred Industry</th>
                                                <th>Availability</th>
                                                <th>Type</th>
                                                <th>CCQ</th> 
                                                <th>Trades</th>
                                                <th>Level</th> 
                                                <th>Forklift license</th> 
                                                <th>Other license</th> 
                                                <th>Experience</th>
                                                <th>Vehicle</th> 
                                                <th>Address</th>
                                                <th>Languages</th>
                                                <th>Immigration Status</th>
                                                <th>View CV</th>
                                                <th>Action</th>
                                                
                                            </tr>
                                        </thead>
                                       <tbody style="color: black">
                                            <?php
                                            if ($result->num_rows > 0) {
                                                $employees = $result->fetch_all(MYSQLI_ASSOC);
                                                 $serialNo = 1;
                                                foreach ($employees as $row) {
                                                    ?>
                                                   <tr id="employee-row-<?php echo $row['id']; ?>">
                                                        <td><?php echo $serialNo++; ?></td>
                                                         <td><?php echo date('d-m-y', strtotime($row['created_at'])); ?></td>
                                                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                                         <td><?php echo htmlspecialchars($row['email']); ?></td>
                                                         <td><?php echo htmlspecialchars($row['age']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['education']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['industry']); ?></td>
                                                         <td><?php echo htmlspecialchars($row['prefrd_industry']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['availability']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['type']); ?></td> 
                                                        <td><?php echo htmlspecialchars($row['spc_qual_lic']); ?></td> 
                                                        <td><?php echo htmlspecialchars($row['trades']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['level']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['forklift_license']); ?></td> 
                                                        <td><?php echo htmlspecialchars($row['other_license']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['experience']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['vehicle']); ?></td> 
                                                       <td>
                                                            <?php 
                                                                echo htmlspecialchars($row['address']) . ', ' . 
                                                                     htmlspecialchars($row['city']) . ', ' . 
                                                                     htmlspecialchars($row['state']) . ' - ' . 
                                                                     htmlspecialchars($row['pincode']); 
                                                            ?>
                                                        </td>
                                                        <td><?php echo htmlspecialchars($row['languages']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['immigration_status']); ?></td>
                                                        <td>
                                                            <?php 
                                                            // Get the base URL dynamically
                                                            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
                                                            $host = $_SERVER['HTTP_HOST'];
                                                            $base_url = $protocol . $host . '/stanplace/';
                                                            ?>
                                                            <a href="<?php echo $base_url . htmlspecialchars($row['cv_path']); ?>" target="_blank" class="btn btn-primary btn-sm">
                                                                View CV
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <button class="btn btn-danger btn-sm delete-btn" data-id="<?php echo $row['id']; ?>" data-type="employee">
                                                                Delete
                                                            </button>
                                                        </td>
                                                       
                                                    </tr>
                                                    <?php
                                                }
                                            } else {
                                                echo "<tr><td colspan='9'>No employees found</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        
        <?php include 'footer.php' ?>
        
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
        $(document).ready(function() {
            $('.delete-btn').click(function() {
                var id = $(this).data('id');
                var type = $(this).data('type');
                var row = $('#' + type + '-row-' + id);
                
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: 'delete_record.php',
                            type: 'POST',
                            data: {id: id, type: type},
                            dataType: 'json',
                            success: function(response) {
                                if(response.status === 'success') {
                                    Swal.fire(
                                        'Deleted!',
                                        response.message,
                                        'success'
                                    );
                                    row.fadeOut(500, function() {
                                        $(this).remove();
                                    });
                                } else {
                                    Swal.fire(
                                        'Error!',
                                        response.message,
                                        'error'
                                    );
                                }
                            },
                            error: function() {
                                Swal.fire(
                                    'Error!',
                                    'An error occurred while deleting the record.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });
        });
        </script>
    