<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $type = $_POST['type'];
    $description = $_POST['description'];
    $uploadDir = 'uploads/mediagallary/';
    $fileName = basename($_FILES['media']['name']);
    $targetFile = $uploadDir . $fileName;

    if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);

    if (move_uploaded_file($_FILES['media']['tmp_name'], $targetFile)) {
        $stmt = $conn->prepare("INSERT INTO media (title, type, file, description) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $title, $type, $targetFile, $description);
        $stmt->execute();
        header("Location: index.php?msg=uploaded");
        exit();
    } else {
        echo "Upload failed.";
    }
}
?>
