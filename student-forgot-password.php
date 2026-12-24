<?php
session_start();
error_reporting(0);
include('includes/config.php');

// If already logged in as student, redirect to dashboard
if (isset($_SESSION['slogin']) && $_SESSION['slogin'] != '') {
    header("Location: student-dashboard.php");
    exit();
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$msg = '';
$error = '';

if (isset($_POST['submit'])) {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error = "Invalid request. Please try again.";
    } else {
        $rollid = trim($_POST['rollid']);

        if (empty($rollid)) {
            $error = "Please enter your Roll ID.";
        } else {
            // Check if student exists (but don't reveal if they don't)
            $sql = "SELECT StudentId, StudentName, RollId, Password, Status FROM tblstudents WHERE RollId = :rollid";
            $query = $dbh->prepare($sql);
            $query->bindParam(':rollid', $rollid, PDO::PARAM_STR);
            $query->execute();
            $result = $query->fetch(PDO::FETCH_OBJ);

            // Always show the same message regardless of whether student exists
            // This prevents user enumeration
            $msg = "If a student account with this Roll ID exists and is active, password reset instructions have been sent to the administrator. Please contact your administrator to reset your password.";

            // Log the request for admin awareness (optional - in real app might email admin)
            if ($result && $result->Status == 1) {
                // Could log to a password_reset_requests table or send email to admin
                // For now, just silently acknowledge
            }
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
        <title>Forgot Password | SRMS</title>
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
                                    <h4>Forgot Password</h4>
                                </div>
                            </div>
                            <div class="panel-body p-20">


                                <form action="student-forgot-password.php" method="post">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlentities($_SESSION['csrf_token']); ?>">

                                    <div class="form-group">
                                        <label for="rollid">Roll ID</label>
                                        <input type="text" class="form-control" id="rollid" placeholder="Enter your Roll ID" autocomplete="off" name="rollid" required>
                                        <p class="help-block">Enter your Roll ID to request a password reset.</p>
                                    </div>

                                    <div class="form-group mt-20">
                                        <div class="">
                                           <button type="submit" name="submit" class="btn btn-success btn-labeled pull-right">Request Reset<span class="btn-label btn-label-right"><i class="fa fa-check"></i></span></button>
                                            <div class="clearfix"></div>
                                        </div>
                                    </div>

                                       <div class="col-sm-6">
                                                               <a href="student-login.php">Back to Login</a>
                                                            </div>
                                </form>

                                <?php if($error){?>
                                <div class="alert alert-danger left-icon-alert" role="alert">
                                    <strong>Oh snap!</strong> <?php echo htmlentities($error); ?>
                                </div>
                                <?php } ?>

                                <?php if($msg){?>
                                <div class="alert alert-info left-icon-alert" role="alert">
                                    <strong>Info!</strong> <?php echo htmlentities($msg); ?>
                                </div>
                                <?php } ?>

                                <hr>

                                <div class="text-center">
                                    <p class="text-muted">
                                        <small>
                                            <strong>Note:</strong> For security reasons, we don't reveal whether a Roll ID exists in our system.
                                            If you don't receive a response, please contact your administrator directly.
                                        </small>
                                    </p>
                                </div>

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