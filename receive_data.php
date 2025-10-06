<?php
header("Content-Type: application/json");

// Set an absolute log path
$log_file = __DIR__ . "/device_log.txt";

// 1️⃣ Confirm script runs
file_put_contents($log_file, "PHP script started at " . date('Y-m-d H:i:s') . "\n", FILE_APPEND);

// 2️⃣ Capture raw POST data
$input = file_get_contents("php://input");
file_put_contents($log_file, "Raw Input: " . $input . "\n", FILE_APPEND);

$data = json_decode($input, true);
file_put_contents($log_file, "Decoded Data: " . print_r($data, true) . "\n", FILE_APPEND);

// 3️⃣ Connect to MySQL (update with your InfinityFree credentials)
$servername = "sql111.infinityfree.com"; // replace XXX with your actual server number
$username   = "if0_40099444";   // your MySQL username
$password   = "Nkw2r0kXXFFr";   // your MySQL password
$dbname     = "if0_40099444_face_data_db"; // your database name

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    file_put_contents($log_file, "DB Error: " . $conn->connect_error . "\n", FILE_APPEND);
    echo json_encode(["code" => 500, "desc" => "DB Connection Failed"]);
    exit;
}
file_put_contents($log_file, "DB Connected Successfully\n", FILE_APPEND);

// 4️⃣ Try inserting
if (isset($data['info'])) {
    $info = $data['info'];

    $stmt = $conn->prepare("INSERT INTO face_logs (device_id, person_id, name, result, capture_time, image) VALUES (?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        file_put_contents($log_file, "Prepare Failed: " . $conn->error . "\n", FILE_APPEND);
    } else {
        $stmt->bind_param("ssssss",
            $info['DeviceID'],
            $info['PersonID'],
            $info['Name'],
            $info['Result'],
            $info['CaptureTime'],
            $info['Image']
        );
        if (!$stmt->execute()) {
            file_put_contents($log_file, "Execute Failed: " . $stmt->error . "\n", FILE_APPEND);
        } else {
            file_put_contents($log_file, "✅ Data Inserted Successfully\n", FILE_APPEND);
        }
        $stmt->close();
    }
} else {
    file_put_contents($log_file, "⚠️ No 'info' section found in JSON\n", FILE_APPEND);
}

$conn->close();
echo json_encode(["code" => 200, "desc" => "OK"]);
?>
