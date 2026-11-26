<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
// DECLARATION OF VARIABLES
$diagnosisId = trim($_POST['diagnosisId']);
$diagnosisName = trim($_POST['diagnosisName']);
$statusId = trim($_POST['statusId']);

if ($diagnosisId == '') {
    $response = [
        'success' => false,
        'message' => 'DIAGNOSIS ID IS REQUIRED'
    ];
    goto end;
}

if ($diagnosisName == '') {
    $response = [
        'success' => false,
        'message' => 'DIAGNOSIS NAME IS REQUIRED'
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


mysqli_query($conn, "UPDATE diagnosis_tab SET diagnosis_name = '$diagnosisName', status_id = '$statusId', updated_at = NOW() WHERE diagnosis_id = '$diagnosisId'") or die(mysqli_error($conn));

$fetchUpdateddiagnosis = mysqli_query($conn, "SELECT diagnosis_tab.*, status_tab.status_name FROM diagnosis_tab, status_tab WHERE diagnosis_tab.status_id = status_tab.status_id AND diagnosis_tab.diagnosis_id = '$diagnosisId'") or die(mysqli_error($conn));
$diagnosisData = mysqli_fetch_assoc($fetchUpdateddiagnosis);

$response = [
    'success' => true,
    'message' => 'DIAGNOSIS UPDATED SUCCESSFULLY',
    'data' => [
        'diagnosisId' => $diagnosisData['diagnosis_id'],
        'diagnosisName' => $diagnosisData['diagnosis_name'],
        'statusId' => $diagnosisData['status_id'],
        'statusName' => $diagnosisData['status_name'],
        'createdAt' => $diagnosisData['created_at'],
        'updatedAt' => $diagnosisData['updated_at']
    ]
];

end:
echo json_encode($response);
?>