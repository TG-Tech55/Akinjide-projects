<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php

$diagnosisId = trim($_POST['diagnosisId']);

$checkDiagnosisQuery = mysqli_query($conn, "SELECT * FROM diagnosis_tab WHERE diagnosis_id = '$diagnosisId'") or die(mysqli_error($conn));
if (mysqli_num_rows($checkDiagnosisQuery) == 0) {
    $response = [
        'success' => false,
        'message' => 'THE DIAGNOSIS NOT FOUND'
    ];
   Goto end;  
}

 mysqli_query($conn, "DELETE FROM diagnosis_tab WHERE diagnosis_id = '$diagnosisId'") or die(mysqli_error($conn));

    $response = [
        'success' => true,
        'message' => 'DIAGNOSIS INFO DELETED SUCCESSFULLY'
    ];

 

end:
echo json_encode($response);

?>