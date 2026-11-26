<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
// DECLARATION OF VARIABLES
$specialistId = trim($_POST['specialistId']);
$specialistName = trim($_POST['specialistName']);
$departmentId = trim($_POST['departmentId']);

if ($specialistId == '') {
    $response = [
        'success' => false,
        'message' => "SPECIALIST ID IS REQUIRED, Kindly fill in the specialist name to continue"
    ];
    goto end;
}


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


mysqli_query($conn, "UPDATE specialist_tab SET specialist_name = '$specialistName', department_id = '$departmentId', updated_at = NOW() WHERE specialist_id = '$specialistId'") or die(mysqli_error($conn));

$fetchUpdatedroom = mysqli_query($conn, "SELECT specialist_tab.*,  FROM soecialist_tab WHERE specialist_tab.specialist_id = '$specialistId'") or die(mysqli_error($conn));
$specialistData = mysqli_fetch_assoc($fetchUpdatedroom);

$response = [
    'success' => true,
    'message' => 'DOCTOR UPDATED SUCCESSFULLY',
    'data' => [
        'specialistId' => $specialistData['specialist_id'],
        'specialistName' => $specialistData['specialist_name'],
        'createdAt' => $specialistData['created_at'],
        'updatedAt' => $specialistData['updated_at']
    ]
];

end:
echo json_encode($response);
?>