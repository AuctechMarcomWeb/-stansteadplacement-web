 
 <?php include 'check_session.php' ?>
 <?php include 'header.php' ?>
  <?php include 'db_con.php' ?>
 
 <?php
$sql = "SELECT * FROM contact ORDER BY id DESC";
$result = $con->query($sql);
?>
  
 
  <div class="content-body">
            <div class="container-fluid">
                <div class="row page-titles mx-0">
                    <div class="col-sm-6 p-md-0">
                        <div class="welcome-text">
                            <h4>Hi, Super Admin!</h4>
                            <span class="ml-1">Contact Inquiry List</span>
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


                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Contact List</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="example" class="display" style="min-width: 845px">
                                        <thead>
                                            <tr>
                                                <th>S. No.</th>
                                                 <th>Full Name</th>
                                                <th>Age</th>
                                                <th>Education</th>
                                                <th>Mobile</th>
                                                <th>Email</th>
                                                <th>Prior Exp</th>
                                                <th>Immigration Status</th>
                                                <th>Subject</th>
                                                <th>Message</th>
                                                <th>Action</th>
                                                
                                            </tr>
                                        </thead>
                                       <tbody style="color: black" >
                                            <?php
                                            if ($result->num_rows > 0) {
                                                $employees = $result->fetch_all(MYSQLI_ASSOC); 
                                                 $serialNo = 1; 
                                                foreach ($employees as $row) {
                                                    ?>
                                                   <tr id="contact-row-<?php echo $row['id']; ?>">
                                                         <td><?php echo $serialNo++; ?></td>
                                                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['age']); ?></td>
                                                         <td><?php echo htmlspecialchars($row['education']); ?></td>
                                                         <td><?php echo htmlspecialchars($row['mobile']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['prior_exp']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['immigrs_status']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['subject']); ?></td> 
                                                        <td><?php echo htmlspecialchars($row['message']); ?></td>
                                                        <td>
                                                            <button class="btn btn-danger btn-sm delete-btn" data-id="<?php echo $row['id']; ?>" data-type="contact">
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
    