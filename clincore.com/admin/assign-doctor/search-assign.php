<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
// DECLARATION OF VARIABLE
$searchContent = trim($_POST['searchContent'] ?? '');

if ($searchContent == '') {
    $response = [
        'success' => false,
        'message' => "SEARCH CONTENT IS REQUIRED, Kindly fill in the search content to continue"
    ];
    goto end;
}


$searchassignQuery = mysqli_query($conn, "SELECT assign_doctor_tab.*, doctor_tab.doctor_name FROM assign_doctor_tab, doctor_tab WHERE assign_doctor_tab.doctor_id = doctor_tab.doctor_id AND (assign_doctor_tab.doctor_id LIKE '%$searchContent%')") or die(mysqli_error($conn));

if (mysqli_num_rows($searchassignQuery) == 0) {
    $response = [
        'success' => false,
        'message' => "NO DIAGNOSIS FOUND"
    ];
    goto end;
}

$fetchData = mysqli_fetch_all($searchassignQuery, MYSQLI_ASSOC);

$response = [
    'success' => true,
    'message' => "DIAGNOSIS SEARCH SUCCESFULLY",
    'data' => $fetchData
];

end:
echo json_encode($response);
?>