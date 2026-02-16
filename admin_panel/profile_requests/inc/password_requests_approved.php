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
    WHERE pr.status = 'approved'
    ORDER BY pr.createdAt DESC
");
if (!$q || $q->num_rows === 0) {
    echo '<div class="text-muted text-center">No processed requests</div>';
    return;
}
?>

<div class="table-responsive">
    <table class="table table-bordered table-hover" id="approvedRequestsTable">
        <thead class="thead-light">
            <tr>
                <th>#</th>
                <th>User Type</th>
                <th>User ID</th>
                <th>New Password</th>
                <th>Status</th>
                <th>Processed At</th>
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
                    <td><?= htmlspecialchars($row['newPassword']); ?></td>
                    <td>
                        <span class="badge badge-<?= $row['status'] === 'approved' ? 'success' : 'danger'; ?>">
                            <?= ucfirst($row['status']); ?>
                        </span>
                    </td>
                    <td><?= date('d-m-Y H:i', strtotime($row['createdAt'])); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">

<!-- jQuery (required) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>


<script>
    $('#approvedRequestsTable').DataTable();
</script>