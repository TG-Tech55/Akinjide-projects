<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php

$specialistId = trim($_POST['specialistId']);

$checkspecialistQuery = mysqli_query($conn, "SELECT * FROM specialist_tab WHERE specialist_id = '$specialistId'") or die(mysqli_error($conn));
if (mysqli_num_rows($checkspecialistQuery) == 0) {
    $response = [
        'success' => false,
        'message' => 'THE SPECIALIST NOT FOUND'
    ];
   Goto end;  
}

 mysqli_query($conn, "DELETE FROM specialist_tab WHERE specialist_id = '$specialistId'") or die(mysqli_error($conn));

    $response = [
        'success' => true,
        'message' => 'SPECIALIST INFO DELETED SUCCESSFULLY'
    ];

 

end:
echo json_encode($response);

?>