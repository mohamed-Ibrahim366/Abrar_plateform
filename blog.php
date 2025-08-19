<?php
require 'db.php';
// session_start();

// Current user info
$userId = $_SESSION['user']['id'] ?? 0;
$role   = $_SESSION['user']['role'] ?? '';

// ──────────── HANDLE ACTIONS ────────────────────────────

// A) Delete Post
if (isset($_GET['delete_id']) && $userId) {
    $del = (int)$_GET['delete_id'];
    $r = $conn->query("SELECT user_id, media FROM posts WHERE id=$del")->fetch_assoc();
    if ($r && ($r['user_id']==$userId || $role==='admin')) {
        // delete media file
        if ($r['media'] && file_exists($r['media'])) {
            unlink($r['media']);
        }
        $conn->query("DELETE FROM comments WHERE post_id=$del");
        $conn->query("DELETE FROM likes    WHERE post_id=$del");
        $conn->query("DELETE FROM posts    WHERE id=$del");
    }
    header('Location: blog.php');
    exit;
}

// B) Like/Unlike
if (isset($_GET['like_id']) && $userId) {
    $pid = (int)$_GET['like_id'];
    $exists = $conn->query("SELECT 1 FROM likes WHERE post_id=$pid AND user_id=$userId")->num_rows;
    if ($exists) {
        $conn->query("DELETE FROM likes WHERE post_id=$pid AND user_id=$userId");
    } else {
        $conn->query("INSERT INTO likes (post_id,user_id) VALUES ($pid,$userId)");
    }
    header('Location: blog.php');
    exit;
}

// C) New Post
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['new_post'])) {
    $content = $conn->real_escape_string($_POST['content']);
    $mediaPath = null;
    // Handle optional media upload
    if (!empty($_FILES['media']['name']) && $_FILES['media']['error']===UPLOAD_ERR_OK) {
        $dir = 'uploads/posts/'; 
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        $fname = time().'-'.basename($_FILES['media']['name']);
        $target = $dir.$fname;
        if (move_uploaded_file($_FILES['media']['tmp_name'], $target)) {
            $mediaPath = $conn->real_escape_string($target);
        }
    }
    if ($content!=='') {
        $conn->query("
          INSERT INTO posts (user_id,content,media,created_at)
          VALUES ($userId,'$content',".($mediaPath? "'$mediaPath'" : "NULL").",NOW())
        ");
    }
    header('Location: blog.php');
    exit;
}

// D) Edit Post (inline)
$editingId = $_GET['edit_id'] ?? 0;
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['edit_post'])) {
    $eid        = (int)$_POST['edit_post_id'];
    $newContent = $conn->real_escape_string($_POST['edit_content']);
    $r = $conn->query("SELECT user_id, media FROM posts WHERE id=$eid")->fetch_assoc();
    if ($r && ($r['user_id']==$userId || $role==='admin')) {
        // optional new media
        $mediaPath = $r['media'];
        if (!empty($_FILES['media']['name']) && $_FILES['media']['error']===UPLOAD_ERR_OK) {
            // remove old
            if ($mediaPath && file_exists($mediaPath)) unlink($mediaPath);
            $dir = 'uploads/posts/';
            if (!is_dir($dir)) mkdir($dir, 0777, true);
            $fname = time().'-'.basename($_FILES['media']['name']);
            $target = $dir.$fname;
            if (move_uploaded_file($_FILES['media']['tmp_name'], $target)) {
                $mediaPath = $conn->real_escape_string($target);
            }
        }
        $conn->query("
          UPDATE posts
          SET content='$newContent',
              media=".($mediaPath? "'$mediaPath'" : "NULL")."
          WHERE id=$eid
        ");
    }
    header('Location: blog.php');
    exit;
}

// E) New Comment
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['new_comment'])) {
    $pid     = (int)$_POST['comment_post_id'];
    $comm    = $conn->real_escape_string($_POST['comment_content']);
    if ($comm!=='') {
        $conn->query("INSERT INTO comments (user_id,post_id,content,created_at) VALUES ($userId,$pid,'$comm',NOW())");
    }
    header('Location: blog.php');
    exit;
}

// ──────────── FETCH POSTS ─────────────────────────────
$posts = $conn->query("
  SELECT p.*, u.username,
    (SELECT COUNT(*) FROM likes WHERE post_id=p.id) AS like_count,
    (SELECT COUNT(*) FROM comments WHERE post_id=p.id) AS comment_count,
    EXISTS(SELECT 1 FROM likes WHERE post_id=p.id AND user_id=$userId) AS liked
  FROM posts p
  JOIN users u ON p.user_id=u.id
  ORDER BY p.created_at DESC
");

include 'layouts/header.php';
?>
<div class="max-w-2xl mx-auto px-4">
<h2 class="text-2xl font-semibold mb-6">Blog Feed</h2>

<?php if ($userId): ?>
<form method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow mb-6">
  <textarea name="content" required placeholder="What's on your mind?"
            class="w-full p-2 border rounded mb-2"></textarea>
  <input type="file" name="media" accept="image/*,video/*,audio/*" class="mb-2">
  <button name="new_post" class="bg-teal-600 text-white px-4 py-2 rounded">Post</button>
</form>
<?php endif; ?>

<?php while($row = $posts->fetch_assoc()): ?>
<article class="bg-white p-4 rounded shadow mb-6">
  <header class="flex justify-between items-center mb-2">
    <div class="text-sm text-gray-600">
      <span class="font-semibold"><?= htmlspecialchars($row['username']) ?></span>
      <time>· <?= $row['created_at'] ?></time>
    </div>
    <?php if ($userId && ($row['user_id']==$userId || $role==='admin')): ?>
    <div class="space-x-2 text-sm">
      <a href="?edit_id=<?= $row['id'] ?>" class="text-blue-600 hover:underline">Edit</a>
      <a href="?delete_id=<?= $row['id'] ?>"
         onclick="return confirm('Delete this post?')"
         class="text-red-600 hover:underline">Delete</a>
    </div>
    <?php endif; ?>
  </header>

  <?php if ($editingId == $row['id']): ?>
    <form method="POST" enctype="multipart/form-data" class="mb-4">
      <textarea name="edit_content" required class="w-full p-2 border rounded mb-2"><?= htmlspecialchars($row['content']) ?></textarea>
      <input type="file" name="media" accept="image/*,video/*,audio/*" class="mb-2">
      <div class="flex justify-between">
        <button name="edit_post" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 text-sm">Save</button>
        <a href="blog.php" class="text-gray-600 hover:underline text-sm">Cancel</a>
      </div>
      <input type="hidden" name="edit_post_id" value="<?= $row['id'] ?>">
    </form>
  <?php else: ?>
    <?php if ($row['media']): 
      $ext = strtolower(pathinfo($row['media'], PATHINFO_EXTENSION));
      if (in_array($ext, ['jpg','png','gif'])): ?>
        <img src="<?= htmlspecialchars($row['media']) ?>" class="w-full mb-2 rounded">
      <?php elseif (in_array($ext, ['mp4','webm'])): ?>
        <video controls class="w-full mb-2">
          <source src="<?= htmlspecialchars($row['media']) ?>" type="video/<?= $ext ?>">
        </video>
      <?php elseif (in_array($ext, ['mp3','wav'])): ?>
        <audio controls class="w-full mb-2">
          <source src="<?= htmlspecialchars($row['media']) ?>" type="audio/<?= $ext ?>">
        </audio>
      <?php endif; ?>
    <?php endif; ?>
    <p class="mb-4"><?= nl2br(htmlspecialchars($row['content'])) ?></p>
  <?php endif; ?>

  <div class="flex items-center space-x-4 text-sm mb-4">
    <?php if ($userId): ?>
    <a href="?like_id=<?= $row['id'] ?>"
       class="flex items-center space-x-1 hover:underline <?= $row['liked'] ? 'text-red-600' : 'text-gray-600' ?>">
      <span><?= $row['liked'] ? '♥' : '♡' ?></span>
      <span><?= $row['like_count'] ?> Like<?= $row['like_count']!=1?'s':'' ?></span>
    </a>
    <?php else: ?>
    <span class="text-gray-600"><?= $row['like_count'] ?> Like<?= $row['like_count']!=1?'s':'' ?></span>
    <?php endif; ?>
    <span class="text-gray-600"><?= $row['comment_count'] ?> Comment<?= $row['comment_count']!=1?'s':'' ?></span>
  </div>

  <!-- Comments -->
  <?php
    $comments = $conn->query("
      SELECT c.*, u.username
      FROM comments c
      JOIN users u ON c.user_id=u.id
      WHERE c.post_id={$row['id']}
      ORDER BY c.created_at ASC
    ");
  ?>
  <?php while($c = $comments->fetch_assoc()): ?>
    <div class="border-t pt-2 mb-2">
      <p class="text-sm text-gray-700">
        <strong><?= htmlspecialchars($c['username']) ?>:</strong>
        <?= nl2br(htmlspecialchars($c['content'])) ?>
      </p>
      <time class="text-xs text-gray-500"><?= $c['created_at'] ?></time>
    </div>
  <?php endwhile; ?>

  <?php if ($userId): ?>
  <form method="POST" class="mt-2">
    <textarea name="comment_content" required placeholder="Write a comment..."
      class="w-full p-2 border rounded mb-2 text-sm"></textarea>
    <div class="flex justify-end">
      <button name="new_comment" class="bg-gray-700 text-white px-3 py-1 rounded hover:bg-gray-800 text-sm">Comment</button>
    </div>
    <input type="hidden" name="comment_post_id" value="<?= $row['id'] ?>">
  </form>
  <?php endif; ?>
</article>
<?php endwhile; ?>
  </div>
<?php include 'layouts/footer.php'; ?>
