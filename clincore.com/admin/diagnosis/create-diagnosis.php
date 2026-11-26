<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
// DECLERATION OF VARIABLE

$diagnosisName = trim($_POST['diagnosisName']);
$statusId = trim($_POST['statusId']);




if ($diagnosisName == '') {
    $response = [
        'success' => false,
        'message' => "DIAGNOSIS NAME IS REQUIRED, Kindly fill in the diagnosis name to continue"
    ];
    goto end;
}

if ($statusId == '') {
    $response = [
        'success' => false,
        'message' => "STATUS ID IS REQUIRED, Kindly fill in the describtion to continue"
    ];
    goto end;
}



$diagnosisNamecheck = mysqli_query($conn, "SELECT * FROM diagnosis_tab WHERE diagnosis_name = '$diagnosisName'") or die(mysqli_error($conn));
if (mysqli_num_rows($diagnosisNamecheck) > 0) {
    $response = [
        "success" => false,
        "message" => "DIAGNOSIS NAME ALREADY EXIST"
    ];
    goto end;
}

$diagnosisId = 'DIAGNOSIS' . date("Ymdhis");


mysqli_query($conn, "INSERT INTO `diagnosis_tab`
    ( `diagnosis_id`, `diagnosis_name`, `status_id`, `created_at`, `updated_at`) VALUES
    ('$diagnosisId', '$diagnosisName','$statusId', NOW(), NOW())") or die(mysqli_error($conn));

$creatediagnosisQuery = mysqli_query($conn, "SELECT diagnosis_tab.*, status_tab.status_name FROM diagnosis_tab, status_tab WHERE diagnosis_tab.status_id = status_tab.status_id AND diagnosis_tab.diagnosis_id = '$diagnosisId'") or die(mysqli_error($conn));
$diagnosisData = mysqli_fetch_assoc($creatediagnosisQuery);

$response = [
    'success' => true,
    'message' => "DIAGNOSIS NAME CREATED SUCCESSFUL",
    
];

end:
echo json_encode($response);
?>