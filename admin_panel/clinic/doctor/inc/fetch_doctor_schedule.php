<?php
include_once("../../config.php");

$doctorId = (int)($_POST['doctor_id'] ?? 0);
$clinicId = (int)($_POST['clinic_id'] ?? 0);

if (!$doctorId || !$clinicId) {
    echo '<div class="alert alert-danger">Invalid request</div>';
    exit;
}

date_default_timezone_set('Asia/Kolkata');
$today = date('Y-m-d');

$q = $conn->query("
    SELECT schedule_date, slots, vip_slots
    FROM doctor_scheduling
    WHERE doctor_id = $doctorId
      AND clinic_id = $clinicId
      AND schedule_date >= '$today'
    ORDER BY schedule_date ASC
");

if (!$q || $q->num_rows === 0) {
    echo '<div class="text-muted text-center">No upcoming schedules found</div>';
    exit;
}
?>

<div class="schedule-list">

    <?php while ($row = $q->fetch_assoc()): ?>

        <?php
        $normalSlots = (int)($row['slots'] ?? 0);
        $vipSlots    = (int)($row['vip_slots'] ?? 0);
        ?>

        <div class="card mb-3 shadow-sm">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <strong><?= date('d M Y', strtotime($row['schedule_date'])); ?></strong>

                <?php if ($vipSlots > 0): ?>
                    <span class="badge badge-warning">VIP Slots Available</span>
                <?php endif; ?>
            </div>

            <div class="card-body">

                <!-- NORMAL SLOTS -->
                <div class="mb-3">
                    <strong class="d-block mb-2 text-primary">Normal Slots</strong>

                    <?php if ($normalSlots === 0): ?>
                        <span class="text-muted">No normal slots available</span>
                    <?php else: ?>
                        <span class="badge badge-info p-2">
                            <?= $normalSlots; ?> Slots
                        </span>
                    <?php endif; ?>
                </div>

                <!-- VIP SLOTS -->
                <div>
                    <strong class="d-block mb-2 text-warning">VIP Slots</strong>

                    <?php if ($vipSlots === 0): ?>
                        <span class="text-muted">No VIP slots available</span>
                    <?php else: ?>
                        <span class="badge badge-warning p-2">
                            <?= $vipSlots; ?> VIP Slots
                        </span>
                    <?php endif; ?>
                </div>

            </div>
        </div>

    <?php endwhile; ?>

</div>