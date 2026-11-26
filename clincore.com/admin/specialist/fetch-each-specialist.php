<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
//DECLERATION OF VARIABLE 

$specialistId = trim($_POST['specialistId']);

$checkspecialistQuery = mysqli_query($conn, "SELECT * FROM specialist_tab WHERE specialist_id = '$specialistId'") or die(mysqli_error($conn));

if ($specialistId == '') {
    $response = [
        'success' => false,
        'message' => 'SPECIALIST ID REQUIRED'
    ];
   goto end;  

}

if (mysqli_num_rows($checkspecialistQuery) == 0) {
    $response = [
        'success' => false,
        'message' => 'SPECIALIST NOT FOUND'
    ];
   goto end;  

}


  $fetchEachspecialistQuery = mysqli_query($conn, "SELECT * FROM specialist_tab WHERE specialist_id = '$specialistId'") or die(mysqli_error($conn));
  
  while ($fetchdata = mysqli_fetch_assoc($fetchEachspecialistQuery)) {
    $response = [
    'success' => true,
    'mesagge' => "SPECIALIST FETCH SUCCESSFULLY",
    'date' => $fetchdata
    
   ];
}

$fetchEachspecialistQuery = mysqli_query($conn, "SELECT specialist_tab.*, department_tab.department_name FROM specialist_tab, department_tab WHERE specialist_tab.department_id = department_tab.department_id AND specialist_tab.specialist_id = '$specialistId'") or die(mysqli_error($conn));
$specialistData = mysqli_fetch_assoc($fetchEachspecialistQuery);

$response = [
    'success' => true,
    'message' => "SPECIALIST FETCH SUCCESSFUL",
    'data' => [
        'specialistId' => $specialistData['specialist_id'],
        'specialistName' => $specialistData['specialist_name'],
        'departmentId' => $specialistData['department_id'],
        'departmentName' => $specialistData['department_name'],
        'createdAt' => $specialistData['created_at'],
        'updatedAt' => $specialistData['updated_at']
    ]
];
end:
echo json_encode($response);
?>