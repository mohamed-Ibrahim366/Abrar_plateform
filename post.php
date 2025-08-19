<?php
require 'db.php';
include 'header.php';

if (!isset($_SESSION['user'])) {
  echo '<p class="text-center">Please <a href="login.php" class="text-teal-600">login</a> to post.</p>';
  include 'footer.php';
  exit;
}
?>
<form method="POST" action="blog.php" class="max-w-md mx-auto bg-white p-4 rounded shadow">
  <textarea name="content" required class="w-full h-32 p-2 border rounded mb-2"></textarea>
  <button class="bg-teal-600 text-white px-4 py-2 rounded">Submit</button>
</form>
<?php include 'footer.php'; ?>
