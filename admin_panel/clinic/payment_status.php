<?php
include('header.php');
include_once("../config/config.php");
?>

<div class="page-wrapper">

    <div class="content container-fluid">
        <div class="comp-sec-wrapper">
            <section class="comp-section">
                <div class="col-12">
                    <div class="row col-4 shadow p-3 mb-5 bg-white rounded">
                        <main class="flex flex-col items-center justify-center flex-grow text-center p-4 md:p-6">
                            <span class="dash-widget-icon text-primary border-primary">
											<i class="fe fe-check"></i>
										</span>
                            <h3 class="mt-4 card-title">Payment Successful</h3>
                            <!-- Decrease the font size and weight -->
                            <p class="mt-2 text-muted">Thank you for your purchase!
                            </p>
                            <div class="mt-6 border rounded-lg p-4 w-full max-w-md" data-id="10">
                                <div class="flex justify-between text-sm" data-id="11"><span data-id="12">Amount
                                        Paid:</span><span class="font-medium" data-id="13">₹100.00</span></div>
                                <div class="flex justify-between text-sm mt-2" data-id="14"><span data-id="15">Date
                                        &amp;
                                        Time:</span><span class="font-medium" data-id="16">January 22, 2024, 10:30
                                        AM</span>
                                </div>
                                <div class="flex justify-between text-sm mt-2" data-id="17"><span data-id="18">Reference
                                        Number:</span><span class="font-medium" data-id="19">1234567890</span></div>
                            </div><a type="button" class="btn btn-primary mt-4" href="http://localhost/clinomart/clinic/dashboard-clinic.php">
                                Return to Homepage
</a>
                        </main>
                    </div>
                </div>
            </section>
        </div>

    </div>
</div>
<!-- /Page Wrapper -->

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>

<?php
include('footer.php');
?>