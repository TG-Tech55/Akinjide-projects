<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
// DECLARATION OF VARIABLES
$roomId = trim($_POST['roomId']);
$roomName = trim($_POST['roomName']);
$capacity = trim($_POST['capacity']);
$statusId = trim($_POST['statusId']);

if ($roomId == '') {
    $response = [
        'success' => false,
        'message' => "ROOM ID IS REQUIRED, Kindly fill in the room name to continue"
    ];
    goto end;
}


if ($roomName == '') {
    $response = [
        'success' => false,
        'message' => "ROOM NAME IS REQUIRED, Kindly fill in the room name to continue"
    ];
    goto end;
}

if ($capacity == '') {
    $response = [
        'success' => false,
        'message' => "CAPACITY IS REQUIRED, Kindly fill in the capacity to continue"
    ];
    goto end;
}

if ($statusId == '') {
    $response = [
        'success' => false,
        'message' => "STATUS ID IS REQUIRED, Kindly fill in the describtion to continue"
    ];
    goto end;
}


mysqli_query($conn, "UPDATE room_tab SET room_name = '$roomName', capacity = '$capacity', status_id = '$statusId', updated_at = NOW() WHERE room_id = '$roomId'") or die(mysqli_error($conn));

$fetchUpdatedroom = mysqli_query($conn, "SELECT room_tab.*, status_tab.status_name FROM room_tab, status_tab WHERE room_tab.status_id = status_tab.status_id AND room_tab.room_id = '$roomId'") or die(mysqli_error($conn));
$roomData = mysqli_fetch_assoc($fetchUpdatedroom);

$response = [
    'success' => true,
    'message' => 'DOCTOR UPDATED SUCCESSFULLY',
    'data' => [
        'roomId' => $roomData['room_id'],
        'roomName' => $roomData['room_name'],
        'statusId' => $roomData['status_id'],
        'statusName' => $roomData['status_name'],
        'createdAt' => $roomData['created_at'],
        'updatedAt' => $roomData['updated_at']
    ]
];

end:
echo json_encode($response);
?>