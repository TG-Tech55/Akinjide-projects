<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
// DECLARATION OF VARIABLE
$searchContent = trim($_POST['searchContent'] ?? '');

if ($searchContent == '') {
    $response = [
        'success' => false,
        'message' => "SEARCH CONTENT IS REQUIRED, Kindly fill in the search content to continue"
    ];
    goto end;
}


$searchBookingQuery = mysqli_query($conn, "SELECT booking_appointment_tab.*, patient_tab.patient_name FROM booking_appointment_tab, patient_tab WHERE booking_appointment_tab.patient_id = patient_tab.patient_id AND (booking_appointment_tab.booking_id LIKE '%$searchContent%')") or die(mysqli_error($conn));

if (mysqli_num_rows($searchBookingQuery) == 0) {
    $response = [
        'success' => false,
        'message' => "NO BOOKING FOUND"
    ];
    goto end;
}

$fetchData = mysqli_fetch_all($searchBookingQuery, MYSQLI_ASSOC);

$response = [
    'success' => true,
    'message' => "BOOKING SEARCH SUCCESFULLY",
    'data' => $fetchData
];

end:
echo json_encode($response);
?>