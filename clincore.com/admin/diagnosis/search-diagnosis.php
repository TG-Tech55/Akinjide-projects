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


$searchdiagnosisQuery = mysqli_query($conn, "SELECT diagnosis_tab.*, status_tab.status_name FROM diagnosis_tab, status_tab WHERE diagnosis_tab.status_id = status_tab.status_id AND (diagnosis_tab.diagnosis_id LIKE '%$searchContent%')") or die(mysqli_error($conn));

if (mysqli_num_rows($searchdiagnosisQuery) == 0) {
    $response = [
        'success' => false,
        'message' => "NO DIAGNOSIS FOUND"
    ];
    goto end;
}

$fetchData = mysqli_fetch_all($searchdiagnosisQuery, MYSQLI_ASSOC);

$response = [
    'success' => true,
    'message' => "DIAGNOSIS SEARCH SUCCESFULLY",
    'data' => $fetchData
];

end:
echo json_encode($response);
?>