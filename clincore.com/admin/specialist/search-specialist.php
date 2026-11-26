<?php require_once __DIR__ . '/../../config/connection.php'; ?>

<?php
// DECLARATION OF VARIABLE
$searchContent = trim($_POST['searchContent']);

if ($searchContent == '') {
    $response = [
        'success' => false,
        'message' => "SEARCH CONTENT IS REQUIRED, Kindly fill in the search content to continue"
    ];
    goto end;
}


$searchspecialistQuery = mysqli_query($conn, "SELECT specialist_tab.*, department_tab.department_name FROM specialist_tab, department_tab WHERE specialist_tab.department_id = department_tab.department_id AND (specialist_tab.specialist_name LIKE '%$searchContent%' OR specialist_tab.specialist_id LIKE '%$searchContent%')") or die(mysqli_error($conn));

if (mysqli_num_rows($searchspecialistQuery) == 0) {
    $response = [
        'success' => false,
        'message' => "NO SPECIALIST FOUND"
    ];
    goto end;
}

$fetchData = mysqli_fetch_all($searchspecialistQuery, MYSQLI_ASSOC);

$response = [
    'success' => true,
    'message' => "SPECIALIST SEARCH SUCCESFULLY",
    'data' => $fetchData
];

end:
echo json_encode($response);
?>