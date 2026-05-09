<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
{	
header('location:index.php');
}
else{

// Get filter status from URL
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

?>

<!doctype html>
<html lang="en" class="no-js">

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="description" content="">
	<meta name="author" content="">
	<meta name="theme-color" content="#3e454c">
	
	<title>BBDMS | Request Tracking</title>

	<!-- Font awesome -->
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<!-- Sandstone Bootstrap CSS -->
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<!-- Bootstrap Datatables -->
	<link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
	<!-- Bootstrap social button library -->
	<link rel="stylesheet" href="css/bootstrap-social.css">
	<!-- Bootstrap select -->
	<link rel="stylesheet" href="css/bootstrap-select.css">
	<!-- Bootstrap file input -->
	<link rel="stylesheet" href="css/fileinput.min.css">
	<!-- Awesome Bootstrap checkbox -->
	<link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
	<!-- Admin Stye -->
	<link rel="stylesheet" href="css/style.css">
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
			display: inline-block;
			padding: 5px 10px;
			border-radius: 4px;
			font-weight: bold;
			font-size: 0.85rem;
		}
		.status-unread {
			background: #e74c3c;
			color: white;
		}
		.status-read {
			background: #3498db;
			color: white;
		}
		.status-approved {
			background: #27ae60;
			color: white;
		}
		.status-rejected {
			background: #e67e22;
			color: white;
		}
		.status-pending {
			background: #f39c12;
			color: white;
		}
		.filter-buttons {
			margin-bottom: 20px;
		}
		.filter-buttons a {
			margin-right: 10px;
			margin-bottom: 10px;
		}
	</style>

</head>

<body>
	<?php include('includes/header.php');?>

	<div class="ts-main-content">
		<?php include('includes/leftbar.php');?>
		<div class="content-wrapper">
			<div class="container-fluid">

				<div class="col-md-12">

					<h3>Donor-Receiver Request Tracking</h3>
					<hr />

					<!-- Filter Buttons -->
					<div class="filter-buttons">
						<a href="request-tracking.php" class="btn btn-sm btn-default <?php echo ($filter_status === '') ? 'active' : ''; ?>">All Requests</a>
						<a href="request-tracking.php?status=Pending" class="btn btn-sm btn-warning <?php echo ($filter_status === 'Pending') ? 'active' : ''; ?>">Pending</a>
						<a href="request-tracking.php?status=Approved" class="btn btn-sm btn-success <?php echo ($filter_status === 'Approved') ? 'active' : ''; ?>">Approved</a>
						<a href="request-tracking.php?status=Rejected" class="btn btn-sm btn-danger <?php echo ($filter_status === 'Rejected') ? 'active' : ''; ?>">Rejected</a>
					</div>

					<!-- Requests Table -->
					<div class="panel panel-default">
						<div class="panel-heading">Request Details</div>
						<div class="panel-body">
						
							<table border="1" class="table table-striped table-hover table-responsive">
								<thead>
									<tr>
										<th>S.No</th>
										<th>Donor Name</th>
										<th>Donor Contact</th>
										<th>Receiver Name</th>
										<th>Receiver Contact</th>
										<th>Receiver Email</th>
										<th>Blood Group</th>
										<th>Message</th>
										<th>Status</th>
										<th>Requested On</th>
									</tr>
								</thead>
								<tbody>
									<?php
									
									$sql = "SELECT 
												nd.id,
												nd.DonorID,
												nd.ReceiverName,
												nd.ReceiverPhone,
												nd.ReceiverEmail,
												nd.BloodGroupRequested,
												nd.Message,
												nd.Status,
												nd.CreatedAt,
												bd.FullName as DonorName,
												bd.MobileNumber as DonorPhone
											FROM tbldonor_notifications nd
											LEFT JOIN tblblooddonars bd ON nd.DonorID = bd.id
											WHERE 1=1 ";
									
									if($filter_status === 'Pending') {
										$sql .= " AND nd.Status IN ('Unread', 'Read') ";
									} elseif($filter_status === 'Approved') {
										$sql .= " AND nd.Status = 'Approved' ";
									} elseif($filter_status === 'Rejected') {
										$sql .= " AND nd.Status = 'Rejected' ";
									}
									
									$sql .= " ORDER BY nd.CreatedAt DESC ";
									
									$query = $dbh->prepare($sql);
									$query->execute();
									$results = $query->fetchAll(PDO::FETCH_OBJ);
									$cnt = 1;
									
									if($query->rowCount() > 0) {
										foreach($results as $row) {
											// Determine status class
											$status_class = 'status-read';
											if($row->Status == 'Unread') {
												$status_class = 'status-unread';
											} elseif($row->Status == 'Approved') {
												$status_class = 'status-approved';
											} elseif($row->Status == 'Rejected') {
												$status_class = 'status-rejected';
											}
									?>
										<tr>
											<td><?php echo htmlentities($cnt); ?></td>
											<td><?php echo htmlentities($row->DonorName ? $row->DonorName : 'N/A'); ?></td>
											<td><?php echo htmlentities($row->DonorPhone ? $row->DonorPhone : 'N/A'); ?></td>
											<td><?php echo htmlentities($row->ReceiverName); ?></td>
											<td><?php echo htmlentities($row->ReceiverPhone); ?></td>
											<td><?php echo htmlentities($row->ReceiverEmail); ?></td>
											<td><?php echo htmlentities($row->BloodGroupRequested); ?></td>
											<td><?php echo htmlentities(substr($row->Message, 0, 50)); ?><?php echo (strlen($row->Message) > 50) ? '...' : ''; ?></td>
											<td><span class="status-badge <?php echo $status_class; ?>"><?php echo htmlentities($row->Status); ?></span></td>
											<td><?php echo date('d-M-Y H:i', strtotime($row->CreatedAt)); ?></td>
										</tr>
									<?php $cnt++; }}
									else { ?>
										<tr>
											<td colspan="10" class="text-center">
												<p class="alert alert-info">No requests found.</p>
											</td>
										</tr>
									<?php } ?>
								</tbody>
							</table>

						</div>
					</div>

				</div>
			</div>

		</div>
	</div>

	<!-- Loading Scripts -->
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap-select.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/jquery.dataTables.min.js"></script>
	<script src="js/dataTables.bootstrap.min.js"></script>
	<script src="js/Chart.min.js"></script>
	<script src="js/fileinput.js"></script>
	<script src="js/chartData.js"></script>
	<script src="js/main.js"></script>
	<script>
		$(document).ready(function() {
			$('table').DataTable();
		});
	</script>
</body>
</html>
<?php } ?>
