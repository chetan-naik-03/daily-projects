<?php
include 'include/config.php';

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['name'])) {

    $name    = $data['name'];
    $email   = $data['email'];
    $number  = $data['number'];
    $subject = $data['subject'];
    $message = $data['message'];

    $stmt = $conn->prepare(
        "INSERT INTO contacts (name, email, number, subject, message)
         VALUES (?, ?, ?, ?, ?)"
    );

    // number should be string unless DB column is INT
    $stmt->bind_param("sssss", $name, $email, $number, $subject, $message);

    if ($stmt->execute()) {
        echo json_encode([
            "status" => "success",
            "message" => "Query sent successfully!"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Database error"
        ]);
    }

    $stmt->close();
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request"
    ]);
}
?>
