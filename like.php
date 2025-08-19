<?php
require 'db.php';
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
$post_id = (int)$_GET['post_id'];
$user_id = $_SESSION['user']['id'];

// check if already liked
$res = $conn->query("
  SELECT id FROM likes
  WHERE post_id=$post_id AND user_id=$user_id
");
if ($res->num_rows) {
    // unlike
    $conn->query("
      DELETE FROM likes
      WHERE post_id=$post_id AND user_id=$user_id
    ");
} else {
    // like
    $conn->query("
      INSERT INTO likes (post_id, user_id)
      VALUES ($post_id, $user_id)
    ");
}
header('Location: blog.php');
exit;
