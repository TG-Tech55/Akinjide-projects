<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
//DECLERATION OF VARIABLE 

$bookingId = trim($_POST['bookingId']);

$checkBookingQuery = mysqli_query($conn, "SELECT * FROM booking_appointment_tab WHERE booking_id = '$bookingId'") or die(mysqli_error($conn));

if ($bookingId == '') {
    $response = [
        'success' => false,
        'message' => 'BOOKING ID REQUIRED'
    ];
    goto end;
}

if (mysqli_num_rows($checkBookingQuery) == 0) {
    $response = [
        'success' => false,
        'message' => 'BOOKING NOT FOUND'
    ];
    goto end;
}


$fetchEachBookingQuery = mysqli_query($conn, "SELECT * FROM booking_appointment_tab WHERE booking_id = '$bookingId'") or die(mysqli_error($conn));

while ($fetchdata = mysqli_fetch_assoc($fetchEachBookingQuery)) {
    $response = [
        'success' => true,
        'mesagge' => "BOOKING FETCH SUCCESSFULLY",
        'date' => $fetchdata

    ];
}

$fetchEachBookingQuery = mysqli_query($conn, "SELECT booking_appointment_tab.*, patient_tab.patient_name FROM booking_appointment_tab, patient_tab WHERE booking_appointment_tab.patient_id = patient_tab.patient_id AND booking_appointment_tab.booking_id = '$bookingId'") or die(mysqli_error($conn));
$bookingData = mysqli_fetch_assoc($fetchEachBookingQuery);

$response = [
    'success' => true,
    'message' => "BOOKING APPOINTMENT FETCH SUCCESSFUL",
    'data' => [
        'bookingId' => $bookingData['booking_id'],
        'patientId' => $bookingData['patient_id'],
        'patientName' => $bookingData['patient_name'],
        'createdAt' => $bookingData['created_at'],
    ]
];
end:
echo json_encode($response);
?>