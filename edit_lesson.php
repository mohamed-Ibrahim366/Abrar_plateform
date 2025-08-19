<?php
// edit_lesson.php
require 'db.php';

// Admin check
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die('Access denied');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title     = $conn->real_escape_string($_POST['title']);
    $content   = $conn->real_escape_string($_POST['content']);
    $video_url = $conn->real_escape_string($_POST['video_url'] ?? '');
    $conn->query("
        UPDATE lessons
        SET title='$title', content='$content', video_url='$video_url'
        WHERE id=$id
    ");
    header('Location: lessons.php');
    exit();
}

// Fetch existing lesson
$res = $conn->query("SELECT * FROM lessons WHERE id=$id");
if (!$res->num_rows) {
    die('Lesson not found');
}
$lesson = $res->fetch_assoc();

include 'layouts/header.php';
?>

<div class="max-w-xl mx-auto mt-12 p-6 bg-white rounded-lg shadow">
  <h1 class="text-2xl font-bold text-teal-700 mb-6">Edit Lesson</h1>
  <form method="POST" class="space-y-4">
    <div>
      <label class="block font-medium mb-1">Title</label>
      <input name="title" value="<?= htmlspecialchars($lesson['title']) ?>" required
             class="w-full p-2 border rounded">
    </div>
    <div>
      <label class="block font-medium mb-1">Content</label>
      <textarea name="content" required
                class="w-full p-2 border rounded h-32"><?= htmlspecialchars($lesson['content']) ?></textarea>
    </div>
    <div>
      <label class="block font-medium mb-1">Video URL (optional)</label>
      <input name="video_url" value="<?= htmlspecialchars($lesson['video_url']) ?>"
             class="w-full p-2 border rounded"
             placeholder="https://…">
    </div>
    <div class="flex justify-between items-center mt-6">
      <a href="lessons.php" class="text-gray-600 hover:underline">← Cancel</a>
      <button type="submit"
              class="bg-teal-600 text-white px-4 py-2 rounded hover:bg-teal-700">
        Save Changes
      </button>
    </div>
  </form>
</div>

<?php include 'layouts/footer.php'; ?>
