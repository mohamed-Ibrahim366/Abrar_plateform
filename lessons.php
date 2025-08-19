<?php
// lessons.php
require 'db.php';
// session_start();
include 'layouts/header.php';

$isAdmin       = isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
$playlistId    = isset($_GET['playlist_id'])   ? (int)$_GET['playlist_id']     : 0;
$error         = '';

// ── Handle Create Playlist ─────────────────────────────────
if ($isAdmin && isset($_POST['create_playlist'])) {
    $name = $conn->real_escape_string(trim($_POST['playlist_name']));
    if ($name !== '') {
        $conn->query("INSERT INTO playlists (name) VALUES ('$name')");
        header('Location: lessons.php');
        exit;
    } else {
        $error = "Playlist name cannot be empty.";
    }
}

// ── Handle Create Lesson ───────────────────────────────────
if ($isAdmin && isset($_POST['create_lesson'])) {
    $title    = $conn->real_escape_string(trim($_POST['title']));
    $content  = $conn->real_escape_string(trim($_POST['content']));
    $choice   = $_POST['media_choice'];            // 'upload' or 'url'
    $videoUrl = $conn->real_escape_string(trim($_POST['video_url'] ?? ''));
    $pid      = (int)$_POST['playlist_id'];

    // Validate title/content
    if ($title === '' || $content === '') {
        $error = "Title and content are required.";
    }

    // Handle media input
    $filePath = null;
    if (!$error) {
        if ($choice === 'upload') {
            if (!isset($_FILES['media']) || $_FILES['media']['error'] !== UPLOAD_ERR_OK) {
                $error = "Please upload a media file.";
            } else {
                $dir     = 'uploads/lessons/';
                if (!is_dir($dir)) mkdir($dir, 0777, true);
                $name    = time() . '-' . basename($_FILES['media']['name']);
                $target  = $dir . $name;
                if (move_uploaded_file($_FILES['media']['tmp_name'], $target)) {
                    $filePath = $conn->real_escape_string($target);
                } else {
                    $error = "Failed to save uploaded file.";
                }
            }
        } else {
            // URL chosen
            if ($videoUrl === '') {
                $error = "Please provide a video URL.";
            } else {
                $filePath = ''; // no upload
            }
        }
    }

    // Insert if no error
    if (!$error) {
        $stmt = $conn->prepare("
          INSERT INTO lessons (title, content, file, video_url)
          VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("ssss", $title, $content, $filePath, $videoUrl);
        $stmt->execute();
        $lessonId = $stmt->insert_id;
        $stmt->close();

        // Link to playlist
        if ($lessonId && $pid) {
            $conn->query("
              INSERT INTO playlist_lessons (playlist_id, lesson_id)
              VALUES ($pid, $lessonId)
            ");
        }

        header("Location: lessons.php?playlist_id=$pid");
        exit;
    }
}

// ── Handle Delete Lesson ───────────────────────────────────
if ($isAdmin && isset($_GET['delete_lesson_id'])) {
    $del = (int)$_GET['delete_lesson_id'];
    $conn->query("DELETE FROM playlist_lessons WHERE lesson_id=$del");
    $conn->query("DELETE FROM lessons WHERE id=$del");
    header("Location: lessons.php?playlist_id=$playlistId");
    exit;
}

// ── Handle Delete Playlist ─────────────────────────────────
if ($isAdmin && isset($_GET['delete_playlist_id'])) {
    $delp = (int)$_GET['delete_playlist_id'];
    $conn->query("DELETE FROM playlist_lessons WHERE playlist_id=$delp");
    $conn->query("DELETE FROM playlists WHERE id=$delp");
    header("Location: lessons.php");
    exit;
}

// ── Fetch Playlists ───────────────────────────────────────
$plRes     = $conn->query("SELECT * FROM playlists ORDER BY name");
$playlists = $plRes->fetch_all(MYSQLI_ASSOC);

// ── Fetch Lessons in Selected Playlist ────────────────────
$lessons = [];
if ($playlistId) {
    $ls = $conn->prepare("
      SELECT l.* 
      FROM lessons l
      JOIN playlist_lessons pl ON l.id = pl.lesson_id
      WHERE pl.playlist_id = ?
      ORDER BY l.created_at DESC
    ");
    $ls->bind_param("i", $playlistId);
    $ls->execute();
    $lessons = $ls->get_result()->fetch_all(MYSQLI_ASSOC);
    $ls->close();
}
?>

<div class="flex space-x-8">
  <!-- Sidebar: Playlists -->
  <aside class="w-64 bg-gray-100 p-4 rounded shadow">
    <h2 class="text-xl font-semibold mb-4">Playlists</h2>
    <ul class="space-y-2">
      <?php foreach ($playlists as $pl): ?>
      <li class="flex items-center justify-between">
        <a href="lessons.php?playlist_id=<?= $pl['id'] ?>"
           class="block px-3 py-2 rounded hover:bg-gray-200 <?= $playlistId===$pl['id']?'bg-gray-200 font-bold':'' ?>">
          <?= htmlspecialchars($pl['name']) ?>
        </a>
        <?php if ($isAdmin): ?>
          <a href="lessons.php?delete_playlist_id=<?= $pl['id'] ?>"
             onclick="return confirm('Delete this playlist?')"
             class="text-red-600 text-sm">×</a>
        <?php endif; ?>
      </li>
      <?php endforeach; ?>
    </ul>

    <?php if ($isAdmin): ?>
    <form method="POST" class="mt-6 space-y-2">
      <input type="text" name="playlist_name" required
             class="w-full p-2 border rounded"
             placeholder="New Playlist Name">
      <button name="create_playlist" value="1"
              class="w-full bg-teal-600 text-white py-2 rounded hover:bg-teal-700">
        Create Playlist
      </button>
      <?php if ($error): ?>
        <p class="text-red-600 mt-2"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>
    </form>
    <?php endif; ?>
  </aside>

  <!-- Main: Lessons -->
  <main class="flex-1 space-y-8">
    <h1 class="text-3xl font-bold text-teal-700">Lessons</h1>

    <?php if ($playlistId && $isAdmin): ?>
    <!-- Admin: Create Lesson -->
    <section class="bg-white p-6 rounded shadow">
      <h2 class="text-2xl font-semibold mb-4">Add New Lesson</h2>
      <form method="POST" enctype="multipart/form-data" class="space-y-4">
        <input type="hidden" name="create_lesson" value="1">
        <input type="hidden" name="playlist_id" value="<?= $playlistId ?>">

        <div>
          <label class="block font-medium mb-1">Title</label>
          <input name="title" required class="w-full p-2 border rounded" placeholder="Lesson Title">
        </div>
        <div>
          <label class="block font-medium mb-1">Content</label>
          <textarea name="content" required class="w-full p-2 border rounded h-24" placeholder="Lesson Content"></textarea>
        </div>

        <div>
          <label class="block font-medium mb-1">Media Choice</label>
          <select name="media_choice" id="media_choice" class="w-full p-2 border rounded" onchange="toggleMediaInputs()">
            <option value="upload">Upload File</option>
            <option value="url">Video URL</option>
          </select>
        </div>

        <div id="upload_input" class="space-y-1">
          <label class="block font-medium mb-1">Upload Media *</label>
          <input type="file" name="media" accept="audio/*,video/*,image/*" class="w-full p-2 border rounded">
        </div>

        <div id="url_input" class="hidden space-y-1">
          <label class="block font-medium mb-1">Video URL *</label>
          <input name="video_url" type="url" class="w-full p-2 border rounded" placeholder="https://…">
        </div>

        <button type="submit"
                class="bg-teal-600 text-white px-4 py-2 rounded hover:bg-teal-700">
          Create Lesson
        </button>
        <?php if (!empty($error)): ?>
          <p class="text-red-600 mt-2"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
      </form>
    </section>
    <?php endif; ?>

    <!-- Lessons List -->
    <?php if (!$playlistId): ?>
      <p class="text-gray-600">Please select a playlist to view its lessons.</p>
    <?php elseif (empty($lessons)): ?>
      <p class="text-gray-600">No lessons in this playlist.</p>
    <?php else: ?>
      <div class="space-y-6">
        <?php foreach ($lessons as $lsn): ?>
        <article id="lesson-<?= $lsn['id'] ?>" class="bg-white p-6 rounded shadow">
          <header class="flex justify-between mb-3">
            <h2 class="text-xl font-bold"><?= htmlspecialchars($lsn['title']) ?></h2>
            <time class="text-sm text-gray-500"><?= $lsn['created_at'] ?></time>
          </header>

          <div class="prose mb-4"><?= nl2br(htmlspecialchars($lsn['content'])) ?></div>

 <?php if (!empty($lsn['file'])):
  $ext = strtolower(pathinfo($lsn['file'], PATHINFO_EXTENSION));
  if (in_array($ext, ['mp3','wav'])): ?>
    <audio controls class="w-95 mb-4">
      <source src="<?= htmlspecialchars($lsn['file']) ?>" type="audio/<?= $ext ?>">
    </audio>
  <?php elseif (in_array($ext, ['mp4','webm'])): ?>
    <video controls class="w-95 mb-4">
      <source src="<?= htmlspecialchars($lsn['file']) ?>" type="video/<?= $ext ?>">
    </video>
  <?php else: ?>
    <img src="<?= htmlspecialchars($lsn['file']) ?>" class="w-full mb-4 rounded">
  <?php endif;
endif; ?>


<?php if (!empty($lsn['video_url'])):
  $videoEmbedUrl = htmlspecialchars($lsn['video_url']);

  if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^\s&]+)/', $lsn['video_url'], $match)) {
      $videoId = $match[1];
      $videoEmbedUrl = "https://www.youtube.com/embed/" . htmlspecialchars($videoId);
  }
?>
  <div class="mb-4 w-1/2 relative" style="padding-top: 28.125%;"> <!-- Half container (16:9 * 0.5 height) -->
    <iframe class="absolute top-0 left-0 w-full h-full rounded"
            src="<?= $videoEmbedUrl ?>"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowfullscreen>
    </iframe>
  </div>
<?php endif; ?>



          <?php if ($isAdmin): ?>
          <div class="flex justify-end space-x-2">
            <a href="edit_lesson.php?id=<?= $lsn['id'] ?>"
                class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 text-sm">Edit</a>
            <a href="lessons.php?delete_lesson_id=<?= $lsn['id'] ?>&playlist_id=<?= $playlistId ?>"
                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm"
                onclick="return confirm('Delete this lesson?')">Delete</a>
          </div>
          <?php endif; ?>
        </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>
</div>

<script>
  function toggleMediaInputs() {
    const choice = document.getElementById('media_choice').value;
    document.getElementById('upload_input').classList.toggle('hidden', choice !== 'upload');
    document.getElementById('url_input').classList.toggle('hidden', choice !== 'url');
  }
  document.addEventListener('DOMContentLoaded', toggleMediaInputs);
</script>

<?php include 'layouts/footer.php'; ?>
