<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Tejas Institute of Technology - Student Panel</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        #sidebar {
            transition: transform 0.4s ease, width 0.4s ease, opacity 0.3s ease;
        }

        /* Mobile hidden by default */
        @media (max-width: 1023px) {
            #sidebar {
                transform: translateX(-100%);
                opacity: 0;
            }
            #sidebar.active {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Desktop collapse mode */
        @media (min-width: 1024px) {
            #sidebar.collapsed {
                width: 80px;
            }
            #sidebar.collapsed .menu-text,
            #sidebar.collapsed .profile-section,
            #sidebar.collapsed .logo-text {
                display: none;
            }
            #sidebar.collapsed .logo-img {
                width: 48px;
                height: 48px;
            }
            #sidebar.collapsed i {
                margin-right: 0;
                text-align: center;
            }
        }

        #overlay {
            transition: opacity 0.3s ease;
        }
        #overlay.hidden {
            opacity: 0;
            pointer-events: none;
        }

        .profile-photo {
            object-fit: cover;
            object-position: top center;
        }

        .logo-img {
            transition: all 0.3s ease;
        }
    </style>
</head>

<body class="bg-gray-50 dark:bg-gray-900 font-sans antialiased">
    <div class="flex min-h-screen relative">

        <!-- 🟣 Overlay for mobile -->
        <div id="overlay" class="fixed inset-0 bg-black/50 z-20 hidden opacity-0 lg:hidden"></div>

        <!-- 🟦 Sidebar -->
        <nav id="sidebar" class="bg-gradient-to-br from-indigo-800 to-purple-900 text-white w-64 p-5 shadow-2xl fixed lg:relative z-30 lg:translate-x-0 lg:opacity-100 rounded-r-2xl">

            <!-- 🔷 Logo Section -->
            <div class="flex flex-col items-center mb-6">
                <img src="{{ asset('logo.png') }}" alt="Tejas Logo"
                     class="logo-img w-24 h-24 object-contain rounded-full border-4 border-white/20 shadow-lg">
                <h2 class="logo-text mt-2 text-lg font-bold text-white text-center tracking-wide">Tejas Institute</h2>
            </div>

            <!-- Mobile Close Button -->
            <div class="flex justify-end lg:hidden mb-4">
                <button id="sidebarCollapse" class="text-white text-xl p-2 hover:bg-white/10 rounded-full transition">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>

            <!-- Profile Section -->
            <div class="profile-section text-center mb-8 bg-white/10 p-4 rounded-xl shadow-lg border border-white/20">
                @php
                    $userPhoto = null;
                    $courseName = '-';
                    if (isset($admissions) && $admissions->isNotEmpty()) {
                        $firstAdmission = $admissions->first();
                        $userPhoto = $firstAdmission->photo ?? null;
                        $courseName = $firstAdmission->course->name ?? '-';
                    }
                    $defaultAvatar = 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name ?? 'Student') . '&background=4F46E5&color=fff&size=120';
                @endphp

                <img src="{{ $userPhoto ? asset('storage/'.$userPhoto) : $defaultAvatar }}" 
                    alt="Profile" 
                    class="rounded-full mx-auto mb-3 profile-photo w-24 h-24 border-4 border-indigo-400/50 shadow-xl ring-2 ring-white/50">

                <h5 class="text-xl font-bold mb-0">{{ auth()->user()->name ?? 'Student' }}</h5>
                <p class="text-sm font-light text-indigo-200 mt-1">{{ $courseName }}</p>
            </div>

            <!-- Sidebar Menu -->
            <ul class="space-y-2">
                @php
                    $menuItems = [
                        ['name' => 'Dashboard', 'route' => route('student.dashboard'), 'icon' => 'fa-solid fa-grip-vertical'],
                        ['name' => 'Profile', 'route' => isset($admissions) && $admissions->isNotEmpty() ? route('student.stdview', $admissions->first()->id) : '#', 'icon' => 'fa-solid fa-user'],
                        ['name' => 'Books', 'route' => route('student.books.index'), 'icon' => 'fa-solid fa-book-open'],
                        ['name' => 'Study Materials', 'route' => route('student.materials.subjects'), 'icon' => 'fa-solid fa-layer-group'],
                        ['name' => 'MCQ Tests', 'route' => route('student.mcq.main'), 'icon' => 'fa-solid fa-clipboard-question'],
                        ['name' => 'ID Card', 'route' => route('student.idcard'), 'icon' => 'fa-solid fa-id-card'],
                    ];
                @endphp

                @foreach ($menuItems as $item)
                    <li>
                        <a href="{{ $item['route'] }}"
                            class="flex items-center p-3 rounded-xl transition-all duration-300 font-semibold
                            hover:bg-white/20 text-indigo-100 hover:text-white {{ request()->url() === $item['route'] ? 'bg-indigo-600 shadow-xl ring-2 ring-white/50 text-white' : '' }}">
                            <i class="{{ $item['icon'] }} w-5 mr-3 text-lg"></i>
                            <span class="menu-text">{{ $item['name'] }}</span>
                        </a>
                    </li>
                @endforeach

                <li class="mt-4">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="flex items-center w-full p-3 rounded-xl text-red-300 hover:bg-red-500/20 hover:text-white transition-all duration-300 font-semibold">
                            <i class="fa-solid fa-sign-out-alt w-5 mr-3"></i>
                            <span class="menu-text">Logout</span>
                        </button>
                    </form>
                </li>
            </ul>
        </nav>

        <!-- 🔸 Sidebar Toggle -->
        <button id="sidebarToggle" class="fixed top-4 left-4 z-40 bg-indigo-600 text-white p-3 rounded shadow-lg hover:bg-indigo-700 transition focus:outline-none">
            <i class="fa-solid fa-bars"></i>
        </button>

        <!-- 🟢 Content Area -->
        <div id="content" class="flex-1 transition-all duration-300 p-4 sm:p-6 lg:p-8">
            <nav class="flex justify-between items-center bg-white dark:bg-gray-800 shadow-lg rounded-2xl mb-8 p-4">
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white">
                    Welcome, {{ auth()->user()->name ?? 'Student' }}!
                </h3>
                <button id="desktopToggle" class="hidden lg:block text-indigo-600 hover:text-indigo-800 text-xl">
                    <i class="fa-solid fa-indent"></i>
                </button>
            </nav>

            @yield('content')

            <!-- 🧩 Footer -->
            <footer class="mt-12 p-6 text-center bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-400 rounded-xl shadow-inner">
                <div class="flex justify-center space-x-6 mb-4">
                    <a href="#" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 transition">
                        <i class="fa-brands fa-facebook fa-xl"></i>
                    </a>
                    <a href="#" class="text-pink-600 hover:text-pink-800 dark:text-pink-400 dark:hover:text-pink-300 transition">
                        <i class="fa-brands fa-instagram fa-xl"></i>
                    </a>
                    <a href="#" class="text-blue-400 hover:text-blue-600 dark:text-blue-300 dark:hover:text-blue-200 transition">
                        <i class="fa-brands fa-twitter fa-xl"></i>
                    </a>
                    <a href="#" class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 transition">
                        <i class="fa-brands fa-youtube fa-xl"></i>
                    </a>
                </div>

                <p class="text-sm font-medium">&copy; {{ date('Y') }} All Rights Reserved.</p>
                <p class="text-xs mt-1">Developed with ❤️ by <span class="font-semibold text-indigo-600 dark:text-indigo-400">Tejas Institute of Technology</span></p>
            </footer>
        </div>
    </div>

    <!-- 🧠 Sidebar Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            const openBtn = document.getElementById('sidebarToggle');
            const closeBtn = document.getElementById('sidebarCollapse');
            const desktopToggle = document.getElementById('desktopToggle');
            const icon = desktopToggle.querySelector('i');

            // Mobile toggle
            const openSidebar = () => {
                sidebar.classList.add('active');
                overlay.classList.remove('hidden');
                overlay.classList.add('opacity-100');
            };
            const closeSidebar = () => {
                sidebar.classList.remove('active');
                overlay.classList.add('hidden');
                overlay.classList.remove('opacity-100');
            };

            openBtn.addEventListener('click', () => {
                if (window.innerWidth < 1024) {
                    sidebar.classList.contains('active') ? closeSidebar() : openSidebar();
                } else {
                    sidebar.classList.toggle('collapsed');
                    icon.classList.toggle('fa-indent');
                    icon.classList.toggle('fa-outdent');
                }
            });

            desktopToggle.addEventListener('click', () => {
                sidebar.classList.toggle('collapsed');
                icon.classList.toggle('fa-indent');
                icon.classList.toggle('fa-outdent');
            });

            closeBtn?.addEventListener('click', closeSidebar);
            overlay?.addEventListener('click', closeSidebar);
        });
    </script>

    @yield('scripts')
</body>
</html>
