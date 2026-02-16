<?php
session_start();
include('../header.php');
include_once("../config.php");
include_once("../sessionValidation.php");

$name = $_SESSION["clinic_username"];
$clinicId = isset($_SESSION["clinic_userid"]) ? $_SESSION["clinic_userid"] : 0;

?>


<style>
    .calendar {
        width: 100%;
        max-width: 1000px;
        margin: 0 auto;
    }

    .calendar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .calendar-header button {
        background: #007bff;
        color: white;
        border: none;
        padding: 5px 10px;
        cursor: pointer;
    }

    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 5px;
    }

    .calendar-day {
        padding: 10px;
        text-align: center;
        border: 1px solid #ddd;
        cursor: pointer;
    }

    .calendar-day.selected {
        background-color: blue;
        color: white;
    }

    .calendar-day.disabled {
        color: #ccc;
        cursor: not-allowed;
    }
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">

<div class="page-wrapper">

    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="/dashboard">
                                    <i class="fas fa-home"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="/doctors">Doctors</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Discontinue</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- /Page Header -->


        <div class="card">

            <div class="card-body">
                <form action="" method="post" name="dscnform">
                    <input type="hidden" value="<?php echo $_GET['disconid']; ?>" name="disconid" />
                    <?php /*?><div class="mb-3">
                                <label for="selectedDates" class="form-label"><strong>Discontinue Status</strong></label>
                                <select name="discontinuestatus" class="form-control" required>
									<option value="Y">YES</option>
									<option value="N">NO</option>
								</select>
                            </div><?php */ ?>
                    <div class="mb-3">
                        <label for="selectedDates" class="form-label"><strong>Discontinue Type</strong></label>
                        <select name="discontinuetype" class="form-control" required>
                            <option>Temporarily</option>
                            <option>Permanently</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="selectedDates" class="form-label"><strong>Remarks</strong></label>
                        <textarea name="discontinueremarks" class="form-control" required></textarea>
                    </div>


                    <button type="submit" class="btn btn-primary mb-2 w-100" name="submitbtn" style="margin-top: 20px;">SUBMIT</button>
                </form>

            </div>






        </div>
    </div>
    <?php
    include('../footer.php');
    ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php
    if (isset($_POST['submitbtn'])) {
        $sqlinv = "UPDATE `clinic_mapping` SET    
    discontinuestatus='Y',
    userType='clinic',
    discontinueremarks='" . $conn->real_escape_string($_POST['discontinueremarks']) . "',
	discontinuetype='" . $_POST['discontinuetype'] . "',
    disconby='" . $clinicId . "',
    disconddate = '" . date('Y-m-d H:i:s') . "' 
    WHERE doctor_id='" . base64_decode($_POST['disconid']) . "' AND clinic_id='" . $clinicId . "'";

        if ($conn->query($sqlinv)) {
            echo "<script>
            Swal.fire({
                title: 'Success!',
                text: 'Discontinued Successfully',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = 'approvedDoctors.php';
            });
        </script>";
        } else {
            echo "<script>
            Swal.fire({
                title: 'Error!',
                text: 'Not Submitted',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        </script>";
        }
    }
    ?>