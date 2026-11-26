<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
//DECLERATION OF VARIABLE 
$fetchALLspecialistQuery = mysqli_query($conn, "SELECT * FROM specialist_tab") or die(mysqli_error($conn));

if (mysqli_num_rows($fetchALLspecialistQuery) == 0) {
  $response = [
    'success' => false,
    'message' => 'SPECIALIST NOT FOUND'
  ];
  goto end;
}

while ($fetchdata = mysqli_fetch_all($fetchALLspecialistQuery, MYSQLI_ASSOC)) {
  $response = [
    'success' => true,
    'mesagge' => "SPECIALIST FETCH SUCCESSFULLY",
    'date' => $fetchdata

  ];
}

end:
echo  json_encode($response);
?>