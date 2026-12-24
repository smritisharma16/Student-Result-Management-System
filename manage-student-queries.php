<?php
session_start();
error_reporting(0);
include('includes/config.php');
if (strlen($_SESSION['alogin']) == "") {
    header("Location: index.php");
} else {
    // Handle status update
    if (isset($_POST['update_query'])) {
        $qid = intval($_POST['query_id']);
        $status = $_POST['status'];
        $admin_response = trim($_POST['admin_response']);

        $sql = "UPDATE tblstudentqueries SET Status = :status, AdminResponse = :admin_response, UpdatedAt = NOW() WHERE id = :qid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':status', $status, PDO::PARAM_STR);
        $query->bindParam(':admin_response', $admin_response, PDO::PARAM_STR);
        $query->bindParam(':qid', $qid, PDO::PARAM_INT);
        $query->execute();
        $msg = "Query updated successfully";
    }

    // Handle filter
    $status_filter = isset($_GET['status']) ? $_GET['status'] : '';
    $where_clause = "";
    $params = [];
    if (!empty($status_filter) && in_array($status_filter, ['Pending', 'In Progress', 'Resolved', 'Rejected'])) {
        $where_clause = "WHERE sq.Status = :status_filter";
        $params[':status_filter'] = $status_filter;
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin Manage Student Queries</title>
        <link rel="stylesheet" href="css/bootstrap.min.css" media="screen" >
        <link rel="stylesheet" href="css/font-awesome.min.css" media="screen" >
        <link rel="stylesheet" href="css/animate-css/animate.min.css" media="screen" >
        <link rel="stylesheet" href="css/lobipanel/lobipanel.min.css" media="screen" >
        <link rel="stylesheet" href="css/prism/prism.css" media="screen" >
        <link rel="stylesheet" type="text/css" href="js/DataTables/datatables.min.css"/>
        <link rel="stylesheet" href="css/main.css" media="screen" >
        <script src="js/modernizr/modernizr.min.js"></script>
        <style>
        .errorWrap {
            padding: 10px;
            margin: 0 0 20px 0;
            background: #fff;
            border-left: 4px solid #dd3d36;
            -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
            box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
        }
        .succWrap{
            padding: 10px;
            margin: 0 0 20px 0;
            background: #fff;
            border-left: 4px solid #5cb85c;
            -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
            box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
        }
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
        .query-description { max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .modal-body pre { white-space: pre-wrap; word-wrap: break-word; max-height: 300px; overflow-y: auto; }
        </style>
    </head>
    <body class="top-navbar-fixed">
        <div class="main-wrapper">

            <!-- ========== TOP NAVBAR ========== -->
   <?php include('includes/topbar.php');?>
            <!-- ========== WRAPPER FOR BOTH SIDEBARS & MAIN CONTENT ========== -->
            <div class="content-wrapper">
                <div class="content-container">
<?php include('includes/leftbar.php');?>

                    <div class="main-page">
                        <div class="container-fluid">
                            <div class="row page-title-div">
                                <div class="col-md-6">
                                    <h2 class="title">Manage Student Queries</h2>

                                </div>

                                <!-- /.col-md-6 text-right -->
                            </div>
                            <!-- /.row -->
                            <div class="row breadcrumb-div">
                                <div class="col-md-6">
                                    <ul class="breadcrumb">
            							<li><a href="dashboard.php"><i class="fa fa-home"></i> Home</a></li>
                                        <li> Student Queries</li>
            							<li class="active">Manage Student Queries</li>
            						</ul>
                                </div>

                            </div>
                            <!-- /.row -->
                        </div>
                        <!-- /.container-fluid -->

                        <section class="section">
                            <div class="container-fluid">


                                <div class="row">
                                    <div class="col-md-12">

                                        <div class="panel">
                                            <div class="panel-heading">
                                                <div class="panel-title">
                                                    <h5>Student Queries</h5>
                                                </div>
                                            </div>
<?php if($msg){?>
<div class="alert alert-success left-icon-alert" role="alert">
 <strong>Well done!</strong><?php echo htmlentities($msg); ?>
 </div><?php }
else if($error){?>
    <div class="alert alert-danger left-icon-alert" role="alert">
                                            <strong>Oh snap!</strong> <?php echo htmlentities($error); ?>
                                        </div>
                                        <?php } ?>
                                            <div class="panel-body p-20">

                                                <div class="row mb-20">
                                                    <div class="col-md-4">
                                                        <form method="GET" action="manage-student-queries.php" class="form-inline">
                                                            <div class="form-group">
                                                                <label for="status_filter" class="mr-2">Filter by Status:</label>
                                                                <select name="status" id="status_filter" class="form-control" onchange="this.form.submit()">
                                                                    <option value="">All Status</option>
                                                                    <option value="Pending" <?php echo ($status_filter == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                                                    <option value="In Progress" <?php echo ($status_filter == 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                                                                    <option value="Resolved" <?php echo ($status_filter == 'Resolved') ? 'selected' : ''; ?>>Resolved</option>
                                                                    <option value="Rejected" <?php echo ($status_filter == 'Rejected') ? 'selected' : ''; ?>>Rejected</option>
                                                                </select>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>

                                                <table id="example" class="display table table-striped table-bordered" cellspacing="0" width="100%">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Student Name</th>
                                                            <th>Roll ID</th>
                                                            <th>Subject</th>
                                                            <th>Category</th>
                                                            <th>Description</th>
                                                            <th>Submitted</th>
                                                            <th>Status</th>
                                                            <th>Admin Response</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tfoot>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Student Name</th>
                                                            <th>Roll ID</th>
                                                            <th>Subject</th>
                                                            <th>Category</th>
                                                            <th>Description</th>
                                                            <th>Submitted</th>
                                                            <th>Status</th>
                                                            <th>Admin Response</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </tfoot>
                                                    <tbody>
<?php
$sql = "SELECT sq.*, s.StudentName, s.RollId, sub.SubjectName
        FROM tblstudentqueries sq
        JOIN tblstudents s ON sq.StudentId = s.StudentId
        LEFT JOIN tblsubjects sub ON sq.SubjectId = sub.id
        $where_clause
        ORDER BY sq.CreatedAt DESC";
$query = $dbh->prepare($sql);
foreach ($params as $key => $val) {
    $query->bindValue($key, $val);
}
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
$cnt = 1;
if ($query->rowCount() > 0) {
    foreach ($results as $result) {
        $status_class = 'status-' . strtolower(str_replace(' ', '-', $result->Status));
?>
<tr>
 <td><?php echo htmlentities($cnt);?></td>
 <td><?php echo htmlentities($result->StudentName);?></td>
 <td><?php echo htmlentities($result->RollId);?></td>
 <td><?php echo htmlentities($result->SubjectName ?: 'N/A');?></td>
 <td><?php echo htmlentities($result->QueryCategory);?></td>
 <td class="query-description" title="<?php echo htmlentities($result->QueryDescription); ?>"><?php echo htmlentities($result->QueryDescription);?></td>
 <td><?php echo htmlentities(date('d M Y H:i', strtotime($result->CreatedAt)));?></td>
 <td><span class="status-badge <?php echo $status_class; ?>"><?php echo htmlentities($result->Status); ?></span></td>
 <td class="query-description" title="<?php echo htmlentities($result->AdminResponse ?: ''); ?>">
     <?php echo htmlentities($result->AdminResponse ?: '—');?>
 </td>
 <td>
    <button type="button" class="btn btn-primary btn-xs" data-toggle="modal" data-target="#queryModal<?php echo $result->id; ?>">View/Update</button>
 </td>
</tr>

<!-- Modal for viewing/updating query -->
<div class="modal fade" id="queryModal<?php echo $result->id; ?>" tabindex="-1" role="dialog" aria-labelledby="queryModalLabel<?php echo $result->id; ?>">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form method="POST" action="manage-student-queries.php">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="queryModalLabel<?php echo $result->id; ?>">Query #<?php echo htmlentities($result->id); ?></h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="query_id" value="<?php echo htmlentities($result->id); ?>">

                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Student:</strong> <?php echo htmlentities($result->StudentName); ?> (Roll ID: <?php echo htmlentities($result->RollId); ?>)</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Subject:</strong> <?php echo htmlentities($result->SubjectName ?: 'N/A'); ?></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Category:</strong> <?php echo htmlentities($result->QueryCategory); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Submitted:</strong> <?php echo htmlentities(date('d M Y H:i', strtotime($result->CreatedAt))); ?></p>
                        </div>
                    </div>
                    <hr>
                    <p><strong>Query Description:</strong></p>
                    <pre><?php echo htmlentities($result->QueryDescription); ?></pre>
                    <hr>
                    <div class="form-group">
                        <label for="status<?php echo $result->id; ?>"><strong>Update Status:</strong></label>
                        <select name="status" id="status<?php echo $result->id; ?>" class="form-control" required>
                            <option value="Pending" <?php echo ($result->Status == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="In Progress" <?php echo ($result->Status == 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                            <option value="Resolved" <?php echo ($result->Status == 'Resolved') ? 'selected' : ''; ?>>Resolved</option>
                            <option value="Rejected" <?php echo ($result->Status == 'Rejected') ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="admin_response<?php echo $result->id; ?>"><strong>Admin Response:</strong></label>
                        <textarea name="admin_response" id="admin_response<?php echo $result->id; ?>" class="form-control" rows="4" placeholder="Enter your response to the student..."><?php echo htmlentities($result->AdminResponse ?: ''); ?></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" name="update_query" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $cnt++; }} ?>


                                                    </tbody>
                                                </table>


                                                <!-- /.col-md-12 -->
                                            </div>
                                        </div>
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
        <script src="js/DataTables/datatables.min.js"></script>

        <!-- ========== THEME JS ========== -->
        <script src="js/main.js"></script>
        <script>
            $(function($) {
                $('#example').DataTable();

                $('#example2').DataTable( {
                    "scrollY":        "300px",
                    "scrollCollapse": true,
                    "paging":         false
                } );

                $('#example3').DataTable();
            });
        </script>
    </body>
</html>
<?php } ?>