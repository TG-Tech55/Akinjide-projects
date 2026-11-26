<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
// DECLERATION OF VARIABLE

$patientId = trim($_POST['patientId']);
$diagnosisId = trim($_POST['diagnosisId']);




if ($patientId == '') {
    $response = [
        'success' => false,
        'message' => "PATIENT ID IS REQUIRED, Kindly fill in the patient id to continue"
    ];
    goto end;
}

if ($diagnosisId == '') {
    $response = [
        'success' => false,
        'message' => "DIAGNOSIS ID IS REQUIRED, Kindly fill in the diagnosis id to continue"
    ];
    goto end;
}



$bookingcheck = mysqli_query($conn, "SELECT * FROM booking_appointment_tab WHERE patient_id = '$patientId'") or die(mysqli_error($conn));
if (mysqli_num_rows($bookingcheck) > 0) {
    $response = [
        "success" => false,
        "message" => "PATIENT ALREADY BOOKED APPOINTMENT"
    ];
    goto end;
}

$bookingId = 'BOOKING' . date("Ymdhis");


mysqli_query($conn, "INSERT INTO `booking_appointment_tab`
    ( `booking_id`, `patient_id`, `diagnosis_id`, `created_at`) VALUES
    ('$bookingId', '$patientId','$diagnosisId', NOW())") or die(mysqli_error($conn));

$createbookingQuery = mysqli_query($conn, "SELECT booking_appointment_tab.*,  FROM booking_appointment_tab WHERE booking_appointment_tab.booking_id = '$bookingId'") or die(mysqli_error($conn));
$bookingData = mysqli_fetch_assoc($createbookingQuery);

$response = [
    'success' => true,
    'message' => "DIAGNOSIS NAME CREATED SUCCESSFUL",
     'data' => [
        'bookingId' => $bookingData['booking_id'],
        'patientName' => $bookingData['patient_name'],
        'patientId' => $bookingData['patient_id'],
        'diagnosisId' => $bookingData['diagosis_id'],
        'createdAt' => $bookingData['created_at'],
    ]
    
];

end:
echo json_encode($response);
?>