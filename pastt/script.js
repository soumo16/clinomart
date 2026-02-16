$(document).ready(function () {
    var doctorId = $("#doctorId").val(); // Embed doctor ID into the script

    // Check if location needs to be updated
    checkLocationUpdate();
    setInterval(checkLocationUpdate, 30 * 60 * 1000); // Re-check every 30 minutes

    // Handle timing slot selection
    $('.timing').on('click', function (e) {
        e.preventDefault();
        var $this = $(this);
        if (!$this.hasClass('unavailable')) {
            $('.timing').removeClass('selected');
            $this.addClass('selected');
            $('#slotModal').modal('show');
            var selectedTiming = $this.data('time');
            var selectedDate = $this.data('date');
            fetchSlots(doctorId, selectedTiming, selectedDate);
        }
    });

    // Handle slot selection within the modal
    $(document).on('click', '.modal .timing', function (e) {
        e.preventDefault();
        var $this = $(this);
        if (!$this.hasClass('unavailable')) {
            $('.modal .timing').removeClass('selected');
            $this.addClass('selected');
        }
    });

    // Emergency form submission with SweetAlert
    $('#emergencyForm').submit(function (event) {
        event.preventDefault(); // Prevent the form from submitting normally

        // Get form data
        var formData = $(this).serialize();

        // Display success message using SweetAlert
        Swal.fire({
            icon: 'success',
            title: 'Your emergency request has been sent',
            text: 'We will confirm soon.',
            confirmButtonText: 'OK'
        }).then(() => {
            $('#emergencyModal').modal('hide');
        });
    });

    // Function to fetch slots for a doctor
    function fetchSlots(doctorId, selectedTiming, selectedDate) {
        $.ajax({
            url: 'fetchslot.php',
            type: 'POST',
            data: { doctor_id: doctorId, selectedTiming: selectedTiming, selectedDate: selectedDate },
            success: function (data) {
                var response = JSON.parse(data);
                var slotCount = parseInt(response.slot); // Total number of slots
                var bookings = parseInt(response.bookings); // Number of booked slots
        
                var slotsHtml = '';
                var nextAvailableSlot = bookings + 1; // First available slot after bookings
                
                for (var i = 1; i <= slotCount; i++) {
                    if (i <= bookings) {
                        // Slots that are already booked
                        slotsHtml += '<li><a class="timing disabled unavailable" data-time="Slot ' + i + '" style="pointer-events: none; color: gray;">' + i + '</a></li>';
                    } else if (i === nextAvailableSlot) {
                        // The first available slot after the booked ones
                        slotsHtml += '<li><a class="timing available" data-time="Slot ' + i + '">' + i + '</a></li>';
                    } else {
                        // Future slots that are not selectable yet
                        slotsHtml += '<li><a class="timing disabled" data-time="Slot ' + i + '" style="pointer-events: none; color: lightgray;">' + i + '</a></li>';
                    }
                }
        
                // Update the HTML inside the modal
                $('#slotModal .time-slot .clearfix').html(slotsHtml);
        
                // Allow only the next available slot to be clickable
                $('.timing.available').on('click', function (e) {
                    e.preventDefault();
                    var selectedTime = $(this).data('time');
                    console.log('Selected time:', selectedTime);
                    // Additional logic for booking the selected slot can be added here
                });
            },
            error: function () {
                console.error('Failed to fetch slots.');
            }
        });
    }
    
    
    

    // Function to get the location and update the address
    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function (position) {
                var lat = position.coords.latitude;
                var lon = position.coords.longitude;
                updateAddress(lat, lon);
                localStorage.setItem('lastLocationUpdate', Date.now());
            }, function (error) {
                console.error("Error getting location: ", error);
            });
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }

    // Function to check if the location update is needed
    function checkLocationUpdate() {
        var lastUpdate = localStorage.getItem('lastLocationUpdate');
        if (!lastUpdate || (Date.now() - lastUpdate) > (30 * 60 * 1000)) { // 30 minutes
            getLocation();
        }
    }

    // Function to update the address based on latitude and longitude
    function updateAddress(lat, lon) {
        $.get(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lon}`, function (data) {
            if (data && data.address) {
                var address = data.address.road + ", " + data.address.city + ", " + data.address.postcode;
                // $('.contact-info-header').text(address);
            }
        });
    }

   

  
});
