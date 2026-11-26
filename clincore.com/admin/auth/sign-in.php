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

$loginQuery = mysqli_query($conn, "SELECT * FROM staff_tab WHERE `email_address` = '$emailAddress' AND  `password` = '$password'") or die(mysqli_error($conn));

if (mysqli_num_rows($loginQuery) == 0) {
    $response = [
        'success' => false,
        'message' => "INVALID EMAIL OR PASSWORD! Kindly check your details and try again"
    ];
    goto end;
}

$loginQuery = mysqli_query($conn, "SELECT staff_tab.*, status_tab.status_name, role_tab.role_name  FROM staff_tab, status_tab, role_tab WHERE staff_tab.status_id = status_tab.status_id AND staff_tab.role_id = role_tab.role_id AND staff_tab.email_address = '$emailAddress' AND staff_tab.password = '$password'") or die(mysqli_error($conn));
$staffData = mysqli_fetch_assoc($loginQuery);


$response = [
    'success' => true,
    'message' => "LOGIN SUCCESSFUL",
    'data' => [
        'staffId' => $staffData['staff_id'],
        'name' => $staffData['name'],
        'emailAddress' => $staffData['email_address'],
        'phone' => $staffData['phone'],
        'roleId' => $staffData['role_id'],
        'roleName' => $staffData['role_name'],
        'statusId' => $staffData['status_id'],
        'statusName' => $staffData['status_name'],
        'createdAt' => $staffData['created_at'],
        'updatedAt' => $staffData['updated_at']
    ]
];

end:
echo json_encode($response);
?>