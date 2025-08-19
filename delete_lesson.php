<?php
// delete_lesson.php
require 'db.php';

// Admin check
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die('Access denied');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch lesson for confirmation
$res = $conn->query("SELECT title FROM lessons WHERE id=$id");
if (!$res->num_rows) {
    header('Location: lessons.php');
    exit();
}
$lesson = $res->fetch_assoc();

// If confirmed, delete and redirect
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn->query("DELETE FROM lessons WHERE id=$id");
    header('Location: lessons.php');
    exit();
}

include 'header.php';
?>

<div class="max-w-md mx-auto mt-20 p-6 bg-white rounded-lg shadow">
  <h1 class="text-2xl font-bold text-red-600 mb-4">Delete Lesson</h1>
  <p class="mb-6">
    Are you sure you want to delete the lesson
    <strong><?= htmlspecialchars($lesson['title']) ?></strong>?
  </p>
  <form method="POST" class="flex justify-between">
    <a href="lessons.php" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
      Cancel
    </a>
    <button type="submit"
            class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
      Yes, Delete
    </button>
  </form>
</div>

<?php include 'footer.php'; ?>
