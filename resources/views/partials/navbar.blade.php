<!-- ✅ Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Open+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<!-- ✅ TailwindCSS -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          brandYellow1: '#ffeb3b',
          brandYellow2: '#ffc107',
        },
        fontFamily: { opensans: ['Open Sans', 'ui-sans-serif', 'system-ui'] },
        boxShadow: { soft: '0 3px 8px rgba(0,0,0,0.2)', deep: '0 8px 25px rgba(0,0,0,0.4)' },
        keyframes: {
          gradientShift: { '0%': {backgroundPosition:'0% 50%'}, '50%': {backgroundPosition:'100% 50%'}, '100%': {backgroundPosition:'0% 50%'} },
          dropdownIn: { '0%': {opacity:0, transform:'translateY(10px) scale(.96)'}, '100%': {opacity:1, transform:'translateY(0) scale(1)'} }
        },
        animation: {
          gradientShift: 'gradientShift 15s ease infinite',
          dropdownIn: 'dropdownIn .22s ease-out both'
        }
      }
    }
  }
</script>
<!-- ✅ Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

<nav id="mainNavbar" class="animated-navbar sticky top-0 z-[1000] font-opensans transition-all duration-300 will-change-transform">
  <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 lg:py-2">

    <!-- Brand -->
    <a href="{{ url('/') }}" class="flex min-w-0 flex-1 items-center gap-3">
      <img src="{{ asset('logo.png') }}" alt="Institute Logo"
           class="main-logo h-[60px] w-[60px] flex-none rounded-full transition-all duration-300"
           style="filter: drop-shadow(0 0 6px rgba(255,255,255,0.7));">
      <div class="min-w-0">
        <h3 class="truncate text-2xl font-bold leading-7 text-white tracking-[2px] transition-all duration-300"
            style="font-family:'Bebas Neue',sans-serif;">
          TEJAS INSTITUTE OF TECHNOLOGY
        </h3>
        <p class="tagline mt-0.5 text-[0.9rem] italic text-yellow-200">Modern Computer Education</p>

        <!-- ✅ Certifications INLINE on desktop -->
        <div class="certification-badges mt-1 hidden items-center gap-3 whitespace-nowrap md:flex">
          <span class="inline-flex items-center rounded-full bg-green-600 px-3 py-1 text-xs text-white shadow-sm">
            <i class="fa fa-certificate mr-2"></i> Certified by NIELIT (Govt. of India)
          </span>
          <span class="inline-flex items-center rounded-full bg-cyan-400 px-3 py-1 text-xs text-black shadow-sm">
            <i class="fa fa-check-circle mr-2"></i> ISO 9001:2015 Certified
          </span>
        </div>
      </div>
    </a>

    <!-- Desktop Nav -->
    <div class="hidden flex-none items-center gap-1 lg:flex">
      <ul class="flex items-center">
        <li>
          <a href="{{ url('/') }}"
             class="nav-link relative block px-4 py-3 text-sm font-semibold uppercase tracking-wide text-white transition hover:text-yellow-200 {{ request()->is('/') ? 'active' : '' }}">
            Home
          </a>
        </li>
        <li>
          <a href="{{ url('/gallary') }}"
             class="nav-link relative block px-4 py-3 text-sm font-semibold uppercase tracking-wide text-white transition hover:text-yellow-200 {{ request()->is('gallary') ? 'active' : '' }}">
            Gallery
          </a>
        </li>
        <li>
          <a href="{{ url('/courses_data') }}"
             class="nav-link relative block px-4 py-3 text-sm font-semibold uppercase tracking-wide text-white transition hover:text-yellow-200 {{ request()->is('courses_data') ? 'active' : '' }}">
            Courses
          </a>
        </li>

        <!-- ✅ Dropdown (hover + click) -->
        <li class="relative" id="studentZoneWrap">
          <button id="studentZoneBtnDesk"
                  class="nav-link relative flex items-center px-4 py-3 text-sm font-semibold uppercase tracking-wide text-white transition hover:text-yellow-200"
                  aria-haspopup="true" aria-expanded="false" type="button">
            Student Zone <i class="fa fa-chevron-down ml-2 text-xs"></i>
          </button>
          <!-- Background = SAME GRADIENT as navbar; animated in -->
          <div id="studentZoneMenu"
               class="pointer-events-none invisible absolute left-0 top-full z-[1010] w-64 translate-y-3 scale-95 overflow-hidden rounded-xl bg-[length:400%_400%] p-2 opacity-0 shadow-deep transition-all animate-none"
               role="menu" aria-labelledby="studentZoneBtnDesk"
               style="background: linear-gradient(135deg,#007bff,#6610f2,#e83e8c,#20c997); background-size: 400% 400%;">
            <a href="team.html" class="dropdown-item flex items-center gap-2 rounded-md px-4 py-2 text-sm text-white/95 transition hover:bg-white/15 hover:text-yellow-200" role="menuitem">
              <i class="fa fa-users text-cyan-300"></i> Our Team
            </a>
            <a href="testimonial.html" class="dropdown-item mt-1 flex items-center gap-2 rounded-md px-4 py-2 text-sm text-white/95 transition hover:bg-white/15 hover:text-yellow-200" role="menuitem">
              <i class="fa fa-star text-yellow-300"></i> Testimonial
            </a>
            <a href="{{ route('admission.create') }}" target="_blank" class="dropdown-item mt-1 flex items-center gap-2 rounded-md px-4 py-2 text-sm text-white/95 transition hover:bg-white/15 hover:text-yellow-200" role="menuitem">
              <i class="fa fa-file-signature text-green-300"></i> Admission Form
            </a>
          </div>
        </li>

        <li>
          <a href="{{ route('login') }}"
             class="nav-link relative block px-4 py-3 text-sm font-semibold uppercase tracking-wide text-white transition hover:text-yellow-200">
            Login
          </a>
        </li>
      </ul>

      <!-- Inquiry (Desktop) -->
      <a href="{{ url('/inquiry') }}"
         class="ml-2 hidden rounded-full bg-gradient-to-r from-brandYellow1 to-brandYellow2 px-6 py-2.5 text-sm font-bold text-black shadow-soft hover:scale-[1.03] lg:inline-block">
        Inquiry <i class="fa fa-arrow-right ml-2"></i>
      </a>
    </div>

    <!-- Mobile Toggler -->
    <button id="navToggle" class="inline-flex h-11 w-11 flex-none items-center justify-center rounded-md text-white lg:hidden" aria-label="Toggle Menu" aria-expanded="false">
      <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2"
           viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
        <path d="M4 6h16M4 12h16M4 18h16"></path>
      </svg>
    </button>
  </div>

  <!-- Mobile Menu Backdrop + Panel -->
  <div id="mobileMenuBackdrop" class="hidden lg:hidden">
    <div class="fixed inset-0 z-[999] bg-black/50"></div>
    <div id="mobileMenu"
         class="fixed left-0 right-0 top-0 z-[1000] mx-3 mt-3 rounded-2xl bg-white p-3 shadow-2xl ring-1 ring-black/5">
      <div class="flex items-center justify-between">
        <span class="text-sm font-semibold text-[#182C4A]">Menu</span>
        <button id="navClose" class="rounded-md p-2 text-gray-500 hover:bg-gray-100" aria-label="Close Menu">
          <i class="fa fa-times"></i>
        </button>
      </div>
      <div class="mt-2 rounded-xl bg-[#0b1b3a] p-2">
        <a href="{{ url('/') }}" class="block rounded-lg px-4 py-3 text-sm font-semibold uppercase tracking-wide text-white hover:bg-white/10 {{ request()->is('/') ? 'bg-white/10' : '' }}">Home</a>
        <a href="{{ url('/gallary') }}" class="mt-1 block rounded-lg px-4 py-3 text-sm font-semibold uppercase tracking-wide text-white hover:bg-white/10 {{ request()->is('gallary') ? 'bg-white/10' : '' }}">Gallery</a>
        <a href="{{ url('/courses_data') }}" class="mt-1 block rounded-lg px-4 py-3 text-sm font-semibold uppercase tracking-wide text-white hover:bg-white/10 {{ request()->is('courses_data') ? 'bg-white/10' : '' }}">Courses</a>

        <!-- Mobile Dropdown -->
        <details class="mt-1 overflow-hidden rounded-lg">
          <summary class="flex cursor-pointer list-none items-center justify-between rounded-lg px-4 py-3 text-sm font-semibold uppercase tracking-wide text-white hover:bg-white/10">
            <span><i class="fa fa-layer-group mr-2 text-yellow-300"></i> Student Zone</span>
            <i class="fa fa-chevron-down text-xs"></i>
          </summary>
          <div class="mt-1 space-y-1 rounded-lg bg-white/5 p-2">
            <a href="team.html" class="block rounded-md px-4 py-2 text-sm text-white hover:bg-white/10"><i class="fa fa-users mr-2 text-cyan-300"></i> Our Team</a>
            <a href="testimonial.html" class="block rounded-md px-4 py-2 text-sm text-white hover:bg-white/10"><i class="fa fa-star mr-2 text-yellow-300"></i> Testimonial</a>
            <a href="{{ route('admission.create') }}" target="_blank" class="block rounded-md px-4 py-2 text-sm text-white hover:bg-white/10"><i class="fa fa-file-signature mr-2 text-green-300"></i> Admission Form</a>
          </div>
        </details>

        <a href="{{ route('login') }}" class="mt-1 block rounded-lg px-4 py-3 text-sm font-semibold uppercase tracking-wide text-white hover:bg-white/10">Login</a>

        <!-- Inquiry (Mobile) -->
        <a href="{{ url('/inquiry') }}" class="mt-3 block rounded-lg bg-gradient-to-r from-brandYellow1 to-brandYellow2 px-4 py-3 text-center text-sm font-bold text-black">Inquiry <i class="fa fa-arrow-right ml-2"></i></a>
      </div>
    </div>
  </div>
</nav>

<style>
  /* 🌈 Animated Gradient Background (Color Locked) */
  .animated-navbar{
    background: linear-gradient(270deg, #007bff, #6610f2, #e83e8c, #fd7e14, #20c997);
    background-size: 1000% 1000%;
    animation: gradientShift 15s ease infinite;
    border-bottom: 3px solid rgba(255,255,255,0.2);
  }
  /* underline effect */
  .nav-link::after{
    content:""; position:absolute; left:50%; bottom:0; height:2px; width:0%; background:#fff; transform:translateX(-50%); transition:width .25s ease;
  }
  .nav-link:hover::after,.nav-link.active::after{ width:80%; }

  /* Scroll states:
     - .navbar-min: minimal bar (logo small, extra hidden)
     - .navbar-hide: slide up off-screen (not used now but kept if needed)
  */
  .navbar-min .main-logo{ height:44px !important; width:44px !important; }
  .navbar-min h3{ font-size:1.5rem !important; }
  .navbar-min .tagline, .navbar-min .certification-badges{ display:none !important; }
</style>


<script>
document.addEventListener('DOMContentLoaded', () => {
  /* ----------------- Elements ----------------- */
  const nav = document.getElementById('mainNavbar');
  const toggle = document.getElementById('navToggle');
  const closeBtn = document.getElementById('navClose');
  const backdropWrap = document.getElementById('mobileMenuBackdrop');
  const mobileMenu = document.getElementById('mobileMenu');

  const wrap = document.getElementById('studentZoneWrap');
  const btn = document.getElementById('studentZoneBtnDesk');
  const menu = document.getElementById('studentZoneMenu');

  // Bail out if no nav
  if (!nav) return;

  /* ----------------- Overlay setup ----------------- */
  if (backdropWrap && !backdropWrap.querySelector('.mobile-backdrop-overlay')) {
    const overlay = document.createElement('div');
    overlay.className = 'mobile-backdrop-overlay fixed inset-0 z-[999] bg-black/50';
    // Ensure overlay is first child so backdropWrap.firstElementChild check works
    backdropWrap.insertBefore(overlay, backdropWrap.firstChild);
  }
  const overlayEl = backdropWrap ? backdropWrap.querySelector('.mobile-backdrop-overlay') : null;

  /* ----------------- Mobile open / close ----------------- */
  const openMobile = () => {
    if (!backdropWrap) return;
    backdropWrap.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
    if (toggle) toggle.setAttribute('aria-expanded', 'true');
  };
  const closeMobile = () => {
    if (!backdropWrap) return;
    backdropWrap.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
    if (toggle) toggle.setAttribute('aria-expanded', 'false');
  };

  if (toggle) toggle.addEventListener('click', (e) => { e.preventDefault(); openMobile(); });
  if (closeBtn) closeBtn.addEventListener('click', (e) => { e.preventDefault(); closeMobile(); });

  if (overlayEl) {
    // clicking overlay should close
    overlayEl.addEventListener('click', (e) => { closeMobile(); });
  }
  if (mobileMenu) {
    // clicks inside mobileMenu shouldn't bubble to overlay/drop backdrop
    mobileMenu.addEventListener('click', (e) => e.stopPropagation());
  }

  /* Close mobile on Escape */
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeMobile();
      // also close desktop dropdown if open
      if (menu) closeDesktopMenu();
    }
  });

  /* ----------------- Jitter-free Scroll Logic ----------------- */
  (function initScrollLogic() {
    let lastY = window.scrollY || 0;
    let ticking = false;
    let acc = 0;                  // accumulator: +ve = down-scroll, -ve = up-scroll
    const MIN_SCROLL = 80;        // only collapse if page scrolled past this
    const ACC_TO_COLLAPSE = 36;   // require ~36px consistent down-scroll to collapse
    const ACC_TO_EXPAND = -22;    // require ~22px consistent up-scroll to expand
    const MAX_ACC = 300;          // cap
    const TOGGLE_COOLDOWN = 120;  // ms between toggles
    let lastToggleAt = 0;

    function onScrollRaf() {
      const y = window.scrollY || 0;
      const delta = y - lastY;

      // accumulate consistent direction
      if (delta > 0) {
        if (acc < 0) acc = 0;
        acc += delta;
      } else if (delta < 0) {
        if (acc > 0) acc = 0;
        acc += delta; // negative
      }

      // clamp
      if (acc > MAX_ACC) acc = MAX_ACC;
      if (acc < -MAX_ACC) acc = -MAX_ACC;

      const now = Date.now();

      // collapse condition
      if (!nav.classList.contains('navbar-min') && y > MIN_SCROLL && acc >= ACC_TO_COLLAPSE && (now - lastToggleAt) > TOGGLE_COOLDOWN) {
        nav.classList.add('navbar-min');
        lastToggleAt = now;
        acc = 0; // small reset
      }

      // expand condition
      if (nav.classList.contains('navbar-min') && acc <= ACC_TO_EXPAND && (now - lastToggleAt) > TOGGLE_COOLDOWN) {
        nav.classList.remove('navbar-min');
        lastToggleAt = now;
        acc = 0;
      }

      lastY = y;
      ticking = false;
    }

    window.addEventListener('scroll', () => {
      if (!ticking) {
        window.requestAnimationFrame(onScrollRaf);
        ticking = true;
      }
    }, { passive: true });

    // initial state
    if ((window.scrollY || 0) > MIN_SCROLL) nav.classList.add('navbar-min');
    else nav.classList.remove('navbar-min');

    // reset accumulator on resize/orientation
    window.addEventListener('resize', () => { acc = 0; lastY = window.scrollY || 0; }, { passive: true });
  })();

  /* ----------------- Desktop dropdown: hover + click (touch-safe) ----------------- */
  // helper open/close so both hover and click use same transitions
  function openDesktopMenu() {
    if (!menu) return;
    menu.classList.remove('pointer-events-none','invisible','opacity-0','translate-y-3','scale-95');
    menu.classList.add('opacity-100','translate-y-0','scale-100','animate-dropdownIn');
    if (btn) btn.setAttribute('aria-expanded','true');
  }
  function closeDesktopMenu() {
    if (!menu) return;
    menu.classList.add('pointer-events-none','invisible','opacity-0','translate-y-3','scale-95');
    menu.classList.remove('opacity-100','translate-y-0','scale-100','animate-dropdownIn');
    if (btn) btn.setAttribute('aria-expanded','false');
  }

  if (menu) closeDesktopMenu();

  const isTouch = (('ontouchstart' in window) || navigator.maxTouchPoints > 0);

  if (wrap && btn && menu) {
    // hover for non-touch
    if (!isTouch) {
      wrap.addEventListener('mouseenter', openDesktopMenu);
      wrap.addEventListener('mouseleave', closeDesktopMenu);
    }

    // click toggles for all devices
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const open = menu.classList.contains('opacity-100');
      if (open) closeDesktopMenu(); else openDesktopMenu();
    });

    // click outside closes
    document.addEventListener('click', (e) => {
      if (!wrap.contains(e.target)) closeDesktopMenu();
    }, { passive: true });
  }

  // Expose to ESC handler
  window.closeDesktopMenu = closeDesktopMenu;

});
</script>


