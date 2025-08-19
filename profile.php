<?php
require 'db.php'; // Your DB connection

// Redirect to login if user is not authenticated
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
?>

<?php include 'layouts/header.php'; ?>

<div class="max-w-3xl mx-auto mt-12 p-6 bg-white shadow rounded">
  <h1 class="text-3xl font-bold text-teal-700 mb-6">My Profile</h1>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
      <p class="text-gray-600"><strong>Username:</strong></p>
      <p class="text-lg mb-4"><?= htmlspecialchars($user['username']) ?></p>

      <p class="text-gray-600"><strong>Email:</strong></p>
      <p class="text-lg mb-4"><?= htmlspecialchars($user['email']) ?></p>

      <p class="text-gray-600"><strong>Role:</strong></p>
      <p class="text-lg mb-4 capitalize"><?= htmlspecialchars($user['role']) ?></p>
    </div>

    <div>
      <?php if (isset($user['created_at'])): ?>
        <p class="text-gray-600"><strong>Joined:</strong></p>
        <p class="text-lg mb-4"><?= date('F j, Y', strtotime($user['created_at'])) ?></p>
      <?php endif; ?>

      <p class="text-gray-600"><strong>User ID:</strong></p>
      <p class="text-lg mb-4"><?= htmlspecialchars($user['id']) ?></p>
    </div>
  </div>

  <div class="mt-6">
    <a href="edit_profile.php" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
      Edit Profile
    </a>
    <a href="logout.php" class="ml-4 text-red-600 hover:underline">Logout</a>
  </div>
</div>

<?php include 'layouts/footer.php'; ?>