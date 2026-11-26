<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
//DECLERATION OF VARIABLE 

$doctorId = trim($_POST['doctorId']);

$checkassignQuery = mysqli_query($conn, "SELECT * FROM assign_doctor_tab WHERE doctor_id = '$doctorId'") or die(mysqli_error($conn));

if ($doctorId == '') {
    $response = [
        'success' => false,
        'message' => 'DOCTOR ID REQUIRED'
    ];
   goto end;  

}

if (mysqli_num_rows($checkassignQuery) == 0) {
    $response = [
        'success' => false,
        'message' => 'DOCTOR NOT FOUND'
    ];
   goto end;  

}


  $fetchEachassignQuery = mysqli_query($conn, "SELECT * FROM assign_doctor_tab WHERE doctor_id = '$doctorId'") or die(mysqli_error($conn));
  
  while ($fetchdata = mysqli_fetch_assoc($fetchEachassignQuery)) {
    $response = [
    'success' => true,
    'mesagge' => "DOCTOR FETCH SUCCESSFULLY",
    'date' => $fetchdata
    
   ];
}

$createassignQuery = mysqli_query($conn, "SELECT assign_doctor_tab.*, assign_doctor_tab.doctor_id, assign_doctor_tab.patient_id FROM assign_doctor_tab WHERE assign_doctor_tab.patient_id = assign_doctor_tab.patient_id AND assign_doctor_tab.doctor_id = '$doctorId'") or die(mysqli_error($conn));
$assignData = mysqli_fetch_assoc($createassignQuery);

$response = [
    'success' => true,
    'message' => "ASSIGN FETCH SUCCESSFUL",
    'data' => [
        'doctorId' => $assignData['doctor_id'],
        'name' => $assignData['department_name'],
        'patientId' => $assignData['patient_id'],
        'createdAt' => $assignData['created_at'],
        'updatedAt' => $assignData['updated_at']
    ]
];

end:
echo json_encode($response);
?>