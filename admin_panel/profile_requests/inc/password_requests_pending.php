<?php
include_once("../../config/config.php");

$q = $conn->query("
    SELECT 
        pr.*,
        CONCAT(d.firstName, ' ', d.lastName) AS doctorName
    FROM password_requests pr
    LEFT JOIN doctors d 
        ON pr.userType = 'doctor' 
       AND pr.userId = d.id
    WHERE pr.status = 'pending'
    ORDER BY pr.createdAt DESC
");


if (!$q || $q->num_rows === 0) {
    echo '<div class="text-muted text-center">No pending password requests</div>';
    return;
}
?>

<div class="table-responsive">
    <table class="table table-bordered table-hover" id="pendingPasswordRequestsTable">
        <thead class="thead-light">
            <tr>
                <th>#</th>
                <th>User Type</th>
                <th>User ID</th>
                <th>Old Password</th>
                <th>New Password</th>
                <th>Requested At</th>
                <th style="width:160px">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1;
            while ($row = $q->fetch_assoc()): ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td><?= ucfirst($row['userType']); ?></td>
                    <td>
                        <?= $row['userType'] === 'doctor'
                            ? htmlspecialchars($row['doctorName'] ?: 'Unknown Doctor')
                            : 'Clinic ID: ' . $row['userId']; ?>
                    </td>

                    <td><?= htmlspecialchars($row['oldPassword']); ?></td>
                    <td class="font-weight-bold text-warning">
                        <?= htmlspecialchars($row['newPassword']); ?>
                    </td>
                    <td><?= date('d-m-Y H:i', strtotime($row['createdAt'])); ?></td>
                    <td>
                        <button class="btn btn-success btn-sm"
                            onclick="handlePasswordRequest(<?= $row['id']; ?>, 'approved')">
                            Approve
                        </button>

                        <button class="btn btn-danger btn-sm"
                            onclick="handlePasswordRequest(<?= $row['id']; ?>, 'rejected')">
                            Reject
                        </button>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">

<!-- jQuery (required) -->

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>


<script>
    $('#pendingPasswordRequestsTable').DataTable();
</script>