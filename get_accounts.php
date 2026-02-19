<?php
include 'auth.php';
include 'db.php';

$app_id = isset($_GET['app_id']) ? intval($_GET['app_id']) : 0;
$accounts = [];

if ($app_id > 0) {
    $res = mysqli_query($conn, "SELECT id, compte, role FROM app_details WHERE app_id = $app_id");
    while ($row = mysqli_fetch_assoc($res)) {
        $accounts[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($accounts);
?>