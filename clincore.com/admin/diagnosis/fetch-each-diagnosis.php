<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
//DECLERATION OF VARIABLE 

$diagnosisId = trim($_POST['diagnosisId']);

$checkDiagnosisQuery = mysqli_query($conn, "SELECT * FROM diagnosis_tab WHERE diagnosis_id = '$diagnosisId'") or die(mysqli_error($conn));

if ($diagnosisId == '') {
    $response = [
        'success' => false,
        'message' => 'DIAGNOSIS ID REQUIRED'
    ];
    goto end;
}

if (mysqli_num_rows($checkDiagnosisQuery) == 0) {
    $response = [
        'success' => false,
        'message' => 'DIAGNOSIS NOT FOUND'
    ];
    goto end;
}


$fetchEachDiagnosisQuery = mysqli_query($conn, "SELECT * FROM diagnosis_tab WHERE diagnosis_id = '$diagnosisId'") or die(mysqli_error($conn));

while ($fetchdata = mysqli_fetch_assoc($fetchEachDiagnosisQuery)) {
    $response = [
        'success' => true,
        'mesagge' => "DIAGNOSIS FETCH SUCCESSFULLY",
        'date' => $fetchdata

    ];
}

$fetchEachDiagnosisQuery = mysqli_query($conn, "SELECT diagnosis_tab.*, status_tab.status_name FROM diagnosis_tab, status_tab WHERE diagnosis_tab.status_id = status_tab.status_id AND diagnosis_tab.diagnosis_id = '$diagnosisId'") or die(mysqli_error($conn));
$diagnosisData = mysqli_fetch_assoc($fetchEachDiagnosisQuery);

$response = [
    'success' => true,
    'message' => "DIAGNOSIS FETCH SUCCESSFUL",
    'data' => [
        'diagnosisId' => $diagnosisData['diagnosis_id'],
        'Name' => $diagnosisData['diagnosis_name'],
        'statusId' => $diagnosisData['status_id'],
        'statusName' => $diagnosisData['status_name'],
        'createdAt' => $diagnosisData['created_at'],
        'updatedAt' => $diagnosisData['updated_at']
    ]
];
end:
echo json_encode($response);
?>