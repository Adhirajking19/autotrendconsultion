<?php
// 1. Connection Details (From your Aiven Dashboard)
$host = 'mysql-autotrendforms-adhirajmadhannithya-eb04.i.aivencloud.com';
$port = 19761;
$db = 'defaultdb';
$user = 'avnadmin';
$pass = 'AVNS_WJ1QH6I_2-blRFVR_K6'; // Reveal this in Aiven and paste it

// 2. Connect to MySQL (SSL is required by Aiven)
$conn = mysqli_init();
mysqli_ssl_set($conn, NULL, NULL, NULL, NULL, NULL); // Basic SSL
if (!mysqli_real_connect($conn, $host, $user, $pass, $db, $port, NULL, MYSQLI_CLIENT_SSL)) {
    die(json_encode(["status" => "error", "message" => mysqli_connect_error()]));
}

// 3. Get Form Data
$data = json_decode(file_get_contents("php://input"), true);

// 4. Send to Table
$sql = "INSERT INTO consultations (name, contact, email, budget, segment, first_car, current_car, monthly_usage, driving_on, engine_type, enthusiast, experience, focus, car_in_mind, features, transmission, maintenance, location, appointment, charge_agreement) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "sssssssssssissssssss",
    $data['name'],
    $data['contact'],
    $data['email'],
    $data['budget'],
    $data['segment'],
    $data['first_car'],
    $data['current_car'],
    $data['usage'],
    $data['driving_on'],
    $data['engine_type'],
    $data['enthusiast'],
    $data['experience'],
    $data['focus'],
    $data['car_in_mind'],
    $data['features'],
    $data['transmission'],
    $data['maintenance'],
    $data['location'],
    $data['appointment'],
    $data['charge_agreement']
);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>