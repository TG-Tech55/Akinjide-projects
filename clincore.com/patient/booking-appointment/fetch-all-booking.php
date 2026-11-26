<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
//DECLERATION OF VARIABLE 
$fetchALLBookingQuery = mysqli_query($conn, "SELECT * FROM booking_appointment_tab") or die(mysqli_error($conn));

if (mysqli_num_rows($fetchALLBookingQuery) == 0) {
  $response = [
    'success' => false,
    'message' => 'BOOKING NOT FOUND'
  ];
  goto end;
}

while ($fetchdata = mysqli_fetch_all($fetchALLBookingQuery, MYSQLI_ASSOC)) {
  $response = [
    'success' => true,
    'mesagge' => "BOOKING FETCH SUCCESSFULLY",
    'date' => $fetchdata

  ];
}

end:
echo  json_encode($response);
?>