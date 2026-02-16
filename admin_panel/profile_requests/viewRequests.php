<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");

/* ===============================
   FETCH PENDING REQUESTS
================================ */
$pendingSql = "
    SELECT *
    FROM profile_requests
    WHERE status = 'pending'
    ORDER BY id DESC
";
$pendingResult = $conn->query($pendingSql);

/* ===============================
   FETCH APPROVED REQUESTS
================================ */
$approvedSql = "
    SELECT *
    FROM profile_requests
    WHERE status = 'approved'
    ORDER BY id DESC
";
$approvedResult = $conn->query($approvedSql);
?>

<div class="page-wrapper">
    <div class="content container-fluid">

        <!-- PAGE HEADER -->
        <div class="page-header mb-4">
            <div class="row align-items-center">
                <div class="col">
                    <h4 class="page-title">Profile Requests</h4>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">

                <!-- TABS -->
                <ul class="nav nav-tabs mb-4" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#pendingTab">
                            Pending Requests
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#approvedTab">
                            Approved Requests
                        </a>
                    </li>
                </ul>

                <!-- TAB CONTENT -->
                <div class="tab-content">

                    <!-- ================= PENDING ================= -->
                    <div class="tab-pane fade show active" id="pendingTab">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" id="pendingTable">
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
                                    <?php if ($pendingResult && $pendingResult->num_rows > 0): ?>
                                        <?php $i = 1;
                                        while ($row = $pendingResult->fetch_assoc()): ?>
                                            <tr>
                                                <td><?= $i++; ?></td>
                                                <td><span class="badge badge-info"><?= ucfirst($row['profileType']); ?></span></td>
                                                <td>
                                                    <?= $row['profileType'] === 'clinic'
                                                        ? htmlspecialchars($row['clinic_name'])
                                                        : htmlspecialchars($row['firstName'] . ' ' . $row['lastName']); ?>
                                                </td>
                                                <td><?= htmlspecialchars($row['email']); ?></td>
                                                <td><?= htmlspecialchars($row['phoneNumber']); ?></td>
                                                <td><?= date('d M Y', strtotime($row['created_at'] ?? 'now')); ?></td>
                                                <td>
                                                    <a href="profile_request_view.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-primary">View</a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- ================= APPROVED ================= -->
                    <div class="tab-pane fade" id="approvedTab">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" id="approvedTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Type</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th width="120">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($approvedResult && $approvedResult->num_rows > 0): ?>
                                        <?php $i = 1;
                                        while ($row = $approvedResult->fetch_assoc()): ?>
                                            <tr>
                                                <td><?= $i++; ?></td>
                                                <td><span class="badge badge-success"><?= ucfirst($row['profileType']); ?></span></td>
                                                <td>
                                                    <?= $row['profileType'] === 'clinic'
                                                        ? htmlspecialchars($row['clinic_name'])
                                                        : htmlspecialchars($row['firstName'] . ' ' . $row['lastName']); ?>
                                                </td>
                                                <td><?= htmlspecialchars($row['email']); ?></td>
                                                <td><?= htmlspecialchars($row['phoneNumber']); ?></td>
                                                <td>
                                                    <a href="profile_request_view.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-secondary">View</a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

<?php include('../footer.php'); ?>


<script>
    $(function() {

        let pendingInit = false;
        let approvedInit = false;

        function initPending() {
            if (!pendingInit && $('#pendingTable').length) {
                $('#pendingTable').DataTable({
                    order: [
                        [0, 'desc']
                    ],
                    pageLength: 10,
                    language: {
                        emptyTable: "No pending requests"
                    }
                });
                pendingInit = true;
            }
        }

        function initApproved() {
            if (!approvedInit && $('#approvedTable').length) {
                $('#approvedTable').DataTable({
                    order: [
                        [0, 'desc']
                    ],
                    pageLength: 10,
                    language: {
                        emptyTable: "No approved requests"
                    }
                });
                approvedInit = true;
            }
        }

        // Init first visible tab
        initPending();

        // Init on tab change
        $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
            const target = $(e.target).attr('href');
            if (target === '#pendingTab') initPending();
            if (target === '#approvedTab') initApproved();
        });

    });
</script>