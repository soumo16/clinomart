<?php
include_once("../../config/config.php");
$sql = "
    SELECT *
    FROM profile_requests
    WHERE status = 'pending'
    ORDER BY id DESC
";
$result = $conn->query($sql);
?>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="thead-light">
            <tr>
                <th>#</th>
                <th>Type</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Submitted On</th>
                <th width="120">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php $i = 1;
                while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td>
                            <span class="badge badge-info">
                                <?= ucfirst($row['profileType']); ?>
                            </span>
                        </td>
                        <td>
                            <?= $row['profileType'] === 'clinic'
                                ? htmlspecialchars($row['clinic_name'])
                                : htmlspecialchars($row['firstName'] . ' ' . $row['lastName']); ?>
                        </td>
                        <td><?= htmlspecialchars($row['email']); ?></td>
                        <td><?= htmlspecialchars($row['phoneNumber']); ?></td>
                        <td><?= date('d M Y', strtotime($row['created_at'] ?? 'now')); ?></td>
                        <td>
                            <a href="profile_request_view.php?id=<?= $row['id']; ?>"
                                class="btn btn-sm btn-primary">
                                View
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center text-muted">
                        No pending requests
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
include('../footer.php');
?>