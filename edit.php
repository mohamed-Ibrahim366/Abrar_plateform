<?php
require 'db.php';
$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $type = $_POST['type'];
    $desc = $_POST['description'];
    $conn->query("UPDATE media SET title='$title', type='$type', description='$desc' WHERE id=$id");
    header("Location: index.php?msg=updated");
    exit();
}

$res = $conn->query("SELECT * FROM media WHERE id=$id");
$data = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Media</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

    <div class="max-w-xl mx-auto mt-16 p-8 bg-white rounded-lg shadow">
        <h1 class="text-2xl font-bold text-teal-700 mb-6">Edit Media</h1>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block font-semibold mb-1">Title</label>
                <input type="text" name="title" value="<?= htmlspecialchars($data['title']) ?>" required class="w-full p-2 border rounded">
            </div>

            <div>
                <label class="block font-semibold mb-1">Type</label>
                <select name="type" class="w-full p-2 border rounded">
                    <option value="audio" <?= $data['type'] == 'audio' ? 'selected' : '' ?>>Audio</option>
                    <option value="video" <?= $data['type'] == 'video' ? 'selected' : '' ?>>Video</option>
                    <option value="image" <?= $data['type'] == 'image' ? 'selected' : '' ?>>Image</option>
                </select>
            </div>

            <div>
                <label class="block font-semibold mb-1">Description</label>
                <input type="text" name="description" value="<?= htmlspecialchars($data['description']) ?>" class="w-full p-2 border rounded">
            </div>

            <div class="flex justify-between items-center mt-6">
                <a href="index.php" class="text-gray-600 hover:underline">← Back</a>
                <button type="submit" class="bg-teal-600 text-white px-4 py-2 rounded hover:bg-teal-700">Update</button>
            </div>
        </form>
    </div>

</body>
</html>
