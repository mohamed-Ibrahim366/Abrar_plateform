<?php
require 'db.php';
// must be logged in
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $post_id = (int)$_POST['post_id'];
    $content = $conn->real_escape_string($_POST['content']);
    $user_id = $_SESSION['user']['id'];
    $conn->query("
      INSERT INTO comments (post_id, user_id, content)
      VALUES ($post_id, $user_id, '$content')
    ");
}
header('Location: blog.php');
exit;
