<?php
session_start();
error_reporting(0);
include('includes/config.php');

// If already logged in as student, redirect to result page
if (isset($_SESSION['slogin']) && $_SESSION['slogin'] != '') {
    header("Location: student-dashboard.php");
    exit();
}

$error = '';
if (isset($_POST['login'])) {
    $rollid = trim($_POST['rollid']);
    $password = $_POST['password'];

    if (empty($rollid) || empty($password)) {
        $error = "Please enter both Roll Number and Password.";
    } else {
        // Fetch student by roll number
        $sql = "SELECT StudentId, StudentName, RollId, Password, Status, ClassId FROM tblstudents WHERE RollId = :rollid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':rollid', $rollid, PDO::PARAM_STR);
        $query->execute();
        $result = $query->fetch(PDO::FETCH_OBJ);

        if ($result) {
            // Check if account is active
            if ($result->Status != 1) {
                $error = "Your account is deactivated. Please contact administrator.";
            } elseif (empty($result->Password)) {
                $error = "No password set for this account. Please contact administrator.";
            } elseif (password_verify($password, $result->Password)) {
                // Password is correct - regenerate session ID for security
                session_regenerate_id(true);

                // Set student session
                $_SESSION['slogin'] = $result->RollId;
                $_SESSION['student_id'] = $result->StudentId;
                $_SESSION['student_name'] = $result->StudentName;
                $_SESSION['student_class'] = $result->ClassId;

                // Check if this is a temporary password that requires change
                // We need to fetch the IsTempPassword flag
                $check_sql = "SELECT IsTempPassword FROM tblstudents WHERE StudentId = :student_id";
                $check_query = $dbh->prepare($check_sql);
                $check_query->bindParam(':student_id', $result->StudentId, PDO::PARAM_INT);
                $check_query->execute();
                $check_result = $check_query->fetch(PDO::FETCH_OBJ);

                if ($check_result && $check_result->IsTempPassword == 1) {
                    $_SESSION['force_password_change'] = true;
                    header("Location: student-change-password.php");
                    exit();
                }

                header("Location: student-dashboard.php");
                exit();
            } else {
                $error = "Invalid Roll Number or Password.";
            }
        } else {
            $error = "Invalid Roll Number or Password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Student Login | SRMS</title>
        <link rel="stylesheet" href="css/bootstrap.min.css" media="screen" >
        <link rel="stylesheet" href="css/font-awesome.min.css" media="screen" >
        <link rel="stylesheet" href="css/animate-css/animate.min.css" media="screen" >
        <link rel="stylesheet" href="css/icheck/skins/flat/blue.css" >
        <link rel="stylesheet" href="css/main.css" media="screen" >
        <script src="js/modernizr/modernizr.min.js"></script>
    </head>
    <body class="">
        <div class="main-wrapper">

            <div class="login-bg-color bg-black-300">
                <div class="row">
                    <div class="col-md-4 col-md-offset-4">
                        <div class="panel login-box">
                            <div class="panel-heading">
                                <div class="panel-title text-center">
                                    <h4>Student Login</h4>
                                </div>
                            </div>
                            <div class="panel-body p-20">


                                <form action="student-login.php" method="post">
                                    <div class="form-group">
                                        <label for="rollid">Roll ID</label>
                                        <input type="text" class="form-control" id="rollid" placeholder="Enter your Roll ID" autocomplete="off" name="rollid" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="password">Password</label>
                                        <input type="password" class="form-control" id="password" placeholder="Enter Your Password" autocomplete="off" name="password" required>
                                    </div>

                                    <div class="form-group mt-20">
                                        <div class="">
                                           <button type="submit" name="login" class="btn btn-success btn-labeled pull-right">Login<span class="btn-label btn-label-right"><i class="fa fa-check"></i></span></button>
                                            <div class="clearfix"></div>
                                        </div>
                                    </div>

                                       <div class="col-sm-6">
                                                               <a href="index.php">Back to Home</a>
                                                            </div>
                                                            <div class="col-sm-6 text-right">
                                                                <a href="student-forgot-password.php">Forgot Password?</a>
                                                            </div>
                                </form>

                                <?php if($error){?>
                                <div class="alert alert-danger left-icon-alert" role="alert">
                                    <strong>Oh snap!</strong> <?php echo htmlentities($error); ?>
                                </div>
                                <?php } ?>

                                <hr>

                            </div>
                        </div>
                        <!-- /.panel -->
                        <p class="text-muted text-center"><small>Student Result Management System</small></p>
                    </div>
                    <!-- /.col-md-6 col-md-offset-3 -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /. -->

        </div>
        <!-- /.main-wrapper -->

        <!-- ========== COMMON JS FILES ========== -->
        <script src="js/jquery/jquery-2.2.4.min.js"></script>
        <script src="js/jquery-ui/jquery-ui.min.js"></script>
        <script src="js/bootstrap/bootstrap.min.js"></script>
        <script src="js/pace/pace.min.js"></script>
        <script src="js/lobipanel/lobipanel.min.js"></script>
        <script src="js/iscroll/iscroll.js"></script>

        <!-- ========== PAGE JS FILES ========== -->
        <script src="js/icheck/icheck.min.js"></script>

        <!-- ========== THEME JS ========== -->
        <script src="js/main.js"></script>
        <script>
            $(function(){
                $('input.flat-blue-style').iCheck({
                    checkboxClass: 'icheckbox_flat-blue'
                });
            });
        </script>

        <!-- ========== ADD custom.js FILE BELOW WITH YOUR CHANGES ========== -->
    </body>
</html>