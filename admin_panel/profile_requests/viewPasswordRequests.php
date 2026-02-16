<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");

/* ===============================
   FETCH PENDING PASSWORD REQUESTS
================================ */
$pendingQ = $conn->query("
    SELECT 
        pr.*,
        CONCAT(d.firstName, ' ', d.lastName) AS doctorName
    FROM password_requests pr
    LEFT JOIN doctors d 
        ON pr.userType = 'doctor' AND pr.userId = d.id
    WHERE pr.status = 'pending'
    ORDER BY pr.createdAt DESC
");

/* ===============================
   FETCH APPROVED PASSWORD REQUESTS
================================ */
$approvedQ = $conn->query("
    SELECT 
        pr.*,
        CONCAT(d.firstName, ' ', d.lastName) AS doctorName
    FROM password_requests pr
    LEFT JOIN doctors d 
        ON pr.userType = 'doctor' AND pr.userId = d.id
    WHERE pr.status = 'approved'
    ORDER BY pr.createdAt DESC
");
?>

<div class="page-wrapper">
    <div class="content container-fluid">

        <!-- PAGE HEADER -->
        <div class="page-header mb-4">
            <h4>Password Requests</h4>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">

                <!-- TABS -->
                <ul class="nav nav-tabs mb-4">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#pendingTab">Pending</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#approvedTab">Approved</a>
                    </li>
                </ul>

                <div class="tab-content">

                    <!-- ================= PENDING ================= -->
                    <div class="tab-pane fade show active" id="pendingTab">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" id="pendingPasswordTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>User Type</th>
                                        <th>User</th>
                                        <th>Old Password</th>
                                        <th>New Password</th>
                                        <th>Requested At</th>
                                        <th width="160">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($pendingQ && $pendingQ->num_rows > 0): ?>
                                        <?php $i = 1;
                                        while ($row = $pendingQ->fetch_assoc()): ?>
                                            <tr>
                                                <td><?= $i++; ?></td>
                                                <td><?= ucfirst($row['userType']); ?></td>
                                                <td><?= htmlspecialchars($row['doctorName'] ?: 'Clinic ID: ' . $row['userId']); ?></td>
                                                <td><?= htmlspecialchars($row['oldPassword']); ?></td>
                                                <td class="font-weight-bold text-warning"><?= htmlspecialchars($row['newPassword']); ?></td>
                                                <td><?= date('d-m-Y H:i', strtotime($row['createdAt'])); ?></td>
                                                <td>
                                                    <button class="btn btn-success btn-sm"
                                                        onclick="handlePasswordRequest(<?= $row['id']; ?>,'approved')">Approve</button>
                                                    <button class="btn btn-danger btn-sm"
                                                        onclick="handlePasswordRequest(<?= $row['id']; ?>,'rejected')">Reject</button>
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
                            <table class="table table-bordered table-hover" id="approvedPasswordTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>User Type</th>
                                        <th>User</th>
                                        <th>New Password</th>
                                        <th>Status</th>
                                        <th>Processed At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($approvedQ && $approvedQ->num_rows > 0): ?>
                                        <?php $i = 1;
                                        while ($row = $approvedQ->fetch_assoc()): ?>
                                            <tr>
                                                <td><?= $i++; ?></td>
                                                <td><?= ucfirst($row['userType']); ?></td>
                                                <td><?= htmlspecialchars($row['doctorName'] ?: 'Clinic ID: ' . $row['userId']); ?></td>
                                                <td><?= htmlspecialchars($row['newPassword']); ?></td>
                                                <td><span class="badge badge-success">Approved</span></td>
                                                <td><?= date('d-m-Y H:i', strtotime($row['createdAt'])); ?></td>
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

    <?php include('../footer.php'); ?>

    <script>
        $(function() {

            let pendingInit = false;
            let approvedInit = false;

            function initPending() {
                if (!pendingInit && $('#pendingPasswordTable').length) {
                    $('#pendingPasswordTable').DataTable({
                        pageLength: 10,
                        order: [
                            [0, 'desc']
                        ],
                        language: {
                            emptyTable: "No pending requests"
                        }
                    });
                    pendingInit = true;
                }
            }

            function initApproved() {
                if (!approvedInit && $('#approvedPasswordTable').length) {
                    $('#approvedPasswordTable').DataTable({
                        pageLength: 10,
                        order: [
                            [0, 'desc']
                        ],
                        language: {
                            emptyTable: "No approved requests"
                        }
                    });
                    approvedInit = true;
                }
            }

            initPending();

            $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
                const target = $(e.target).attr('href');
                if (target === '#pendingTab') initPending();
                if (target === '#approvedTab') initApproved();
            });

        });
    </script>