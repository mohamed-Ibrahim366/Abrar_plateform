<?php
// session_start();
require 'db.php';

if (!isset($_SESSION['error'])) {
  $_SESSION['error'] = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $conn->real_escape_string(trim($_POST['username']));
  $email = $conn->real_escape_string(trim($_POST['email']));
  $password = $_POST['password'];
  $confirm  = $_POST['confirm_password'];

  // Basic validation
  if ($password !== $confirm) {
    $_SESSION['error'] = 'Passwords do not match.';
  } else {
    // Check for existing user/email
    $check = $conn->query("SELECT id FROM users WHERE username='$username' OR email='$email'");
    if ($check->num_rows > 0) {
      $_SESSION['error'] = 'Username or email already taken.';
    } else {
      // Insert new user
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $conn->query("INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hash')");
      header('Location: login.php');
      exit;
    }
  }

  header('Location: register.php');
  exit;
}

include 'layouts/header.php';
?>

<div class="max-w-md w-full mx-auto mt-12 bg-white p-8 rounded-lg shadow">
  <h1 class="text-2xl font-semibold mb-6 text-center">Register</h1>

  <?php if (!empty($_SESSION['error'])): ?>
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
      <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>
    </div>
    <?php $_SESSION['error'] = ''; ?>
  <?php endif; ?>

  <form method="POST" class="space-y-4">
    <div>
      <label for="username" class="block mb-1">Username <span style='color:red'>*</span> </label>
      <input id="username" name="username" type="text" required class="w-full p-2 border rounded focus:outline-none focus:ring" />
    </div>

    <div>
      <label for="email" class="block mb-1">Email <span style='color:red'>*</span> </label>
      <input id="email" name="email" type="email" required class="w-full p-2 border rounded focus:outline-none focus:ring" />
    </div>

    <div>
      <label for="password" class="block mb-1">Password <span style='color:red'>*</span> </label>
      <input id="password" name="password" type="password" required class="w-full p-2 border rounded focus:outline-none focus:ring" />
    </div>

    <div>
      <label for="confirm_password" class="block mb-1">Confirm Password <span style='color:red'>*</span> </label>
      <input id="confirm_password" name="confirm_password" type="password" required class="w-full p-2 border rounded focus:outline-none focus:ring" />
    </div>

    <button type="submit" class="w-full bg-teal-600 hover:bg-teal-700 text-white py-2 rounded transition">
      Register
    </button>
  </form>

  <p class="text-sm text-center mt-4">
    Already have an account?
    <a href="login.php" class="text-teal-600 hover:underline">Login here</a>
  </p>
</div>

<?php include 'layouts/footer.php'; ?>
