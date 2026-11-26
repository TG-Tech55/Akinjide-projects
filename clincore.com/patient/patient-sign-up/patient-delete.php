<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php

$patientId = trim($_POST['patientId']);

$checkpatientQuery = mysqli_query($conn, "SELECT * FROM patient_tab WHERE patient_id = '$patientId'") or die(mysqli_error($conn));
if (mysqli_num_rows($checkpatientQuery) == 0) {
    $response = [
        'success' => false,
        'message' => 'THE PATIENT NOT FOUND'
    ];
   Goto end;  
}

 mysqli_query($conn, "DELETE FROM patient_tab WHERE patient_id = '$patientId'") or die(mysqli_error($conn));

    $response = [
        'success' => true,
        'message' => 'PATIENT INFO DELETED SUCCESSFULLY'
    ];

 

end:
echo json_encode($response);

?>