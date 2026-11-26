<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
//DECLERATION OF VARIABLE 
$fetchALLAssignQuery = mysqli_query($conn, "SELECT * FROM assign_doctor_tab") or die(mysqli_error($conn));

if (mysqli_num_rows($fetchALLAssignQuery) == 0) {
  $response = [
    'success' => false,
    'message' => 'ASSIGN NOT FOUND'
  ];
  goto end;
}

while ($fetchdata = mysqli_fetch_all($fetchALLAssignQuery, MYSQLI_ASSOC)) {
  $response = [
    'success' => true,
    'mesagge' => "ASSIGN FETCH SUCCESSFULLY",
    'date' => $fetchdata

  ];
}

end:
echo  json_encode($response);
?>