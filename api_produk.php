
<?php
include 'koneksi.php';

header('Content-Type: application/json');

$query = mysqli_query($conn, "SELECT * FROM althof ORDER BY id DESC");

if (!$query) {
    http_response_code(500);
    echo json_encode([
        "error" => mysqli_error($conn)
    ]);
    exit;
}

$data = mysqli_fetch_all($query, MYSQLI_ASSOC);

echo json_encode($data);

mysqli_close($conn);
?>
