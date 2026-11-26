<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
//DECLERATION OF VARIABLE 

$staffId = trim($_POST['staffId']);

$checkStaffQuery = mysqli_query($conn, "SELECT * FROM staff_tab WHERE staff_id = '$staffId'") or die(mysqli_error($conn));

if ($staffId == '') {
    $response = [
        'success' => false,
        'message' => 'STAFF ID REQUIRED'
    ];
    goto end;
}

if (mysqli_num_rows($checkStaffQuery) == 0) {
    $response = [
        'success' => false,
        'message' => 'STAFF NOT FOUND'
    ];
    goto end;
}


$fetchEachStaffQuery = mysqli_query($conn, "SELECT * FROM staff_tab WHERE staff_id = '$staffId'") or die(mysqli_error($conn));

while ($fetchdata = mysqli_fetch_assoc($fetchEachStaffQuery)) {
    $response = [
        'success' => true,
        'mesagge' => "STAFF FETCH SUCCESSFULLY",
        'date' => $fetchdata

    ];
}

$fetchEachStaffQuery = mysqli_query($conn, "SELECT staff_tab.*, status_tab.status_name FROM staff_tab, status_tab WHERE staff_tab.status_id = status_tab.status_id AND staff_tab.staff_id = '$staffId'") or die(mysqli_error($conn));
$staffData = mysqli_fetch_assoc($fetchEachStaffQuery);

$response = [
    'success' => true,
    'message' => "STAFF FETCH SUCCESSFUL",
    'data' => [
        'staffId' => $staffData['staff_id'],
        'name' => $staffData['name'],
        'emailAddress' => $staffData['email_address'],
        'phone' => $staffData['phone'],
        'statusId' => $staffData['status_id'],
        'statusName' => $staffData['status_name'],
        'roleId' => $staffData['role_id'],
        'password' => $staffData['password'],
        'createdAt' => $staffData['created_at'],
        'updatedAt' => $staffData['updated_at']
    ]
];
end:
echo json_encode($response);
?>