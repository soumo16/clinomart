<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");
if (isset($_SESSION["inv_useraccess"]) && $_SESSION["inv_useraccess"] === "no") {
    header("Location: ../dashboard-executive.php");
    exit();
}
?>
<style>
    .img-thumbnail {
        max-width: 70%;
        margin: 10px;
    }

    .toggle-off {
        background: red;
        color: white;

    }
</style>
<link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">



<!-- Bootstrap Toggle CSS -->



<div class="page-wrapper">

    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col">
                    <h3 class="page-title">Add Onboardings</h3>

                </div>
            </div>
        </div>
        <div class="card">

            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                        <form id="boardingForm">
                            <div class="row mb-2">
                                <div class="col-md-4 mb-3" style="">
                                    <label for=""></label>
                                    <div class="col-md-4">
                                        <input type="checkbox" name="boardingType" id="boardingType" checked
                                            data-toggle="toggle" data-on="Clinic" data-off="Doctor">
                                    </div>
                                </div>
                                <div class="col-sm-4" style="">
                                    <label for="">Live Consult</label>
                                    <div class="ml-2">
                                        <input type="checkbox" name="liveConsult" id="liveConsult" data-toggle="toggle"
                                            data-on="On" data-off="Off">
                                    </div>
                                </div>

                                <div class="col-sm-4" style="">
                                    <label for="">Location</label>
                                    <div class="ml-2">
                                        <input type="checkbox" name="location" id="location" checked
                                            data-toggle="toggle" data-on="Urban" data-off="Rural">
                                    </div>
                                </div>


                            </div>
                            <div class="form-row">

                                <div class="col-md-4 mb-3">
                                    <label for="" id="toggleLabel">Clinic Name </label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="name" value="" id="name"
                                        placeholder="Name">
                                </div>

                                <div class="col-md-4">
                                    <label for="" id="">Registration Id</label>
                                    <input type="text" class="form-control" name="regId" value="" id="regId"
                                        placeholder="Registration">
                                </div>

                                <div class="col-md-4 mb-3">


                                    <label for="" id="">Contact Number</label>
                                    <input type="text" class="form-control" name="mobile" value="" id="mobile"
                                        placeholder="Contact">
                                </div>


                            </div>
                            <div class="form-row">

                                <div class="col-md-4 mb-3">


                                    <label for="" id="">Alternate Mobile Number</label>
                                    <input type="text" class="form-control" name="alternateNo" value="" id="alternateNo"
                                        placeholder="Contact">
                                </div>


                                <div class="col-md-4 mb-3">

                                    <label for="" id="toggleLabel">Username</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="username" value="" id="username"
                                        placeholder="Username">

                                </div>

                                <div class="col-md-4">
                                    <label for="" id="">Password</label><span style="color:red;">*</span>
                                    <input type="password" class="form-control" name="password" id="password"
                                        placeholder="Password" value="">
                                </div>


                            </div>
                            <div class="form-row">

                                <div class="col-md-4 mb-3">
                                    <label for="" id="toggleLabel">Contact Email</label><span
                                        style="color:red;">*</span>
                                    <input type="text" class="form-control" name="email" value="" id="email"
                                        placeholder="Email">
                                </div>
                                <div class="col-md-4 mb-3" style="">
                                    <label for="address">Address</label><span style="color:red;">*</span>
                                    <div class="col-md-12">
                                        <div class="input-group">
                                            <input class="form-control" type="text" name="address" id="address">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary" type="button" id="getLocation">Get
                                                    Location</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3" style="">
                                    <label for="address">Category</label><span style="color:red;">*</span>
                                    <select name="category" id="category" class="form-control">
                                        <option value="" disabled selected>Select category</option>
                                        <option value="homeopathy">Homeopathy</option>
                                        <option value="alapathy">Alapathy</option>
                                        <option value="ayurvedic">Ayurvedic</option>
                                    </select>
                                </div>



                                <!-- <div class="col-md-4 mb-4">
                                    <label for="address">Trade Licence</label><span style="color:red;">*</span>
                                    <input type="file" class="form-control" name="tradeLicence" id="tradeLicence"
                                        placeholder="Document">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <label for="address">Registration Certificate</label><span
                                        style="color:red;">*</span>
                                    <input type="file" class="form-control" name="regCertificate" id="regCertificate"
                                        placeholder="Document">
                                </div> -->




                            </div>
                            <div class="row">
                                <div class="col-md-12">

                                    <div id="docContainer">
                                        <!-- Default Rows -->
                                        <div class="form-row">
                                            <div class="col-md-4 mb-3">
                                                <label>Document Type</label><span style="color:red;">*</span>
                                                <select name="doctype[]" class="form-control" disabled>
                                                    <option value="trade_license" selected>Trade License</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4 mb-4">
                                                <label>Document Number</label><span style="color:red;">*</span>
                                                <input type="text" class="form-control" name="docNo[]" placeholder="Doc No">
                                            </div>

                                            <div class="col-md-4 mb-4">
                                                <label>Document</label><span style="color:red;">*</span>
                                                <input type="file" class="form-control" name="doc[]" placeholder="Document">
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="col-md-4 mb-3">
                                                <label>Document Type</label><span style="color:red;">*</span>
                                                <select name="doctype[]" class="form-control" disabled>
                                                    <option value="registration_certificate" selected>Registration Certificate</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4 mb-4">
                                                <label>Document Number</label><span style="color:red;">*</span>
                                                <input type="text" class="form-control" name="docNo[]" placeholder="Doc No">
                                            </div>

                                            <div class="col-md-4 mb-4">
                                                <label>Document</label><span style="color:red;">*</span>
                                                <input type="file" class="form-control" name="doc[]" placeholder="Document">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Dynamic Rows Container -->
                                    <div id="dynamicRows"></div>

                                    <!-- Button to Add Rows -->
                                    <button type="button" class="btn btn-info" onclick="addRow()">
                                        <i class="fa fa-plus"></i> Add Document
                                    </button>


                                    <div id="dynamicRows"></div>

                                    <div class="form-row">





                                        <div class="col-md-6 mb-4" style="margin-top:31px;">

                                            <button type="button" class="btn btn-primary w-100" onclick="imageModal()">Add
                                                Images</button>


                                        </div>
                                        <div class="col-md-6 mb-4 w-100" style="margin-top:31px;">

                                            <button class="btn btn-success w-100" type="button" onclick="checkForm()"
                                                id="addButton">Submit</button>


                                        </div>
                                    </div>
                                </div>
                            </div>




                            <div class="modal fade" id="imageModal" tabindex="-1" role="dialog"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Upload Images</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered" id="imageTable">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">Image</th>
                                                            <th scope="col">Preview</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    </tbody>
                                                </table>
                                                <div class="upload-container">
                                                    <input type="file" id="imageInput" name="images[]" multiple
                                                        accept="image/*" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-danger"
                                                data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?php
include('../footer.php');
?>

<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script type="text/javascript">
    $(document).ready(function() {
        $('#boardingType').bootstrapToggle();
    });

    $(document).ready(function() {
        $('#location').bootstrapToggle();
    });

    $(document).ready(function() {
        // Listen for changes in the document type dropdown
        $(document).on('change', 'select[name="doctype[]"]', function() {
            var selectedValue = $(this).val();
            var $parentRow = $(this).closest('.form-row');

            // Remove any existing 'others' input field
            $parentRow.find('.extra-input').remove();

            if (selectedValue === 'others') {
                // Insert the extra input field for 'Others' after the Document Number field
                $parentRow.find('input[name="docNo[]"]').closest('.col-md-4').after(
                    '<div class="col-md-4 mb-3 extra-input">' +
                    '<label>Name</label>' +
                    '<input type="text" class="form-control" name="other_doc[]" placeholder="Specify Document">' +
                    '</div>'
                );
            }
        });
    });

    function addRow() {
        // Select the last set of inputs from the combined rows of both containers
        var docType = $('#docContainer select[name="doctype[]"], #dynamicRows select[name="doctype[]"]').last().val();
        var docNo = $('#docContainer input[name="docNo[]"], #dynamicRows input[name="docNo[]"]').last().val();
        var docFile = $('#docContainer input[name="doc[]"], #dynamicRows input[name="doc[]"]').last().prop('files')[0];

        // Check if the inputs are correctly selected and filled
        if (!docType || !docNo || !docFile) {
            alert("Please fill in all fields and select a document before adding.");
            return;
        }

        var docFileName = docFile.name; // Get the file name safely after confirming the file is selected

        // Create a new row structure
        var newRow = $('<div class="form-row"></div>');

        // Append input fields for document type, number, and file upload to the new row
        newRow.append(
            '<div class="col-md-4 mb-3">' +
            '<label>Document Type</label>' +
            '<select name="doctype[]" class="form-control">' +
            '<option value="aadhar" ' + (docType === 'aadhar' ? 'selected' : '') + '>Aadhar Card</option>' +
            '<option value="voter" ' + (docType === 'voter' ? 'selected' : '') + '>Voter Card</option>' +
            '<option value="pan" ' + (docType === 'pan' ? 'selected' : '') + '>PAN Card</option>' +
            '<option value="others" ' + (docType === 'others' ? 'selected' : '') + '>Others</option>' +
            '</select>' +
            '</div>'
        );

        newRow.append(
            '<div class="col-md-4 mb-3">' +
            '<label>Document Number</label>' +
            '<input type="text" class="form-control" name="docNo[]" value="' + docNo + '">' +
            '</div>'
        );

        newRow.append(
            '<div class="col-md-3 mb-3">' +
            '<label>Document File</label>' +
            '<input type="file" class="form-control" name="doc[]">' +
            '<span class="d-block mt-2">File: ' + docFileName + '</span>' +
            '</div>'
        );

        // Check if the document type is 'others' and add the extra input field if true
        if (docType === 'others') {
            newRow.append(
                '<div class="col-md-3 mb-3">' +
                '<label>Name</label>' +
                '<input type="text" class="form-control" name="other_doc[]" placeholder="Specify Document">' +
                '</div>'
            );
        }

        // Add a delete button for removing the row
        newRow.append(
            '<div class="col-md-1">' +
            '<button type="button" class="btn btn-danger" style="margin-top:32px;" onclick="removeRow(this)">' +
            '<i class="fa fa-trash"></i></button></div>'
        );

        // Append the new row to the dynamic rows container
        $('#docContainer').append(newRow);

        // Reset the inputs in the last added row to clear the form
        $('#docContainer select[name="doctype[]"]').last().val('');
        $('#docContainer input[name="docNo[]"]').last().val('');
        $('#docContainer input[name="doc[]"]').last().val('');
    }

    function removeRow(button) {
        // Only allow removal of dynamically added rows, not default rows
        if (!$(button).closest('#dynamicRows').length) {
            $(button).closest('.form-row').remove();
        } else {
            alert("Default rows cannot be removed.");
        }
    }


    $(document).ready(function() {
        const imageTable = $('#imageTable tbody');
        const imageInput = $('#imageInput');
        const uploadButton = $('#uploadButton');

        imageInput.on('change', function(event) {
            const files = event.target.files;

            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const reader = new FileReader();

                reader.onload = function(e) {
                    const imageUrl = e.target.result;
                    const newRow = `<tr>
          <td>${file.name}</td>
          <td><img src="${imageUrl}" alt="Uploaded Image" class="img-thumbnail"></td>
          <td><button class="btn btn-sm btn-danger remove-image">Remove</button></td>
        </tr>`;
                    imageTable.append(newRow); // Add new row without clearing others
                };

                reader.readAsDataURL(file);
            }
        });

        uploadButton.on('click', function() {
            // Handle upload logic here (e.g., send images to server using AJAX)
            console.log('Images uploaded (implementation required)');
        });

        imageTable.on('click', '.remove-image', function() {
            $(this).closest('tr').remove();
        });
    });

    $('#username').on('blur', function() {
        // Get the value of the invoice number input
        var username = $(this).val();
 // Check if the input is not empty
 if (username === '') {
        return; // Do nothing if the input is empty
    }

        // Make an AJAX request to check if the invoice number exists
        $.ajax({
            url: 'inc/check_username.php', // Replace with your server-side script
            type: 'POST',
            data: {
                username: username
            },
            success: function(response) {
                try {
                    var jsonResponse = JSON.parse(response);

                    if (jsonResponse.status === 'error') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error checking username. Please try again.',
                        });
                    } else if (jsonResponse.exists) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Username Exists',
                            text: 'Username already exists. Please use a different one.',
                        });
                        // Clear the value of the input
                        $('#username').val('');
                    } else {
                        // Invoice number is unique, do nothing
                    }
                } catch (error) {
                    console.error('Error parsing server response', error);
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error checking invoice number. Please try again.',
                });
            }
        });
    });

    $(document).ready(function() {
        $('#name').on('change', function() {
            const nameInput = $('#name').val().trim();
            if (nameInput === "") {
                alert("Please enter your name.");
                return;
            }

            const nameParts = nameInput.split(' ');

            const firstLetterOfFirstName = nameParts[0][0].toUpperCase();
            let firstLetterOfSurname = '';

            if (nameParts.length > 1) {
                firstLetterOfSurname = nameParts[nameParts.length - 1][0].toUpperCase();
            } else {
                firstLetterOfSurname = 'X'; // Default character if no surname is provided
            }

            const randomNumbers = Math.floor(100 + Math.random() * 900); // Generates a random 3-digit number

            const registrationId = firstLetterOfFirstName + firstLetterOfSurname + randomNumbers;

            $('#regId').val(registrationId);
        });
    });


    $(document).ready(function() {
        const $checkbox = $('#boardingType');
        const $label = $('#toggleLabel');

        $checkbox.change(function() {
            if (this.checked) {
                $label.text('Clinic Name');
            } else {
                $label.text('Doctor Name');
            }
        });

        if ($checkbox.prop('checked')) {
            $label.text('Clinic Name');
        } else {
            $label.text('Doctor Name');
        }
    });

    function imageModal() {
        $("#imageModal").modal('show');
    }



    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition, showError);
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }

    // Function to handle the successful retrieval of location
    function showPosition(position) {
        const lat = position.coords.latitude;
        const lng = position.coords.longitude;

        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
            .then(response => response.json())
            .then(data => {
                if (data && data.address) {
                    const address = data.display_name;
                    document.getElementById('address').value = address;
                } else {
                    alert("No results found");
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }


    function showError(error) {
        switch (error.code) {
            case error.PERMISSION_DENIED:
                alert("User denied the request for Geolocation.");
                break;
            case error.POSITION_UNAVAILABLE:
                alert("Location information is unavailable.");
                break;
            case error.TIMEOUT:
                alert("The request to get user location timed out.");
                break;
            case error.UNKNOWN_ERROR:
                alert("An unknown error occurred.");
                break;
        }
    }

    // Add event listener to the button
    document.getElementById('getLocation').addEventListener('click', getLocation);

    function checkForm() {
        const fields = [{
                id: '#name',
                name: 'Name'
            },
            {
                id: '#address',
                name: 'Address'
            },
            {
                id: '#username',
                name: 'Username'
            }
        ];

        let allFieldsFilled = true;

        // Iterate over each field
        fields.forEach(field => {
            const value = $(field.id).val().trim();

            if (value.length === 0 || value === '0') {
                toastr.error(`${field.name} is required`);
                allFieldsFilled = false;
            }
        });

        // Call addOnboarding() only if all fields are filled

        const boardingType = $('#boardingType').prop('checked') ? 'clinic' : 'doctor';
        const liveConsult = $('#liveConsult').prop('checked') ? 'on' : 'off';
        const location = $('#location').prop('checked') ? 'urban' : 'rural';
        if (allFieldsFilled) {
            addOnboarding(boardingType, liveConsult, location);
        }

    }

    function addOnboarding(boardingType, liveConsult, location) {
        const form = $('#boardingForm')[0];
        const formData = new FormData(form);

        // Append image data (if any)
        const imageInput = $('#imageInput')[0];
        const imageFiles = imageInput.files;
        if (imageFiles.length > 0) {
            for (let i = 0; i < imageFiles.length; i++) {
                formData.append('images[]', imageFiles[i]);
            }
        }

        // Collect files from both default and dynamically added rows
        $('#docContainer .form-row, #dynamicRows .form-row').each(function() {
            const row = $(this);
            const docType = row.find('select[name="doctype[]"]').val();
            const docNo = row.find('input[name="docNo[]"]').val();
            const docFileInput = row.find('input[name="doc[]"]')[0];
            const otherDocInput = row.find('input[name="other_doc[]"]')[0];

            // Only append if the document type and number are filled
            if (docType && docNo) {
                formData.append('doctype[]', docType);
                formData.append('docNo[]', docNo);

                // Append the document file if present
                if (docFileInput && docFileInput.files.length > 0) {
                    formData.append('docFiles[]', docFileInput.files[0]);
                }

                // Append the specified document name if "others" is chosen
                if (docType === 'others' && otherDocInput) {
                    const specifiedDoc = otherDocInput.value;
                    formData.append('other_doc[]', specifiedDoc);
                } else {
                    formData.append('other_doc[]', ''); // Placeholder for consistency
                }
            }
        });

        // Append other data
        formData.append('boardingType', boardingType);
        formData.append('liveConsult', liveConsult);
        formData.append('location', location);

        $.ajax({
            type: "POST",
            url: "inc/inseert.php",
            dataType: "json",
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                Swal.fire({
                    title: 'Please wait...',
                    text: 'Processing your request',
                    icon: 'info',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                $("#addButton").addClass("loading");
            },
            success: function(response) {
                Swal.close(); // Close the loading modal

                if (response.status === "success") {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Onboarding added successfully!',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(function() {
                        if (response.insertedId) {
                            window.location.href = 'viewSubscriptions.php?id=' + response.insertedId;
                        } else {
                            location.reload();
                        }
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }

                $("#addButton").removeClass("loading");
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    title: 'Error!',
                    text: error,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            },
            complete: function() {
                $("#addButton").removeClass("loading");
            },
        });
    }
</script>