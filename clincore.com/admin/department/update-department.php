<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
// DECLARATION OF VARIABLES
$departmentId = trim($_POST['departmentName']);
$departmentName = trim($_POST['departmentName']);
$describtion = trim($_POST['describtion']);
$picture = ($_FILES['picture']);
$statusId = trim($_POST['statusId']);

if ($departmentId == '') {
    $response = [
        'success' => false,
        'message' => 'DEPARTMENT ID IS REQUIRED'
    ];
    goto end;
}

if ($departmentName == '') {
    $response = [
        'success' => false,
        'message' => 'DEPARTMENT NAME IS REQUIRED'
    ];
    goto end;
}

if ($describtion == '') {
    $response = [
        'success' => false,
        'message' => 'DESCRIBTION IS REQUIRED'
    ];
    goto end;
}

if ($picture == '') {
    $response = [
        'success' => false,
        'message' => 'UPLOAD FILE'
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


mysqli_query($conn, "UPDATE department_tab SET department_name = '$departmentName', describtion = '$describtion', picture = '$picture', status_id = '$statusId', updated_at = NOW() WHERE department_id = '$departmentId'") or die(mysqli_error($conn));

$fetchUpdateddepartment = mysqli_query($conn, "SELECT deoartment_tab.*, status_tab.status_name FROM department_tab, status_tab WHERE department_tab.status_id = status_tab.status_id AND department_tab.department_id = '$departmentId'") or die(mysqli_error($conn));
$departmentData = mysqli_fetch_assoc($fetchUpdateddepartment);

$response = [
    'success' => true,
    'message' => 'DEPARTMENT UPDATED SUCCESSFULLY',
    'data' => [
        'departmentId' => $departmentData['department_id'],
        'departmentName' => $departmentData['department_name'],
        'statusId' => $departmentData['status_id'],
        'statusName' => $departmentData['status_name'],
        'createdAt' => $departmentData['created_at'],
        'updatedAt' => $departmentData['updated_at']
    ]
];

end:
echo json_encode($response);
?>