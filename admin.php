<?php
require 'db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role']!=='admin') {
  die('Admins only');
}
include 'layouts/header.php';

$users = $conn->query("SELECT id,username,role FROM users");
$posts = $conn->query("
  SELECT p.*, u.username
  FROM posts p JOIN users u ON p.user_id=u.id
  ORDER BY p.created_at DESC
");
?>

<div class="space-y-6">
  <h2 class="text-2xl font-semibold">Admin Dashboard</h2>

  <section class="bg-white p-4 rounded shadow">
    <h3 class="font-bold mb-2">Users</h3>
    <ul class="list-disc list-inside">
      <?php while($u=$users->fetch_assoc()): ?>
        <li><?= htmlspecialchars($u['username']) ?> — <?= $u['role'] ?></li>
      <?php endwhile; ?>
    </ul>
  </section>

  <section class="bg-white p-4 rounded shadow">
    <h3 class="font-bold mb-2">All Posts</h3>
    <?php while($p=$posts->fetch_assoc()): ?>
      <div class="mb-4">
        <strong><?= htmlspecialchars($p['username']) ?></strong>:
        <span><?= nl2br(htmlspecialchars($p['content'])) ?></span>
        <em class="block text-gray-500 text-sm"><?= $p['created_at'] ?></em>
      </div>
    <?php endwhile; ?>
  </section>
</div>

<?php include 'layouts/footer.php'; ?>
