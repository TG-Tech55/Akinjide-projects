<?php require_once '../../config/connection.php'; ?>

<?php
// decleration of variable
$name = trim($_POST['name']);
$emailAddress = trim($_POST['emailAddress']);
$phone = $_POST['address'];
$statusId =1;

if($name == ''){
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

if($phone == ''){
    $response = [
        'success' => false,
        'message' => "PHONE NUMBER IS REQUIRED. KINDLY FILL IN THE phone number to continue",
    ];
    goto end;
}

$userId ='USER' . date("ymdhis");

$response =[
    'success' => true,
    'message' => "USER REGISTRATION SUCCESSFULLY!",
    'data' => [
        'userId' => $userId,
        'name' => $name,
        'phone' => $phone,
    ]
];

end:
echo json_encode($response);
?>
