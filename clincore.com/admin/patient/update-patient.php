<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
// DECLARATION OF VARIABLES
$patientId = trim($_POST['patientId']);
$patientName = trim($_POST['patientName']);
$emailAddress = trim($_POST['emailAddress']);
$phone = trim($_POST['phone']);
$homeAddress = trim($_POST['homeAddress']);
$treatment = trim($_POST['treatment']);
$doctorId = trim($_POST['doctorId']);
$roomId = trim($_POST['roomId']);
$statusId = trim($_POST['statusId']);

if ($patientId == '') {
    $response = [
        'success' => false,
        'message' => 'PATIENT ID IS REQUIRED'
    ];
    goto end;
}

if ($patientName == '') {
    $response = [
        'success' => false,
        'message' => "FULL NAME IS REQUIRED, Kindly fill in the full name to continue"
    ];
    goto end;
}

if ($emailAddress == '') {
    $response = [
        'success' => false,
        'message' => "EMAIL ADDRESS NAME IS REQUIRED, Kindly fill in the email address to continue"
    ];
    goto end;
}

if (!filter_var($emailAddress, FILTER_VALIDATE_EMAIL)) {
    $response = [
        'response' => 102,
        'success' => false,
        'message' => "INVALID EMAIL ADDRESS! Enter a valid email address and try again",
    ];
    goto end;
}



if ($phone == '') {
    $response = [
        'success' => false,
        'message' => "PHONE NUMBER IS REQUIRED, Kindly fill in the phone number to continue"
    ];
    goto end;
}


if ($homeAddress == '') {
    $response = [
        'success' => false,
        'message' => "ADDRESS IS REQUIRED, Kindly fill in the address to continue"
    ];
    goto end;
}

if ($treatment == '') {
    $response = [
        'success' => false,
        'message' => "TREATMENT IS REQUIRED, Kindly fill in the treatment to continue"
    ];
    goto end;
}

if ($doctorId == '') {
    $response = [
        'success' => false,
        'message' => "DOCTOR ID IS REQUIRED, Kindly fill in the Doctor id to continue"
    ];
    goto end;
}

if ($roomId == '') {

    $response = [
        'success' => false,
        'message' => "ROOM ID IS REQUIRED, Kindly fill in the room id to continue"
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


mysqli_query($conn, "UPDATE patient_tab SET patient_name = '$patientName', email_address = '$emailAddress', phone = '$phone', home_address = '$homeAddress', treatment = '$treatment', doctor_id = '$doctorId', room_id = '$roomId', status_id = '$statusId', updated_at = NOW() WHERE patient_id = '$patientId'") or die(mysqli_error($conn));

$fetchUpdatedpatient = mysqli_query($conn, "SELECT patient_tab.*, status_tab.status_name FROM doctor_tab, status_tab WHERE patient_tab.status_id = status_tab.status_id AND patient_tab.patient_id = '$patientId'") or die(mysqli_error($conn));
$patientData = mysqli_fetch_assoc($fetchUpdatedpatient);

$response = [
    'success' => true,
    'message' => 'DOCTOR UPDATED SUCCESSFULLY',
    'data' => [
        'patientId' => $patientData['patient_id'],
        'patientName' => $patientData['patient_name'],
        'statusId' => $patientData['status_id'],
        'statusName' => $patientData['status_name'],
        'createdAt' => $patientData['created_at'],
        'updatedAt' => $patientData['updated_at']
    ]
];

end:
echo json_encode($response);
?>