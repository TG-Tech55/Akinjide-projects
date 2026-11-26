<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php

$bookingId = trim($_POST['bookingId']);

$checkBookingQuery = mysqli_query($conn, "SELECT * FROM booking_appointment_tab WHERE booking_id = '$bookingId'") or die(mysqli_error($conn));
if (mysqli_num_rows($checkBookingQuery) == 0) {
    $response = [
        'success' => false,
        'message' => 'THE BOOKING NOT FOUND'
    ];
   Goto end;  
}

 mysqli_query($conn, "DELETE FROM booking_appointment_tab WHERE booking_id = '$bookingId'") or die(mysqli_error($conn));

    $response = [
        'success' => true,
        'message' => 'BOOKING INFO DELETED SUCCESSFULLY'
    ];

 

end:
echo json_encode($response);

?>