<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
// DECLARATION OF VARIABLES
$staffId = trim($_POST['staffId']);
$staffName = trim($_POST['staffName']);
$emailAddress = trim($_POST['emailAddress']);
$phone = trim($_POST['phone']);
$statusId = trim($_POST['statusId']);
$roleId = trim($_POST['roleId']);


if ($staffId == '') {
    $response = [
        'success' => false,
        'message' => "STAFF ID IS REQUIRED, Kindly fill in the staff id to continue"
    ];
    goto end;
}


if ($staffName == '') {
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

if ($statusId == '') {
    $response = [
        'success' => false,
        'message' => "STATUS ID IS REQUIRED, Kindly fill in the describtion to continue"
    ];
    goto end;
}

if ($roleId == '') {
    $response = [
        'success' => false,
        'message' => "ROLE ID IS REQUIRED, Kindly fill in the role id to continue"
    ];
    goto end;
}


mysqli_query($conn, "UPDATE staff_tab SET staff_name = '$staffName', email_address = '$emailAddress', phone = '$phone', role_id = '$roleId', status_id = '$statusId', updated_at = NOW() WHERE staff_id = '$staffId'") or die(mysqli_error($conn));

$fetchUpdatedstaff = mysqli_query($conn, "SELECT staff_tab.*, status_tab.status_name FROM staff_tab, status_tab WHERE staff_tab.status_id = status_tab.status_id AND staff_tab.staff_id = '$staffId'") or die(mysqli_error($conn));
$staffData = mysqli_fetch_assoc($fetchUpdatedstaff);

$response = [
    'success' => true,
    'message' => 'STAFF UPDATED SUCCESSFULLY',
    'data' => [
        'staffId' => $staffData['staff_id'],
        'staffName' => $staffData['staff_name'],
        'statusId' => $staffData['status_id'],
        'statusName' => $staffData['status_name'],
        'createdAt' => $staffData['created_at'],
        'updatedAt' => $staffData['updated_at']
    ]
];

end:
echo json_encode($response);
?>