<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
//DECLERATION OF VARIABLE 

$doctorId = trim($_POST['doctorId']);

$checkdoctorQuery = mysqli_query($conn, "SELECT * FROM doctor_tab WHERE doctor_id = '$doctorId'") or die(mysqli_error($conn));

if ($doctorId == '') {
    $response = [
        'success' => false,
        'message' => 'DOCTOR ID REQUIRED'
    ];
   goto end;  

}

if (mysqli_num_rows($checkdoctorQuery) == 0) {
    $response = [
        'success' => false,
        'message' => 'DOCTOR NOT FOUND'
    ];
   goto end;  

}


  $fetchEachdoctorQuery = mysqli_query($conn, "SELECT * FROM doctor_tab WHERE doctor_id = '$doctorId'") or die(mysqli_error($conn));
  
  while ($fetchdata = mysqli_fetch_assoc($fetchEachdoctorQuery)) {
    $response = [
    'success' => true,
    'mesagge' => "DOCTOR FETCH SUCCESSFULLY",
    'date' => $fetchdata
    
   ];
}

$fetchEachdoctorQuery = mysqli_query($conn, "SELECT doctor_tab.*, status_tab.status_name FROM doctor_tab, status_tab WHERE doctor_tab.status_id = status_tab.status_id AND doctor_tab.doctor_id = '$doctorId'") or die(mysqli_error($conn));
$doctorData = mysqli_fetch_assoc($fetchEachdoctorQuery);

$response = [
    'success' => true,
    'message' => "DOCTOR FETCH SUCCESSFUL",
    'data' => [
        'doctorId' => $doctorData['doctor_id'],
        'name' => $doctorData['name'],
        'emailAddress' => $doctorData['email_address'],
        'phone' => $doctorData['phone'],
        'statusId' => $doctorData['status_id'],
        'statusName' => $doctorData['status_name'],
        'createdAt' => $doctorData['created_at'],
        'updatedAt' => $doctorData['updated_at']
    ]
];
end:
echo json_encode($response);
?>