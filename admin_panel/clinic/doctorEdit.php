<?php
include_once ("../config/config.php");
if($_SERVER['REQUEST_METHOD']=='POST')
{
$id=$_POST["id"];
$name = $conn->real_escape_string($_POST["name"]);
$address = $conn->real_escape_string($_POST["address"]);
$regId = $conn->real_escape_string($_POST["regId"]);
$email = $conn->real_escape_string($_POST["email"]);
$mobile = $conn->real_escape_string($_POST["contact"]);
$username = $conn->real_escape_string($_POST["username"]);
$fees = $conn->real_escape_string($_POST["fees"]);
$speciality = $conn->real_escape_string($_POST["speciality"]);
$qualification = $conn->real_escape_string($_POST["qualification"]);


if (isset($_FILES["logo"]) && $_FILES["logo"]["error"] === UPLOAD_ERR_OK) {
    $targetDir = "doctor/inc/uploads/";
    $targetFile = $targetDir . basename($_FILES["logo"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["logo"]["tmp_name"]);
    if ($check === false) {
        echo json_encode(["status" => "error", "message" => "File is not an image."]);
        exit();
    }

    // Check file size and format
    if ($_FILES["logo"]["size"] > 500000) {
        echo json_encode(["status" => "error", "message" => "Sorry, your file is too large."]);
        exit();
    }
    $allowedFormats = ["jpg", "jpeg", "png", "gif"];
    if (!in_array($imageFileType, $allowedFormats)) {
        echo json_encode(["status" => "error", "message" => "Sorry, only JPG, JPEG, PNG, GIF files are allowed."]);
        exit();
    }

    // Move the uploaded file
    if (!move_uploaded_file($_FILES["logo"]["tmp_name"], $targetFile)) {
        echo json_encode(["status" => "error", "message" => "Sorry, there was an error uploading your file."]);
        exit();
    }

    // Update companyLogo in the SQL query
    $companyLogoUpdate = ", image = '" . $targetFile . "'";
} else {
    // No file uploaded, so do not update companyLogo
    $companyLogoUpdate = "";
}

$sql = "UPDATE doctor SET 
name = '".$name."', address = '".$address."', mobile = '".$mobile."', email = '".$email."', regId = '".$regId."', qualification = '".$qualification."', fees = '".$fees."', username = '".$username."'" . $companyLogoUpdate . " WHERE id = '".$id."'";

if($conn->query($sql))
{
    echo json_encode(["status" => "success", "message" => "Ok"]);
} 
else
{
    echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
}
$conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
