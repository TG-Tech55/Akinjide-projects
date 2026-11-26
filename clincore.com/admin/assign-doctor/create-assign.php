<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
// DECLERATION OF VARIABLE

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




$assignId = 'ASSIGN' . date("Ymdhis");


mysqli_query($conn, "INSERT INTO `assign_doctor_tab`
    ( `patient_id`, `doctor_id`, `diagnosis_id`, `created_at`, `updated_at`) VALUES
    ('$patientId', '$doctorId','$diagnosisId', NOW(), NOW())") or die(mysqli_error($conn));

// $createassigndoctorQuery = mysqli_query($conn, "SELECT assign_doctor_tab.*, doctor_tab.doctor_name, patient_tab.patient_name FROM doctor_tab, patient_tab WHERE assign_doctor_tab.doctor_id = doctor_tab.doctor_id AND assign_doctor_tab.patient_id = '$patientId'") or die(mysqli_error($conn));
// $assignData = mysqli_fetch_assoc($createassigndoctorQuery);

$response = [
    'success' => true,
    'message' => "ASSIGN DOCTOR CREATED SUCCESSFUL",
  
];

end:
echo json_encode($response);
?>