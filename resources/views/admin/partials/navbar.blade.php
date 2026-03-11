<nav id="admin-navbar" class="fixed top-0 left-0 w-full h-16 bg-gray-900 text-white shadow-md z-50">
  <div class="max-w-7xl mx-auto px-6 h-full flex items-center justify-between">
    
    <!-- Left: Admin Links -->
    <div class="flex items-center gap-8 font-medium">
      <span class="text-lg font-semibold tracking-wide">Admin Panel</span>
      <a href="#dashboard" class="hover:text-gray-300">Dashboard</a>
      <a href="#users" class="hover:text-gray-300">Users</a>
      <a href="#reports" class="hover:text-gray-300">Reports</a>
      <a href="#settings" class="hover:text-gray-300">Settings</a>
    </div>

    <!-- Right: Auth Buttons -->
    <div class="flex items-center gap-4">
      <a href="/login" 
         class="px-4 py-2 border border-white rounded-md hover:bg-white hover:text-gray-900 transition">
        Sign In
      </a>
      <a href="/register" 
         class="px-4 py-2 bg-sky-600 rounded-md hover:bg-sky-500 transition">
        Sign Up
      </a>
    </div>

  </div>
</nav>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const navbar = document.getElementById('admin-navbar');

    window.addEventListener('scroll', () => {
      navbar.classList.toggle('bg-gray-800', window.scrollY > 40);
      navbar.classList.toggle('bg-gray-900', window.scrollY <= 40);
    });
  });
</script>