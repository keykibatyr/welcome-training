<!-- NAVBAR -->
<nav id="navbar"
     class="fixed top-0 left-0 w-full h-20 bg-transparent text-white z-50 transition-colors duration-300">

  <div class="max-w-7xl mx-auto px-5 h-full flex items-center justify-between">

    <!-- Burger -->
    <button id="burger"
      class="relative z-[60] inline-flex items-center w-10 h-10 justify-center hover:text-sky-200">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
           viewBox="0 0 24 24">
        <path stroke-linecap="round"
              d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
    </button>

    <!-- Logo -->
    <div class="absolute left-1/2 -translate-x-1/2">
      <img src="/images/KMGE-logo.png" class="h-16" alt="Logo">
    </div>

    <!-- Social Icons -->
     <a
        href="#"
        class="rounded-2xl border border-white/60 px-6 py-3 text-sm font-semibold uppercase tracking-wide text-white transition hover:bg-white/10 lg:px-8 lg:py-4 lg:text-base"
      >
        Инструктаж
      </a>

  </div>
</nav>

<div id="overlay"
     class="fixed inset-0 bg-black/40 hidden z-40"></div>

<!-- Drawer -->
<div id="drawer"
     class="fixed top-0 left-0 h-screen w-80 text-white
            transform -translate-x-full
            transition-transform duration-300 ease-in-out
            z-[60] shadow-xl"
     style="background-color: #2A428C;">

  <div class="p-4 space-y-1 font-medium mt-20">

    <a href="#about" class="flex items-center gap-4 px-3 py-4 rounded-xl hover:bg-white/10 transition">
      <img src="/icons/about.svg" class="w-7 h-7 flex-shrink-0 object-contain">
      <span class="text-base">О компании</span>
    </a>

    <a href="#important" class="flex items-center gap-4 px-3 py-4 rounded-xl hover:bg-white/10 transition">
      <img src="/icons/work-cond.svg" class="w-7 h-7 flex-shrink-0 object-contain">
      <span class="text-base">Условия работы</span>
    </a>

    <a href="#corp_culture" class="flex items-center gap-4 px-3 py-4 rounded-xl hover:bg-white/10 transition">
      <img src="/icons/corp-cult.svg" class="w-7 h-7 flex-shrink-0 object-contain">
      <span class="text-base">Корпоративная культура</span>
    </a>

    <a href="#work-tools" class="flex items-center gap-4 px-3 py-4 rounded-xl hover:bg-white/10 transition">
      <img src="/icons/work-tools.svg" class="w-7 h-7 flex-shrink-0 object-contain">
      <span class="text-base">Рабочие инструменты</span>
    </a>

    <a href="#coffee" class="flex items-center gap-4 px-3 py-4 rounded-xl hover:bg-white/10 transition">
      <img src="/icons/coffee2.svg" class="w-7 h-7 flex-shrink-0 object-contain">
      <span class="text-base">Кофе, плюшки и прочие радости</span>
    </a>

  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const burger = document.getElementById('burger');
  const drawer = document.getElementById('drawer');
  const overlay = document.getElementById('overlay');
  const navbar = document.getElementById('navbar');

  function openMenu() {
    drawer.classList.remove('-translate-x-full');
    overlay.classList.remove('hidden');
  }

  function closeMenu() {
    drawer.classList.add('-translate-x-full');
    overlay.classList.add('hidden');
  }

 burger.addEventListener('mouseenter', openMenu);
drawer.addEventListener('mouseleave', closeMenu);

  overlay.addEventListener('click', closeMenu);

  window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
      navbar.style.backgroundColor = '#2A428C';
    } else {
      navbar.style.backgroundColor = 'transparent';
    }
  });
});
</script>