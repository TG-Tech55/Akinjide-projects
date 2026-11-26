<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
//DECLERATION OF VARIABLE 
$roleId = $_POST['roleId'] ?? '';

if ($roleId == ''){
  $queryrole = "SELECT * FROM role_tab";
}else{
   $queryrole =   "SELECT * FROM role_tab WHERE role_id IN($roleId)";
}
$fetchALLroleQuery = mysqli_query($conn, $queryrole) or die(mysqli_error($conn));

if (mysqli_num_rows($fetchALLroleQuery) == 0) {
  $response = [
    'success' => false,
    'message' => 'ROLE NOT FOUND'
  ];
  goto end;
}

while ($fetchdata = mysqli_fetch_all($fetchALLroleQuery, MYSQLI_ASSOC)) {
  $response = [
    'success' => true,
    'mesagge' => "ROLE FETCH SUCCESSFULLY",
    'date' => $fetchdata

  ];
}

end:
echo  json_encode($response);
?>