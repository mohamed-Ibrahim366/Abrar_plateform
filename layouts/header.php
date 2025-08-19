<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Abrar Platform</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <style>
    .dropdown-menu {
      transition: all 0.3s ease-in-out;
      transform-origin: top;
    }
  </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">
  <header class="bg-teal-800 text-white shadow-lg">
    <nav class="container mx-auto flex items-center justify-between p-4">
      <div class="text-2xl font-bold">
        <a href="index.php" class="hover:text-teal-200 transition">Abrar Platform</a>
      </div>
      <div class="flex items-center space-x-6">
        <a href="index.php" class="hover:text-teal-200 transition font-medium">Recitations</a>
        <a href=" <?php echo (empty($_SESSION['user']) ) ? 'login.php' : 'lessons.php'  ?>" class="hover:text-teal-200 transition font-medium">Lessons</a>
        <a href=" <?php echo (empty($_SESSION['user']) ) ? 'login.php' : 'blog.php'  ?>" class="hover:text-teal-200 transition font-medium">Blog</a>
        <?php if(isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
          <a href="admin.php" class="hover:text-teal-200 transition font-medium">Admin</a>
        <?php endif; ?>
        <div class="relative">
          <button id="userDropdown" class="flex items-center space-x-2 hover:text-teal-200 transition focus:outline-none">
            <span class="hover:text-teal-200 transition font-medium">
              <?php if(isset($_SESSION['user'])): ?>
                <?php echo $_SESSION['user']['username']; ?>
              <?php else: ?>
                Welcome
              <?php endif; ?>
            </span>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>
          <div id="dropdownMenu" class="dropdown-menu absolute right-0 mt-2 w-48 bg-white text-gray-800 rounded-lg shadow-lg hidden transform scale-y-0">
            <?php if(isset($_SESSION['user'])): ?>
              <a href="profile.php" class="block px-4 py-2 hover:bg-teal-100 rounded-lg">Profile</a>
              <a href="logout.php" class="block px-4 py-2 hover:bg-teal-100 rounded-lg">Logout</a>
            <?php else: ?>
              <a href="login.php" class="block px-4 py-2 hover:bg-teal-100 rounded-lg">Login</a>
              <a href="register.php" class="block px-4 py-2 hover:bg-teal-100 rounded-lg">Register</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </nav>
  </header>
  <main class="container mx-auto p-6">
    <!-- Main content goes here -->
  </main>
  <script>
    const userDropdown = document.getElementById('userDropdown');
    const dropdownMenu = document.getElementById('dropdownMenu');

    userDropdown.addEventListener('click', () => {
      dropdownMenu.classList.toggle('hidden');
      dropdownMenu.classList.toggle('scale-y-0');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
      if (!userDropdown.contains(e.target) && !dropdownMenu.contains(e.target)) {
        dropdownMenu.classList.add('hidden');
        dropdownMenu.classList.add('scale-y-0');
      }
    });
  </script>
</body>
</html>