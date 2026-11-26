<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php

$patientId = trim($_POST['patientId']);

$checkAssignQuery = mysqli_query($conn, "SELECT * FROM assign_doctor_tab WHERE patient_id = '$patientId'") or die(mysqli_error($conn));
if (mysqli_num_rows($checkAssignQuery) == 0) {
    $response = [
        'success' => false,
        'message' => 'THE ASSIGN NOT FOUND'
    ];
   Goto end;  
}

 mysqli_query($conn, "DELETE FROM assign_doctor_tab WHERE patient_id = '$patientId'") or die(mysqli_error($conn));

    $response = [
        'success' => true,
        'message' => 'ASSIGN INFO DELETED SUCCESSFULLY'
    ];

 

end:
echo json_encode($response);

?>