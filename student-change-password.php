<?php
session_start();
error_reporting(0);
include('includes/config.php');

// Check if student is logged in
if (!isset($_SESSION['slogin']) || $_SESSION['slogin'] == '') {
    header("Location: student-login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$msg = '';
$error = '';

// Check if this is a forced password change (temp password flag)
// We'll use a session variable to track if password change is forced
$force_change = isset($_SESSION['force_password_change']) && $_SESSION['force_password_change'] === true;

if (isset($_POST['submit'])) {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error = "Invalid request. Please try again.";
    } else {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            $error = "All fields are required.";
        } elseif ($new_password !== $confirm_password) {
            $error = "New password and confirm password do not match.";
        } elseif (strlen($new_password) < 6) {
            $error = "New password must be at least 6 characters long.";
        } else {
            // Verify current password
            $sql = "SELECT Password FROM tblstudents WHERE StudentId = :student_id";
            $query = $dbh->prepare($sql);
            $query->bindParam(':student_id', $student_id, PDO::PARAM_INT);
            $query->execute();
            $result = $query->fetch(PDO::FETCH_OBJ);

            if ($result && password_verify($current_password, $result->Password)) {
                // Password verified, update to new password and reset temp password flag
                $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $update_sql = "UPDATE tblstudents SET Password = :new_hash, IsTempPassword = 0 WHERE StudentId = :student_id";
                $update_query = $dbh->prepare($update_sql);
                $update_query->bindParam(':new_hash', $new_hash, PDO::PARAM_STR);
                $update_query->bindParam(':student_id', $student_id, PDO::PARAM_INT);
                $update_query->execute();

                // Clear the force password change flag
                unset($_SESSION['force_password_change']);

                // Regenerate session ID for security
                session_regenerate_id(true);

                // Redirect to dashboard after successful password change
                header("Location: student-dashboard.php");
                exit();
            } else {
                $error = "Current password is incorrect.";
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
        <title>Change Password | SRMS</title>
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
                                    <h4><?php echo $force_change ? 'Set New Password (Required)' : 'Change Password'; ?></h4>
                                </div>
                            </div>
                            <div class="panel-body p-20">

                                <?php if ($force_change): ?>
                                <div class="alert alert-warning left-icon-alert" role="alert">
                                    <strong>Action Required!</strong> You have logged in with a temporary password. You must set a new password before accessing your dashboard.
                                </div>
                                <?php endif; ?>

                                <form action="student-change-password.php" method="post">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlentities($_SESSION['csrf_token']); ?>">

                                    <div class="form-group">
                                        <label for="current_password">Current Password</label>
                                        <input type="password" class="form-control" id="current_password" placeholder="Enter current password" autocomplete="current-password" name="current_password" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="new_password">New Password</label>
                                        <input type="password" class="form-control" id="new_password" placeholder="Enter new password (min 6 characters)" autocomplete="new-password" name="new_password" required minlength="6">
                                    </div>

                                    <div class="form-group">
                                        <label for="confirm_password">Confirm New Password</label>
                                        <input type="password" class="form-control" id="confirm_password" placeholder="Confirm new password" autocomplete="new-password" name="confirm_password" required minlength="6">
                                    </div>

                                    <div class="form-group mt-20">
                                        <div class="">
                                           <button type="submit" name="submit" class="btn btn-success btn-labeled pull-right"><?php echo $force_change ? 'Set Password' : 'Change Password'; ?><span class="btn-label btn-label-right"><i class="fa fa-check"></i></span></button>
                                            <div class="clearfix"></div>
                                        </div>
                                    </div>

                                       <div class="col-sm-6">
                                                               <a href="student-dashboard.php">Back to Dashboard</a>
                                                            </div>
                                </form>

                                <?php if($error){?>
                                <div class="alert alert-danger left-icon-alert" role="alert">
                                    <strong>Oh snap!</strong> <?php echo htmlentities($error); ?>
                                </div>
                                <?php } ?>

                                <?php if($msg){?>
                                <div class="alert alert-success left-icon-alert" role="alert">
                                    <strong>Well done!</strong> <?php echo htmlentities($msg); ?>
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