<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
// DECLARATION OF VARIABLES
$doctorId = trim($_POST['doctorId']);
$doctorName = trim($_POST['doctorName']);
$emailAddress = trim($_POST['emailAddress']);
$phone = trim($_POST['phone']);
$specialistId = trim($_POST['specialistId']);
$departmentId = trim($_POST['departmentId']);
$statusId = trim($_POST['statusId']);

if ($doctorId == '') {
    $response = [
        'success' => false,
        'message' => 'DOCTOR ID IS REQUIRED'
    ];
    goto end;
}

if ($doctorName == '') {
    $response = [
        'success' => false,
        'message' => 'DOCTOR NAME IS REQUIRED'
    ];
    goto end;
}

if ($emailAddress == '') {
    $response = [
        'success' => false,
        'message' => 'EMAIL ADDRESS IS REQUIRED'
    ];
    goto end;
}

if ($phone  == '') {
    $response = [
        'success' => false,
        'message' => 'PHONE NUMBER IS REQUIRED'
    ];
    goto end;
}

if ($specialistId  == '') {
    $response = [
        'success' => false,
        'message' => 'SPECIALIST ID IS REQUIRED'
    ];
    goto end;
}

if ($departmentId == '') {
    $response = [
        'success' => false,
        'message' => 'DEPARTMENT ID IS REQUIRED'
    ];
    goto end;
}

if ($statusId == '') {
    $response = [
        'success' => false,
        'message' => 'STATUS ID IS REQUIRED'
    ];
    goto end;
}


mysqli_query($conn, "UPDATE doctor_tab SET doctor_name = '$doctorName', email_address = '$emailAddress', phone = '$phone', specialist_id = '$specialistId', department_id = '$departmentId', status_id = '$statusId', updated_at = NOW() WHERE department_id = '$departmentId'") or die(mysqli_error($conn));

$fetchUpdateddoctor = mysqli_query($conn, "SELECT doctor_tab.*, status_tab.status_name FROM doctor_tab, status_tab WHERE doctor_tab.status_id = status_tab.status_id AND doctor_tab.doctor_id = '$doctorId'") or die(mysqli_error($conn));
$doctorData = mysqli_fetch_assoc($fetchUpdateddoctor);

$response = [
    'success' => true,
    'message' => 'DOCTOR UPDATED SUCCESSFULLY',
    'data' => [
        'doctorId' => $doctorData['doctor_id'],
        'doctorName' => $doctorData['doctor_name'],
        'statusId' => $doctorData['status_id'],
        'statusName' => $doctorData['status_name'],
        'createdAt' => $doctorData['created_at'],
        'updatedAt' => $doctorData['updated_at']
    ]
];

end:
echo json_encode($response);
?>