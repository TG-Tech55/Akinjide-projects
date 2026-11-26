<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
//DECLERATION OF VARIABLE 
$fetchALLDiagnosisQuery = mysqli_query($conn, "SELECT * FROM diagnosis_tab") or die(mysqli_error($conn));

if (mysqli_num_rows($fetchALLDiagnosisQuery) == 0) {
  $response = [
    'success' => false,
    'message' => 'Diagnosis NOT FOUND'
  ];
  goto end;
}

while ($fetchdata = mysqli_fetch_all($fetchALLDiagnosisQuery, MYSQLI_ASSOC)) {
  $response = [
    'success' => true,
    'mesagge' => "DIAGNOSIS FETCH SUCCESSFULLY",
    'date' => $fetchdata

  ];
}

end:
echo  json_encode($response);
?>