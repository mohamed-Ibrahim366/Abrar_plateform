<?php
// session_start();
require 'db.php';

$reciterName = "Mohamed siddiq al-minshawi";
$reciterBio = "Mohamed siddiq al-minshawi is a renowned Quran reciter known for his beautiful voice and deep understanding of the Quran.";

$limit = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$filter = $_GET['type'] ?? 'all';
$search = $_GET['q'] ?? '';
$where = "WHERE 1";
if ($filter !== 'all') $where .= " AND type='$filter'";
if (!empty($search)) $where .= " AND title LIKE '%$search%'";

$totalRes = $conn->query("SELECT COUNT(*) as total FROM media $where");
$total = $totalRes->fetch_assoc()['total'];
$pages = ceil($total / $limit);

$res = $conn->query("SELECT * FROM media $where ORDER BY uploaded_at DESC LIMIT $offset, $limit");

include 'layouts/header.php';

?>


<main class="container mx-auto p-6">
  <header class="text-center mb-10">
    <h1 class="text-3xl font-bold text-teal-700"><?= $reciterName ?>'s Media Gallery</h1>
    <p class="mt-2 italic text-gray-600"><?= $reciterBio ?></p>
  </header>

  <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
    <section class="bg-white shadow p-6 rounded-lg mb-10">
      <h2 class="text-xl font-semibold mb-4">Upload New Media</h2>
      <form action="upload.php" method="post" enctype="multipart/form-data" class="space-y-4">
        <input type="text" name="title" placeholder="Title" required class="w-full p-2 border rounded">
        <select name="type" class="w-full p-2 border rounded">
          <option value="audio">Audio</option>
          <option value="video">Video</option>
          <option value="image">Image</option>
        </select>
        <input type="file" name="media" required class="w-full p-2 border rounded">
        <input type="text" name="description" placeholder="Description" class="w-full p-2 border rounded">
        <button type="submit" class="bg-teal-600 text-white px-4 py-2 rounded hover:bg-teal-700">Upload</button>
      </form>
    </section>
  <?php endif; ?>

  <section class="flex flex-col md:flex-row items-center justify-between gap-4 mb-6">
    <form method="GET" class="flex items-center gap-2">
      <select name="type" class="p-2 border rounded">
        <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>All</option>
        <option value="audio" <?= $filter === 'audio' ? 'selected' : '' ?>>Audio</option>
        <option value="video" <?= $filter === 'video' ? 'selected' : '' ?>>Video</option>
        <option value="image" <?= $filter === 'image' ? 'selected' : '' ?>>Image</option>
      </select>
      <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search..." class="p-2 border rounded">
      <button class="bg-gray-700 text-white px-3 py-2 rounded hover:bg-gray-800">Go</button>
    </form>
    <p class="text-gray-600">Total Media: <?= $total ?></p>
  </section>

  <section class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
    <?php while ($row = $res->fetch_assoc()): ?>
      <div class="bg-white shadow rounded-lg overflow-hidden p-4">
        <h3 class="text-lg font-bold text-teal-700 mb-2"><?= $row['title'] ?></h3>
        <p class="text-sm text-gray-600 mb-3"><?= $row['description'] ?></p>

        <?php if ($row['type'] == 'audio'): ?>
          <audio controls class="w-full mb-2">
            <source src="<?= $row['file'] ?>" type="audio/mpeg">
          </audio>

        <?php elseif ($row['type'] == 'video'): ?>
          <div class="w-full aspect-video overflow-hidden rounded mb-2 bg-gray-200">
            <video controls class="w-full h-full object-cover">
              <source src="<?= $row['file'] ?>" type="video/mp4">
            </video>
          </div>

        <?php elseif ($row['type'] == 'image'): ?>
          <!-- Lightbox with Alpine.js -->
          <div x-data="{ open: false }" class="relative">
            <div class="w-full aspect-video overflow-hidden rounded bg-gray-200 cursor-pointer" @click="open = true">
              <img src="<?= $row['file'] ?>" alt="<?= $row['title'] ?>"
                   onerror="this.src='placeholder.jpg'"
                   class="w-full h-full object-contain transition duration-300 transform hover:scale-105">
            </div>

            <div x-show="open"
                 x-transition
                 class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50"
                 @click.self="open = false"
                 style="display: none;">
              <div class="relative p-4 bg-white rounded max-w-4xl w-full max-h-[90vh] overflow-auto">
                <button @click="open = false" class="absolute top-2 right-2 text-black text-xl font-bold">&times;</button>
                <img src="<?= $row['file'] ?>" alt="<?= $row['title'] ?>" class="w-full h-auto rounded">
              </div>
            </div>
          </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
          <div class="flex justify-between text-sm mt-3">
            <a href="edit.php?id=<?= $row['id'] ?>" class="text-blue-600 hover:underline">Edit</a>
            <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this media?')" class="text-red-600 hover:underline">Delete</a>
          </div>
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
  </section>

  <?php if ($pages > 1): ?>
    <nav class="mt-10 flex justify-center space-x-2">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <a href="?page=<?= $i ?>&type=<?= $filter ?>&q=<?= urlencode($search) ?>"
           class="px-3 py-1 rounded border <?= $i == $page ? 'bg-teal-600 text-white' : 'bg-white text-gray-800 hover:bg-gray-100' ?>">
          <?= $i ?>
        </a>
      <?php endfor; ?>
    </nav>
  <?php endif; ?>
</main>
</body>
</html>
