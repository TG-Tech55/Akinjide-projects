<?php require_once '../../config/connection.php'; ?>

<?php
// decleration of variable
$patientName = trim($_POST['patientName']);
$emailAddress = trim($_POST['emailAddress']);
$password = $_POST['password'];
$phone = $_POST['phone'];
$statusId =1;

if($patientName == ''){
    $response = [
        'success' => false,
        'message' => "FULL NAME IS REQUIRED. KINDLY FILL IN THE full name to continue",
    ];
    goto end;
}

if($emailAddress == ''){
    $response = [
        'success' => false,
        'message' => "EMAIL ADDRESS IS REQUIRED. KINDLY FILL IN THE email address to continue",
    ];
    goto end;
}

if ($password == '') {
    $response = [
        'success' => false,
        'message' => "PASSWORD IS REQUIRED, Kindly fill in the password to continue"
    ];
    goto end;
}

if($phone == ''){
    $response = [
        'success' => false,
        'message' => "PHONE NUMBER IS REQUIRED. KINDLY FILL IN THE phone number to continue",
    ];
    goto end;
}

$patientId ='PATIENT' . date("ymdhis");
$hashPassword=md5($password);

$response =[
    'success' => true,
    'message' => "PATIENT REGISTRATION SUCCESSFULLY!",
    'data' => [
        'patientId' => $patientId,
        'patientName' => $patientName,
        'phone' => $phone,
    ]
];

end:
echo json_encode($response);
?>
