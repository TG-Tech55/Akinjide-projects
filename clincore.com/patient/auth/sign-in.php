<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
// DECLERATION OF VARIABLE
$emailAddress = trim($_POST['emailAddress']);
$password = md5($_POST['password']);

if ($emailAddress == '') {

    $response = [
        'success' => false,
        'message' => "EMAIL ADDRESS IS REQUIRED, Kindly fill in the email address to continue"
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

if ($password == '') {

    $response = [
        'success' => false,
        'message' => "PASSWORD IS REQUIRED, Kindly fill in the password to continue"
    ];
    goto end;
}

$hashedpassword = md5($password);

$loginQuery = mysqli_query($conn, "SELECT * FROM patient_tab WHERE `email_address` = '$emailAddress' AND  `password` = '$password'") or die(mysqli_error($conn));

if (mysqli_num_rows($loginQuery) == 0) {
    $response = [
        'success' => false,
        'message' => "INVALID EMAIL OR PASSWORD! Kindly check your details and try again"
    ];
    goto end;
}

$loginQuery = mysqli_query($conn, "SELECT patient_tab.*, status_tab.status_name FROM patient_tab, status_tab WHERE patient_tab.status_id = status_tab.status_id AND patient_tab.email_address = '$emailAddress' AND patient_tab.password = '$password'") or die(mysqli_error($conn));
$patientData = mysqli_fetch_assoc($loginQuery);


$response = [
    'success' => true,
    'message' => "LOGIN SUCCESSFUL",
    'data' => [
        'patientId' => $patientData['patient_id'],
        'patientName' => $patientData['patient_name'],
        'emailAddress' => $patientData['email_address'],
        'phone' => $patientData['phone'],
        'statusId' => $patientData['status_id'],
        'statusName' => $patientData['status_name'],
        'createdAt' => $patientData['created_at'],
        'updatedAt' => $patientData['updated_at']
    ]
];

end:
echo json_encode($response);
?>