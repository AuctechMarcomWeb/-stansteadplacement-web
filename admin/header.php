<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Stanstead Placement Inc </title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="./images/logo-footer.png">
    <link href="./vendor/pg-calendar/css/pignose.calendar.min.css" rel="stylesheet">
    <link href="./vendor/chartist/css/chartist.min.css" rel="stylesheet">
    <link href="./css/style.css" rel="stylesheet">
<!-- Datatable -->
    <link href="./vendor/datatables/css/jquery.dataTables.min.css" rel="stylesheet">
    <!-- Custom Stylesheet -->
    <link href="./css/style.css" rel="stylesheet">
    
 <script src="https://code.jquery.com/jquery-3.7.1.js" ></script>
    <script>
        $(document).ready(function(){
            // Allowed extensions
            const allowed = [
                '.jpg','.jpeg','.png','.webp','.gif','.pdf','.docx','.heic','.heif'
            ];
        
            // Convert to accept string for HTML input
            const acceptStr = allowed.join(',');
        
            // Apply to all file inputs on page load
            $('input[type="file"]').attr('accept', acceptStr);
        
            // Optional: prevent pasting/dragging of disallowed files
            $(document).on('change', 'input[type="file"]', function(){
                const files = this.files;
                if(!files) return;
                for(let i=0;i<files.length;i++){
                    const f = files[i];
                    const ext = '.' + f.name.split('.').pop().toLowerCase();
                    if(allowed.indexOf(ext) === -1){
                        alert('Only image/PDF/DOCX files are allowed!');
                        $(this).val(''); // reset input
                        return;
                    }
                }
            });
        });
    </script>
</head>

<body>

    <!--*******************
        Preloader start
    ********************-->
    <div id="preloader">
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <!--*******************
        Preloader end
    ********************-->


    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        <!--**********************************
            Nav header start
        ***********************************-->
        <div class="nav-header">
            <a href="index.php" class="brand-logo">
                <img class="logo-abbr" src="./images/logo-footer.png" alt="">
                <!--<img class="logo-compact" src="./images/logo-text.png" alt="">-->
                <!--<img class="brand-title" src="./images/logo-text.png" alt="">-->
            </a>

            <div class="nav-control">
                <div class="hamburger">
                    <span class="line"></span><span class="line"></span><span class="line"></span>
                </div>
            </div>
        </div>
        <!--**********************************
            Nav header end
        ***********************************-->

        <!--**********************************
            Header start
        ***********************************-->
        <div class="header">
            <div class="header-content">
                <nav class="navbar navbar-expand">
                    <div class="collapse navbar-collapse justify-content-between">
                        <div class="header-left">
                            <div class="search_bar dropdown">
                                <!--<span class="search_icon p-3 c-pointer" data-toggle="dropdown">-->
                                <!--    <i class="mdi mdi-magnify"></i>-->
                                <!--</span>-->
                                <!--<div class="dropdown-menu p-0 m-0">-->
                                <!--    <form>-->
                                <!--        <input class="form-control" type="search" placeholder="Search" aria-label="Search">-->
                                <!--    </form>-->
                                <!--</div>-->
                            </div>
                        </div>

                        <ul class="navbar-nav header-right">
                            
                            <li class="nav-item dropdown header-profile">
                                <a class="nav-link" href="#" role="button" data-toggle="dropdown">
                                    <i class="mdi mdi-account"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <!--<a href="./app-profile.html" class="dropdown-item">-->
                                    <!--    <i class="icon-user"></i>-->
                                    <!--    <span class="ml-2">Profile </span>-->
                                    <!--</a>-->
                                    <!--<a href="./email-inbox.html" class="dropdown-item">-->
                                    <!--    <i class="icon-envelope-open"></i>-->
                                    <!--    <span class="ml-2">Inbox </span>-->
                                    <!--</a>-->
                                    <a href="./logout.php" class="dropdown-item">
                                        <i class="icon-key"></i>
                                        <span class="ml-2">Logout </span>
                                    </a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
        <!--**********************************
            Header end ti-comment-alt
        ***********************************-->

        <!--**********************************
            Sidebar start
        ***********************************-->
        <div class="quixnav">
            <div class="quixnav-scroll">
                <ul class="metismenu" id="menu">
                    <li class="nav-label first">Main Menu</li>
                    <!-- <li><a href="index.html"><i class="icon icon-single-04"></i><span class="nav-text">Dashboard</span></a>
                    </li> -->
                    <li><a class="has-arrow" href="javascript:void()" aria-expanded="false"><i
                                class="icon icon-single-04"></i><span class="nav-text">Admin</span></a>
                        <ul aria-expanded="false">
                            <li><a href="./index.php">Dashboard</a></li>
                            
                        </ul>
                    </li>

                    
                   
                   

                   
                    
                    <li class="nav-label">Table</li>
                    <li><a class="has-arrow" href="javascript:void()" aria-expanded="false"><i
                                class="icon icon-layout-25"></i><span class="nav-text">Inquiry List</span></a>
                        <ul aria-expanded="false">
                           
                            <li><a href="employeeList.php">Employee Inquiry List</a></li>
                        </ul>
                         <ul aria-expanded="false">
                           
                            <li><a href="employersList.php">Employers Inquiry List</a></li>
                        </ul>
                         <ul aria-expanded="false">
                           
                            <li><a href="contactList.php">Contact Inquiry List</a></li>
                        </ul>
                    </li>

                   
                </ul>
            </div>
        </div>
        <!--**********************************
            Sidebar end
        ***********************************-->
        
       