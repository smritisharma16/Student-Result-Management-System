<?php
session_start();
error_reporting(0);
include('includes/config.php');

// Check if student is logged in
if (!isset($_SESSION['slogin']) || $_SESSION['slogin'] == '') {
    header("Location: student-login.php");
    exit();
}

// Force password change if temporary password was used
if (isset($_SESSION['force_password_change']) && $_SESSION['force_password_change'] === true) {
    header("Location: student-change-password.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$rollid = $_SESSION['slogin'];
$classid = $_SESSION['student_class'];
$student_name = $_SESSION['student_name'];

// Handle query submission
$msg = '';
$error = '';
if (isset($_POST['submit_query'])) {
    $subject_id = !empty($_POST['subject_id']) ? intval($_POST['subject_id']) : null;
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);

    if (empty($category) || empty($description)) {
        $error = "Please fill in all required fields.";
    } else {
        $sql = "INSERT INTO tblstudentqueries (StudentId, SubjectId, QueryCategory, QueryDescription, Status) VALUES (:student_id, :subject_id, :category, :description, 'Pending')";
        $query = $dbh->prepare($sql);
        $query->bindParam(':student_id', $student_id, PDO::PARAM_INT);
        $query->bindParam(':subject_id', $subject_id, PDO::PARAM_INT);
        $query->bindParam(':category', $category, PDO::PARAM_STR);
        $query->bindParam(':description', $description, PDO::PARAM_STR);
        $query->execute();
        $msg = "Query submitted successfully. Admin will review and respond.";
    }
}

// Fetch student's subjects for dropdown
$subjects_sql = "SELECT DISTINCT s.id, s.SubjectName FROM tblsubjects s
                 JOIN tblsubjectcombination sc ON s.id = sc.SubjectId
                 WHERE sc.ClassId = :classid AND sc.status = 1";
$subjects_stmt = $dbh->prepare($subjects_sql);
$subjects_stmt->bindParam(':classid', $classid, PDO::PARAM_INT);
$subjects_stmt->execute();
$student_subjects = $subjects_stmt->fetchAll(PDO::FETCH_OBJ);

// Fetch student's queries
$queries_sql = "SELECT sq.*, sub.SubjectName FROM tblstudentqueries sq
                LEFT JOIN tblsubjects sub ON sq.SubjectId = sub.id
                WHERE sq.StudentId = :student_id
                ORDER BY sq.CreatedAt DESC";
$queries_stmt = $dbh->prepare($queries_sql);
$queries_stmt->bindParam(':student_id', $student_id, PDO::PARAM_INT);
$queries_stmt->execute();
$student_queries = $queries_stmt->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Student Dashboard | SRMS</title>
        <link rel="stylesheet" href="css/bootstrap.min.css" media="screen" >
        <link rel="stylesheet" href="css/font-awesome.min.css" media="screen" >
        <link rel="stylesheet" href="css/animate-css/animate.min.css" media="screen" >
        <link rel="stylesheet" href="css/lobipanel/lobipanel.min.css" media="screen" >
        <link rel="stylesheet" href="css/prism/prism.css" media="screen" >
        <link rel="stylesheet" href="css/main.css" media="screen" >
        <script src="js/modernizr/modernizr.min.js"></script>
        <style>
        .status-badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-in-progress { background: #cce5ff; color: #004085; }
        .status-resolved { background: #d4edda; color: #155724; }
        .status-rejected { background: #f8d7da; color: #721c24; }
        </style>
    </head>
    <body>
        <div class="main-wrapper">
            <div class="content-wrapper">
                <div class="content-container">

                    <div class="main-page">
                        <div class="container-fluid">
                            <div class="row page-title-div">
                                <div class="col-md-12">
                                    <h2 class="title" align="center">Student Dashboard</h2>
                                </div>
                            </div>
                            <!-- /.row -->

                            <!-- /.row -->
                        </div>
                        <!-- /.container-fluid -->

                        <section class="section" id="exampl">
                            <div class="container-fluid">

                                <div class="row">


                                <div class="col-md-8 col-md-offset-2">
                                    <!-- Nav tabs -->
                                    <ul class="nav nav-tabs" role="tablist">
                                        <li role="presentation" class="active"><a href="#results" aria-controls="results" role="tab" data-toggle="tab">My Results</a></li>
                                        <li role="presentation"><a href="#raise-query" aria-controls="raise-query" role="tab" data-toggle="tab">Raise a Query</a></li>
                                        <li role="presentation"><a href="#my-queries" aria-controls="my-queries" role="tab" data-toggle="tab">My Queries</a></li>
                                    </ul>

                                    <!-- Tab panes -->
                                    <div class="tab-content">
                                        <!-- My Results Tab -->
                                        <div role="tabpanel" class="tab-pane active" id="results">
                                            <div class="panel">
                                                <div class="panel-heading">
                                                    <div class="panel-title">
                                                        <h3 align="center">Student Result Details</h3>
                                                        <hr />
        <?php
        // code Student Data
        $qery = "SELECT tblstudents.StudentName,tblstudents.RollId,tblstudents.RegDate,tblstudents.StudentId,tblstudents.Status,tblclasses.ClassName,tblclasses.Section from tblstudents join tblclasses on tblclasses.id=tblstudents.ClassId where tblstudents.StudentId=:student_id ";
        $stmt = $dbh->prepare($qery);
        $stmt->bindParam(':student_id',$student_id,PDO::PARAM_INT);
        $stmt->execute();
        $resultss=$stmt->fetchAll(PDO::FETCH_OBJ);
        $cnt=1;
        if($stmt->rowCount() > 0)
        {
        foreach($resultss as $row)
        {   ?>
        <p><b>Student Name :</b> <?php echo htmlentities($row->StudentName);?></p>
        <p><b>Student Roll Id :</b> <?php echo htmlentities($row->RollId);?>
        <p><b>Student Class:</b> <?php echo htmlentities($row->ClassName);?>(<?php echo htmlentities($row->Section);?>)
        <?php }
        }
            ?>
                                                    </div>
                                                </div>
                                                <div class="panel-body p-20">





                                                    <table class="table table-hover table-bordered" border="1" width="100%">
                                                    <thead>
                                                            <tr style="text-align: center">
                                                                <th style="text-align: center">#</th>
                                                                <th style="text-align: center"> Subject</th>
                                                                <th style="text-align: center">Marks</th>
                                                            </tr>
                                                   </thead>





                                                        <tbody>
        <?php
        // Code for result

         $query ="select t.StudentName,t.RollId,t.ClassId,t.StudentId,t.marks,SubjectId,tblsubjects.SubjectName from (select sts.StudentName,sts.RollId,sts.ClassId,sts.StudentId,tr.marks,SubjectId from tblstudents as sts join  tblresult as tr on tr.StudentId=sts.StudentId) as t join tblsubjects on tblsubjects.id=t.SubjectId where t.StudentId=:student_id";
        $query= $dbh -> prepare($query);
        $query->bindParam(':student_id',$student_id,PDO::PARAM_INT);
        $query-> execute();
        $results = $query -> fetchAll(PDO::FETCH_OBJ);
        $totlcount = 0;
        $cnt=1;
        if($countrow=$query->rowCount()>0)
        {
        foreach($results as $result){

            ?>

                                                        <tr>
        <th scope="row" style="text-align: center"><?php echo htmlentities($cnt);?></th>
        <td style="text-align: center"><?php echo htmlentities($result->SubjectName);?></td>
        <td style="text-align: center"><?php echo htmlentities($totalmarks=$result->marks);?></td>
                                                        </tr>
        <?php
        $totlcount+=$totalmarks;
        $cnt++;}
        ?>
        <tr>
        <th scope="row" colspan="2" style="text-align: center">Total Marks</th>
        <td style="text-align: center"><b><?php echo htmlentities($totlcount); ?></b> out of <b><?php echo htmlentities($outof=($cnt-1)*100); ?></b></td>
                                                        </tr>
        <tr>
        <th scope="row" colspan="2" style="text-align: center">Percentage</th>
        <td style="text-align: center"><b><?php echo  htmlentities($totlcount*(100)/$outof); ?> %</b></td>
        </tr>

        <tr>

        <td colspan="3" align="center"><i class="fa fa-print fa-2x" aria-hidden="true" style="cursor:pointer" OnClick="CallPrint(this.value)" ></i></td>
                                                             </tr>
        </tbody>
        </table>
        <?php } else { ?>
        <div class="alert alert-warning left-icon-alert" role="alert">
                                            <strong>Notice!</strong> Your result not declare yet
        </div>
        <?php } ?>

        <div class="form-group" style="text-align: center; margin-top: 20px;">
                                                            <a href="student-logout.php" class="btn btn-danger">Logout</a>
                                                        </div>

                                            </div>
                                            <!-- /.panel -->
                                        </div>
                                        <!-- /#results -->

                                        <!-- Raise a Query Tab -->
                                        <div role="tabpanel" class="tab-pane" id="raise-query">
                                            <div class="panel">
                                                <div class="panel-heading">
                                                    <div class="panel-title">
                                                        <h3 align="center">Raise a Query</h3>
                                                        <hr />
                                                    </div>
                                                </div>
                                                <div class="panel-body p-20">
        <?php if($msg){?>
        <div class="alert alert-success left-icon-alert" role="alert">
         <strong>Well done!</strong><?php echo htmlentities($msg); ?>
         </div><?php }
        else if($error){?>
            <div class="alert alert-danger left-icon-alert" role="alert">
                                            <strong>Oh snap!</strong> <?php echo htmlentities($error); ?>
                                        </div>
                                        <?php } ?>
                                                    <form class="form-horizontal" method="post">
                                                        <div class="form-group">
                                                            <label for="subject_id" class="col-sm-2 control-label">Subject <span class="text-muted">(Optional)</span></label>
                                                            <div class="col-sm-10">
                                                                <select name="subject_id" id="subject_id" class="form-control">
                                                                    <option value="">Select Subject (if applicable)</option>
                                                                    <?php foreach ($student_subjects as $sub) { ?>
                                                                    <option value="<?php echo htmlentities($sub->id); ?>"><?php echo htmlentities($sub->SubjectName); ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="category" class="col-sm-2 control-label">Query Category <span class="text-danger">*</span></label>
                                                            <div class="col-sm-10">
                                                                <select name="category" id="category" class="form-control" required>
                                                                    <option value="">Select Category</option>
                                                                    <option value="Incorrect Marks">Incorrect Marks</option>
                                                                    <option value="Incorrect Subject Details">Incorrect Subject Details</option>
                                                                    <option value="Missing Marks">Missing Marks / Result Not Displayed</option>
                                                                    <option value="Incorrect Total/Percentage">Incorrect Total Marks or Percentage</option>
                                                                    <option value="Other">Other Result-Related Problem</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="description" class="col-sm-2 control-label">Description <span class="text-danger">*</span></label>
                                                            <div class="col-sm-10">
                                                                <textarea name="description" id="description" class="form-control" rows="5" required placeholder="Describe the problem in detail..."></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <div class="col-sm-offset-2 col-sm-10">
                                                                <button type="submit" name="submit_query" class="btn btn-primary">Submit Query</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /#raise-query -->

                                        <!-- My Queries Tab -->
                                        <div role="tabpanel" class="tab-pane" id="my-queries">
                                            <div class="panel">
                                                <div class="panel-heading">
                                                    <div class="panel-title">
                                                        <h3 align="center">My Queries</h3>
                                                        <hr />
                                                    </div>
                                                </div>
                                                <div class="panel-body p-20">
                                                    <?php if (count($student_queries) > 0) { ?>
                                                    <div class="table-responsive">
                                                        <table class="table table-hover table-bordered">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Subject</th>
                                                                    <th>Category</th>
                                                                    <th>Description</th>
                                                                    <th>Submitted</th>
                                                                    <th>Status</th>
                                                                    <th>Admin Response</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
        <?php
        $cnt = 1;
        foreach ($student_queries as $query) {
            $status_class = 'status-' . strtolower(str_replace(' ', '-', $query->Status));
        ?>
                                                                <tr>
                                                                    <td><?php echo htmlentities($cnt); ?></td>
                                                                    <td><?php echo htmlentities($query->SubjectName ?: 'N/A'); ?></td>
                                                                    <td><?php echo htmlentities($query->QueryCategory); ?></td>
                                                                    <td><?php echo htmlentities($query->QueryDescription); ?></td>
                                                                    <td><?php echo htmlentities(date('d M Y H:i', strtotime($query->CreatedAt))); ?></td>
                                                                    <td><span class="status-badge <?php echo $status_class; ?>"><?php echo htmlentities($query->Status); ?></span></td>
                                                                    <td>
                                                                        <?php if ($query->AdminResponse) { ?>
                                                                        <div style="max-width: 300px; max-height: 100px; overflow: auto;">
                                                                            <?php echo htmlentities($query->AdminResponse); ?>
                                                                        </div>
                                                                        <?php if ($query->UpdatedAt) { ?>
                                                                        <small class="text-muted">Updated: <?php echo htmlentities(date('d M Y H:i', strtotime($query->UpdatedAt))); ?></small>
                                                                        <?php } ?>
                                                                        <?php } else { ?>
                                                                        <span class="text-muted">—</span>
                                                                        <?php } ?>
                                                                    </td>
                                                                </tr>
        <?php $cnt++; } ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <?php } else { ?>
                                                    <div class="alert alert-info text-center">
                                                        <p>No queries submitted yet.</p>
                                                    </div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /#my-queries -->
                                    </div>
                                    <!-- /.tab-content -->

                                </div>
                                <!-- /.col-md-6 -->

                            </div>
                            <!-- /.row -->

                        </div>
                        <!-- /.container-fluid -->
                    </section>
                    <!-- /.section -->

                </div>
                <!-- /.main-page -->

            </div>
            <!-- /.content-container -->
        </div>
        <!-- /.content-wrapper -->

    </div>
    <!-- /.main-wrapper -->

    <!-- ========== COMMON JS FILES ========== -->
    <script src="js/jquery/jquery-2.2.4.min.js"></script>
    <script src="js/bootstrap/bootstrap.min.js"></script>
    <script src="js/pace/pace.min.js"></script>
    <script src="js/lobipanel/lobipanel.min.js"></script>
    <script src="js/iscroll/iscroll.js"></script>

    <!-- ========== PAGE JS FILES ========== -->
    <script src="js/prism/prism.js"></script>

    <!-- ========== THEME JS ========== -->
    <script src="js/main.js"></script>
    <script>
        $(function($) {
            // Initialize Bootstrap tabs
            $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
                // Tab shown event
            });

            // Handle tab switching on page load if hash in URL
            if (window.location.hash) {
                $('a[href="' + window.location.hash + '"]').tab('show');
            }

            // Update URL hash on tab click
            $('a[data-toggle="tab"]').on('click', function(e) {
                window.location.hash = this.getAttribute('href');
            });
        });


        function CallPrint(strid) {
        var prtContent = document.getElementById("exampl");
        var WinPrint = window.open('', '', 'left=0,top=0,width=800,height=900,toolbar=0,scrollbars=0,status=0');
        WinPrint.document.write(prtContent.innerHTML);
        WinPrint.document.close();
        WinPrint.focus();
        WinPrint.print();
        }
    </script>

    <!-- ========== ADD custom.js FILE BELOW WITH YOUR CHANGES ========== -->

</body>
</html>