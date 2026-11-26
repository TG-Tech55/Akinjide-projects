<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
//DECLERATION OF VARIABLE 
$statusId = $_POST['statusId'] ?? '';

if ($statusId == ''){
  $queryStatus = "SELECT * FROM status_tab";
}else{
   $queryStatus =   "SELECT * FROM status_tab WHERE status_id IN($statusId)";
}
$fetchALLStatusQuery = mysqli_query($conn, $queryStatus) or die(mysqli_error($conn));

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