<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
// DECLARATION OF VARIABLES
$patientId = trim($_POST['patientId']);
$doctorId = trim($_POST['doctorId']);
$diagnosisId = trim($_POST['diagnosisId']);


if ($patientId == '') {
    $response = [
        'success' => false,
        'message' => "PATIENT ID IS REQUIRED, Kindly fill in the fIll patient id to continue"
    ];
    goto end;
}

if ($doctorId == '') {
    $response = [
        'success' => false,
        'message' => "DOCTOR ID IS REQUIRED, Kindly fill in the doctor id to continue"
    ];
    goto end;
}

if ($diagnosisId == '') {
    $response = [
        'success' => false,
        'message' => "DIAGNOSIS ID IS REQUIRED, Kindly fill in the doctor id to continue"
    ];
    goto end;
}


mysqli_query($conn, "UPDATE assign_doctor_tab SET patient_id = '$patientId', diagnosis_id = '$diagnosisId', updated_at = NOW() WHERE doctor_id = '$doctorId'") or die(mysqli_error($conn));

$fetchUpdatedassign = mysqli_query($conn, "SELECT assign_doctor_tab.*,  FROM assign_doctor_tab WHERE  assign_doctor_tab.doctor_id = '$doctorId'") or die(mysqli_error($conn));
$assignData = mysqli_fetch_assoc($fetchUpdatedassign);

$response = [
    'success' => true,
    'message' => 'ASSIGN UPDATED SUCCESSFULLY',
   
];

end:
echo json_encode($response);
?>