<?php
include_once("../../config/config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $companyId = $_POST["companyId"];
    $companyName = $conn->real_escape_string($_POST["companyName"]);
    $companyEmail = $conn->real_escape_string($_POST["companyEmail"]);
    $companyMobileNo = $conn->real_escape_string($_POST["companyMobileNo"]);
    $companyGst = $conn->real_escape_string($_POST["companyGst"]);
    $companyLink = $conn->real_escape_string($_POST["companyLink"]);
    $companyInvoiceNo = $conn->real_escape_string($_POST["companyInvoiceNo"]);
    $companyAddress = $conn->real_escape_string($_POST["companyAddress"]);
    $currentYear = $conn->real_escape_string($_POST["currentYear"]);
    $bankName = $conn->real_escape_string($_POST["bankName"]);
    $ifsc = $conn->real_escape_string($_POST["ifsc"]);
    $accountNumber = $conn->real_escape_string($_POST["accountNumber"]);

    // Handle file upload
    if (isset($_FILES["companylogo"]) && $_FILES["companylogo"]["error"] === UPLOAD_ERR_OK) {
        $targetDir = "uploads/";
        $targetFile = $targetDir . basename($_FILES["companylogo"]["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES["companylogo"]["tmp_name"]);
        if ($check === false) {
            echo json_encode(["status" => "error", "message" => "File is not an image."]);
            exit();
        }

        // Check file size and format
        if ($_FILES["companylogo"]["size"] > 500000) {
            echo json_encode(["status" => "error", "message" => "Sorry, your file is too large."]);
            exit();
        }
        $allowedFormats = ["jpg", "jpeg", "png", "gif"];
        if (!in_array($imageFileType, $allowedFormats)) {
            echo json_encode(["status" => "error", "message" => "Sorry, only JPG, JPEG, PNG, GIF files are allowed."]);
            exit();
        }

        // Move the uploaded file
        if (!move_uploaded_file($_FILES["companylogo"]["tmp_name"], $targetFile)) {
            echo json_encode(["status" => "error", "message" => "Sorry, there was an error uploading your file."]);
            exit();
        }

        // Update companyLogo in the SQL query
        $companyLogoUpdate = ", companyLogo = '" . $targetFile . "'";
    } else {
        // No file uploaded, so do not update companyLogo
        $companyLogoUpdate = "";
    }

    $sql = "UPDATE content SET companyName = '" . $companyName . "', companyEmail = '" . $companyEmail . "', companyMobileNo = '" . $companyMobileNo . "', companyGst = '" . $companyGst . "', companyLink = '" . $companyLink . "', companyInvoiceNo = '" . $companyInvoiceNo . "', companyAddress = '" . $companyAddress . "', currentYear = '" . $currentYear . "', bankName = '" . $bankName . "', ifsc = '" . $ifsc . "', accountNumber = '" . $accountNumber . "'" . $companyLogoUpdate . " WHERE sl_no = '" . $companyId . "'";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Details updated successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
    }

    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
