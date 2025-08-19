<?php
// session_start();
require 'db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $u = $conn->real_escape_string($_POST['username']);
  $p = $_POST['password'];

  $res = $conn->query("SELECT * FROM users WHERE username='$u'");
  if ($user = $res->fetch_assoc()) {
    if (password_verify($p, $user['password'])) {
      // remove password hash before storing in session:
      unset($user['password']);
      $_SESSION['user'] = $user;
      header('Location: blog.php');
      exit;
    }
  }
  $error = 'Invalid username or password.';
}

include 'layouts/header.php';
?>

<div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow mt-12">
  <h1 class="text-2xl font-semibold mb-6 text-center">Login</h1>

  <?php if ($error): ?>
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
      <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </div>
  <?php endif; ?>

  <form method="POST" class="space-y-4">
    <div>
      <label for="username" class="block mb-1">Username</label>
      <input
        id="username"
        name="username"
        type="text"
        required
        class="w-full p-2 border rounded focus:outline-none focus:ring"
      />
    </div>

    <div>
      <label for="password" class="block mb-1">Password</label>
      <input
        id="password"
        name="password"
        type="password"
        required
        class="w-full p-2 border rounded focus:outline-none focus:ring"
      />
    </div>

    <button
      type="submit"
      class="w-full bg-teal-600 text-white py-2 rounded hover:bg-teal-700 transition"
    >
      Login
    </button>
  </form>

  <p class="text-sm text-center mt-4">
    Don’t have an account?
    <a href="register.php" class="text-teal-600 hover:underline">Register here</a>
  </p>
</div>

<?php include 'layouts/footer.php'; ?>
