<?php require_once __DIR__ . '/../config/connection.php'; ?>

<?php
//DECLERATION OF VARIABLE 
$fetchALLStatusQuery = mysqli_query($conn, "SELECT * FROM status_tab") or die(mysqli_error($conn));

if (mysqli_num_rows($fetchALLStatusQuery) == 0) {
  $response = [
    'success' => false,
    'message' => 'STATUS NOT FOUND'
  ];
  goto end;
}

while ($fetchdata = mysqli_fetch_all($fetchALLStatusQuery, MYSQLI_ASSOC)) {
  $response = [
    'success' => true,
    'mesagge' => "STATUS FETCH SUCCESSFULLY",
    'date' => $fetchdata

  ];
}

end:
echo  json_encode($response);
?>