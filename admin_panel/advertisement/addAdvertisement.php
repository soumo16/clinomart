<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");
$usertype = $_SESSION["inv_usertype"];
if (isset($_SESSION["inv_useraccess"]) && $_SESSION["inv_useraccess"] === "no") {
    header("Location: ../dashboard-executive.php");
    exit();
}
$userId = $_SESSION["inv_executiveId"];
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
    integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
<style>
    .ad-card {
        border-left: 4px solid #007bff;
    }

    .ad-card .card-header {
        background: linear-gradient(to right, #f8f9fa, #e9ecef);
    }

    .banner-preview-container,
    .ad-preview-container {
        transition: all 0.3s;
    }

    .banner-preview-container:hover,
    .ad-preview-container:hover {
        border-color: #007bff;
    }

    #addMoreAdBtn:disabled {
        cursor: not-allowed;
        opacity: 0.6;
    }

    .remove-ad-btn {
        transition: all 0.2s;
    }

    .remove-ad-btn:hover {
        transform: scale(1.1);
    }

    .card-header.bg-info {
        background: linear-gradient(135deg, #17a2b8, #138496);
    }

    .card-header.bg-primary {
        background: linear-gradient(135deg, #007bff, #0056b3);
    }
</style>

<div class="page-wrapper">

    <div class="content container-fluid">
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
                                <a href="/doctors">Advertisement</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Add Advertisement</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <form id="doctorForm" enctype="multipart/form-data">

        <div class="card">
            <div class="card-body">

                <h4 class="card-title mb-4">Add Advertisements</h4>

                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between">
                        <h5 class="mb-0">Advertisements (Max 3)</h5>
                        <span id="adCounter" class="badge badge-light">1/3</span>
                    </div>

                    <div class="card-body" id="adsContainer">

                        <!-- AD #1 -->
                        <div class="card ad-card mb-3" id="adCard1">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">Advertisement #1</h6>
                            </div>

                            <div class="card-body">

                                <!-- PAGE TOGGLES (JS WILL RENDER) -->
                                <div class="page-toggle-wrapper mb-3"></div>

                                <hr>

                                <div class="row">
                                    <div class="col-md-4">
                                        <label>Ad Type *</label>
                                        <select class="form-control ad-type" name="adType[]" data-ad="1" required>
                                            <option value="">Select</option>
                                            <option value="image">Image</option>
                                            <option value="video">Video</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label>Ad File *</label>
                                        <input type="file"
                                            class="form-control ad-file"
                                            id="adFile1"
                                            name="adFile[]"
                                            data-ad="1"
                                            required>
                                        <small class="text-muted ad-file-help"></small>
                                    </div>

                                    <div class="col-md-4">
                                        <label>Ad Link</label>
                                        <input type="url"
                                            class="form-control"
                                            name="adLink[]"
                                            placeholder="https://example.com">
                                    </div>
                                </div>

                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <label>Status</label>
                                        <select class="form-control" name="adStatus[]">
                                            <option value="active">Active</option>
                                            <option value="inactive">Inactive</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <div id="adPreview1"
                                            class="border p-2 text-center text-muted mt-3">
                                            Preview will appear here
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <!-- END AD #1 -->

                    </div>

                    <div class="text-center mb-3">
                        <button type="button" id="addMoreAdBtn" class="btn btn-outline-primary">
                            <i class="fas fa-plus"></i> Add Another Ad
                        </button>
                    </div>

                </div>

                <div class="text-right mt-4">
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-save"></i> Save Advertisements
                    </button>
                </div>

            </div>
        </div>

    </form>




</div>

<?php
include('../footer.php');
?>
<!-- JavaScript -->
<script>
    $(document).ready(function() {

        const maxAds = 3;
        let adCount = 1;

        updateCounter();
        renderPageToggles(1, 0, $('#adCard1 .page-toggle-wrapper'));

        /* ---------------------------
           PAGE TOGGLE RENDER
        ---------------------------- */
        function renderPageToggles(adNum, index, container) {

            const pages = [{
                    v: 'home',
                    l: 'Home'
                },
                {
                    v: 'doctor_list',
                    l: 'Doctor Listing'
                },
                {
                    v: 'clinic_list',
                    l: 'Clinic Listing'
                },
                {
                    v: 'profile',
                    l: 'Profile'
                }
            ];

            let html = `
            <label class="font-weight-bold d-block mb-2">
                Show This Ad On
            </label>
            <div class="row">
        `;

            pages.forEach(p => {
                html += `
                <div class="col-md-3">
                    <div class="custom-control custom-switch">
                        <input type="checkbox"
                               class="custom-control-input"
                               id="ad${adNum}_${p.v}"
                               name="pages[${index}][]"
                               value="${p.v}">
                        <label class="custom-control-label"
                               for="ad${adNum}_${p.v}">
                            ${p.l}
                        </label>
                    </div>
                </div>
            `;
            });

            html += '</div>';
            container.html(html);
        }

        /* ---------------------------
           ADD MORE ADS
        ---------------------------- */
        $('#addMoreAdBtn').click(function() {

            if (adCount >= maxAds) {
                alert('Maximum 3 advertisements allowed');
                return;
            }

            adCount++;
            const num = adCount;
            const index = num - 1;

            const card = `
        <div class="card ad-card mb-3" id="adCard${num}">
            <div class="card-header bg-light d-flex justify-content-between">
                <h6>Advertisement #${num}</h6>
                <button type="button"
                        class="btn btn-sm btn-danger remove-ad">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="card-body">

                <div class="page-toggle-wrapper mb-3"></div>
                <hr>

                <div class="row">
                    <div class="col-md-4">
                        <label>Ad Type *</label>
                        <select class="form-control ad-type"
                                name="adType[]"
                                data-ad="${num}"
                                required>
                            <option value="">Select</option>
                            <option value="image">Image</option>
                            <option value="video">Video</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label>Ad File *</label>
                        <input type="file"
                               class="form-control ad-file"
                               id="adFile${num}"
                               name="adFile[]"
                               data-ad="${num}"
                               required>
                        <small class="text-muted ad-file-help"></small>
                    </div>

                    <div class="col-md-4">
                        <label>Ad Link</label>
                        <input type="url" class="form-control" name="adLink[]">
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-6">
                        <label>Status</label>
                        <select class="form-control" name="adStatus[]">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <div id="adPreview${num}"
                             class="border p-2 text-center text-muted mt-3">
                            Preview will appear here
                        </div>
                    </div>
                </div>

            </div>
        </div>`;

            $('#adsContainer').append(card);
            renderPageToggles(num, index, $(`#adCard${num} .page-toggle-wrapper`));
            updateCounter();
        });

        /* ---------------------------
           REMOVE & REINDEX
        ---------------------------- */
        $(document).on('click', '.remove-ad', function() {
            $(this).closest('.ad-card').remove();
            reIndexAds();
        });

        function reIndexAds() {

            adCount = 0;

            $('.ad-card').each(function(index) {

                adCount++;
                const num = index + 1;
                const card = $(this);

                card.attr('id', `adCard${num}`);
                card.find('h6').text(`Advertisement #${num}`);
                card.find('.ad-file').attr('id', `adFile${num}`);
                card.find('[id^="adPreview"]').attr('id', `adPreview${num}`);

                renderPageToggles(num, index, card.find('.page-toggle-wrapper'));
            });

            updateCounter();
        }

        /* ---------------------------
           AD FILE PREVIEW
        ---------------------------- */
        $(document).on('change', '.ad-file', function() {

            const adNum = $(this).data('ad');
            const file = this.files[0];
            const preview = $(`#adPreview${adNum}`);

            if (!file) return;

            const reader = new FileReader();
            reader.onload = e => {
                if (file.type.startsWith('image')) {
                    preview.html(`<img src="${e.target.result}" class="img-thumbnail" style="max-height:150px;">`);
                } else if (file.type.startsWith('video')) {
                    preview.html(`
                    <video controls style="max-height:150px;">
                        <source src="${e.target.result}">
                    </video>
                `);
                }
            };
            reader.readAsDataURL(file);
        });

        /* ---------------------------
           FORM VALIDATION
        ---------------------------- */
        $('#doctorForm').submit(function(e) {
            e.preventDefault();

            let valid = true;

            $('.ad-card').each(function(i) {

                if ($(this).find('input[type="checkbox"]:checked').length === 0) {
                    alert(`Select at least one page for Advertisement #${i + 1}`);
                    valid = false;
                    return false;
                }

                if (!$(this).find('.ad-type').val()) {
                    alert(`Select ad type for Advertisement #${i + 1}`);
                    valid = false;
                    return false;
                }

                if (!$(this).find('.ad-file')[0].files.length) {
                    alert(`Upload file for Advertisement #${i + 1}`);
                    valid = false;
                    return false;
                }
            });

            if (!valid) return;

            const formData = new FormData(this);

            $.ajax({
                url: 'inc/save_ads.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: () => alert('Advertisements saved successfully'),
                error: () => alert('Server error')
            });
        });

        function updateCounter() {
            $('#adCounter').text(`${adCount}/3`);
        }

    });
</script>



<!-- CSS Styles -->