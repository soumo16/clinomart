<?php
include 'header.php';
include('config/config.php');
?>
<!-- <div class="breadcrumb-bar">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-8 col-12">
                <nav aria-label="breadcrumb" class="page-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Search</li>
                    </ol>
                </nav>
                <h2 class="breadcrumb-title">12 matches found for : Dentist In Kolkata</h2>
            </div>
            <div class="col-md-4 col-12 d-md-block d-none">
                <div class="sort-by">
                    <span class="sort-title">Sort by</span>
                    <span class="sortby-fliter">
                        <select class="select">
                            <option>Select</option>
                            <option class="sorting">Rating</option>
                            <option class="sorting">Popular</option>
                            <option class="sorting">Latest</option>
                            <option class="sorting">Free</option>
                        </select>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div> -->
<!-- /Breadcrumb -->

<!-- Page Content -->
<div class="content">
    <div class="container-fluid">
        <div class="row">

            <?php
            include 'templates/sidebar.php';
            ?>
            <div class="col-md-7 col-lg-8 col-xl-9">
                <div class="card">
                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-hover table-center mb-0" id="datatable">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Booking Date</th>
                                        <th>Booking No</th>
                                        <th>Clinic</th>
                                        <th>Doctor</th>
                                        <th>Booking Time</th>
                                        <th>Fee</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>


                                </tbody>
                                <tbody class="">


                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<?php
include 'footer.php';
?>

<script>
    function fetchActive() {
        $.ajax({
            url: 'ajax/fetch_all_bookings.php',
            method: 'POST',
            data: { patient_id: <?= isset($_SESSION['p_id']) ? $_SESSION['p_id'] : 0 ?> },
            dataType: 'json',
            success: function (response) {
                if (response.status === "success" && response.data.length > 0) {
                    var programTable = $("#datatable tbody");
                    programTable.empty();
                    var slNo = 1;

                    $.each(response.data, function (index, item) {
                        // Format the date if needed (you might want to use moment.js or similar for better formatting)
                        var formattedDate = item.schedule_date; // or format it: new Date(item.schedule_date).toLocaleDateString()

                        var row = `<tr>
                <td>${slNo++}</td>
                <td>${formattedDate}</td>
                <td>${item.booking_no}</td>
                <td>Dr. ${item.doctor_name}</td>
                <td>${item.clinicName}</td>
                <td>${item.booking_time}</td>
                <td>${item.total_fee || 'N/A'}</td>
                <td>
  ${item.status ?
                                (item.status.toLowerCase() === 'success' ?
                                    '<span class="badge bg-success text-white">Success</span>' :
                                    (item.status.toLowerCase() === 'cancelled' ?
                                        '<span class="badge bg-danger text-white">Cancelled</span>' :
                                        `<span class="badge bg-info text-white">${item.status}</span>`))
                                : '<span class="badge bg-secondary">N/A</span>'}
</td>

                <td>
                    <div class="d-flex justify-content-start align-items-center order-actions gap-3">
                        <a type="button" class="btn btn-sm btn-info text-white" onclick="viewInvoice('${item.booking_no}')">
                            View
                        </a>
                       
                    </div>
                </td>
            </tr>`;

                        programTable.append(row);
                    });

                    // Initialize DataTable if not already initialized
                    if (!$.fn.DataTable.isDataTable('#datatable')) {
                        $('#datatable').DataTable();
                    } else {
                        $('#datatable').DataTable().destroy();
                        $('#datatable').DataTable();
                    }
                } else if (response.status === "success" && response.data.length === 0) {
                    $("#datatable tbody").html('<tr><td colspan="8" class="text-center">No bookings found</td></tr>');
                }
            },
            error: function (xhr, status, error) {
                console.error("An error occurred while fetching programs: " + error);
            }
        });
    }

    $(document).ready(function () {
        fetchActive();  // Fetch programs when the page is loaded
    });


    // Add this function to your JavaScript code
function viewInvoice(bookingNo) {
    // Redirect to viewInvoice.php with booking_no parameter
    window.location.href = `booking_confirmation.php?idndwl=${encodeURIComponent(bookingNo)}`;
}

</script>