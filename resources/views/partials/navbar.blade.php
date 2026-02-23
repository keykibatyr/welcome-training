<nav id="navbar" class="fixed top-0 left-0 w-full h-20 bg-sky-600 text-white transition-colors duration-300 z-50">
  <div class="max-w-7xl mx-auto px-6 h-full flex items-center justify-between">
    
    <div class="flex gap-6 font-medium">
      <a href="#content" class="hover:text-sky-200">Содержанние</a>
      <a href="https://www.kmge.kz/" class="hover:text-sky-200">Сайт Компании</a>
    </div>

    <div class="absolute left-1/2 -translate-x-1/2">
      <img src="/images/KMGE-logo.png" alt="Logo" class="h-16">
    </div>

    <div class="flex gap-4 text-2xl" >
      <a href="https://www.instagram.com/kmg_engineering/" aria-label="Instagram">
       <i class="fa fa-instagram hover:text-sky-200"></i>
      </a>
      <a href="https://www.facebook.com/kmgeng/" aria-label="Facebook">
        <i class="fa fa-facebook hover:text-sky-200"></i>
      </a>
      <a href="https://kz.linkedin.com/company/kmg-engineering" aria-label="LinkedIn">
        <i class="fa fa-linkedin hover:text-sky-200"></i>
      </a>
      <a href="https://www.youtube.com/@kmgengineering782" aria-label="YouTube">
        <i class="fa fa-youtube-play hover:text-sky-200"></i>
      </a>
      <a href="https://t.me/KMG_Engineering" aria-label="Telegram">
        <i class="fa fa-telegram hover:text-sky-200"></i>
      </a>
      
    </div>

  </div>
</nav>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const navbar = document.getElementById('navbar');

    window.addEventListener('scroll', () => {
      navbar.classList.toggle('bg-sky-900', window.scrollY > 50);
      navbar.classList.toggle('bg-sky-600', window.scrollY <= 50);
    });
  });

//   console.log(window.scrollY);
</script>
