<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
// DECLERATION OF VARIABLE

$specialistName = trim($_POST['specialistName']);
$departmentId = trim($_POST['departmentId']);





if ($specialistName == '') {
    $response = [
        'success' => false,
        'message' => "SPECIALIST NAME IS REQUIRED, Kindly fill in the specialist name to continue"
    ];
    goto end;
}


if ($departmentId == '') {
    $response = [
        'success' => false,
        'message' => "DEPARTMENT ID IS REQUIRED, Kindly fill in the DEPARTMENT ID to continue"
    ];
    goto end;
}


$specialistId = 'SPECIALIST' . date("Ymdhis");


mysqli_query($conn, "INSERT INTO `specialist_tab`
    ( `specialist_id`, `specialist_name`, `department_id`, `created_at`, `updated_at`) VALUES
    ('$specialistId', '$specialistName', '$departmentId', NOW(), NOW())") or die(mysqli_error($conn));

$createspecialistQuery = mysqli_query($conn, "SELECT specialist_tab.*, department_tab.department_id FROM specialist_tab, department_tab WHERE specialist_tab.department_id = department_tab.department_id AND  specialist_tab.specialist_id = '$specialistId'") or die(mysqli_error($conn));
$specialistData = mysqli_fetch_assoc($createspecialistQuery);

$response = [
    'success' => true,
    'message' => "SPECIALIST CREATED SUCCESSFUL",
  
];

end:
echo json_encode($response);
?>