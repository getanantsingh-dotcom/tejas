<x-guest-layout>
    <!-- Google Fonts (Awesome Inter + Poppins) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Inter:wght@400;600&display=swap" rel="stylesheet">

    <!-- Tailwind Gradient Animated Background -->
    <div class="min-h-screen flex items-center justify-center relative overflow-hidden">
        <!-- Animated Gradient Background -->
        <div class="absolute inset-0 animate-gradient bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 bg-[length:400%_400%]"></div>

        <!-- Glassmorphism Login Card -->
        <div class="relative w-full max-w-md bg-white/15 backdrop-blur-xl rounded-2xl shadow-2xl border border-white/30 p-8 z-10 text-white font-[Poppins]">

            <!-- Logo -->
            <div class="text-center mb-6">
                <img src="{{ asset('logo.png') }}" 
                     alt="Tejas Institute Logo"
                     class="w-20 h-20 md:w-24 md:h-24 mx-auto rounded-full shadow-md border-2 border-white/40 bg-white/60 object-contain transition-transform duration-700 hover:scale-105">
            </div>

            <!-- Title -->
            <h2 class="text-center text-3xl font-bold mb-1 tracking-wide drop-shadow-lg">
                Login
            </h2>
            <p class="text-center text-sm text-indigo-100 mb-8">
                Login to your account and continue your study.
            </p>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4 text-center text-green-100 font-medium" :status="session('status')" />

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block font-semibold mb-1">Email Address</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-indigo-200">
                            <i class="fa-solid fa-envelope"></i>
                        </span>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                               class="w-full pl-10 pr-4 py-2 rounded-lg border border-white/40 bg-white/10 text-white placeholder-indigo-200 focus:ring-4 focus:ring-indigo-400 focus:bg-white/20 transition duration-300"
                               placeholder="Enter your email">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-300" />
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block font-semibold mb-1">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-indigo-200">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input id="password" type="password" name="password" required
                               class="w-full pl-10 pr-4 py-2 rounded-lg border border-white/40 bg-white/10 text-white placeholder-indigo-200 focus:ring-4 focus:ring-indigo-400 focus:bg-white/20 transition duration-300"
                               placeholder="Enter your password">
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-300" />
                </div>

                <!-- Remember + Forgot -->
                <div class="flex items-center justify-between text-sm mt-2">
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="remember"
                               class="rounded border-gray-300 text-indigo-500 shadow-sm focus:ring-indigo-400">
                        <span>Remember me</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="text-indigo-200 hover:text-white transition-all duration-200">
                            Forgot Password?
                        </a>
                    @endif
                </div>

                <!-- Login Button -->
                <div class="pt-4">
                    <button type="submit"
                            class="w-full bg-white text-indigo-700 font-bold py-2.5 rounded-lg shadow-md hover:bg-indigo-50 hover:scale-[1.02] active:scale-[0.98] transition-all duration-300">
                        <i class="fa-solid fa-right-to-bracket mr-2"></i> Log in
                    </button>
                </div>
            </form>

            <!-- Back to Homepage -->
            <div class="mt-8 text-center">
                <a href="{{ url('/') }}"
                   class="text-sm text-indigo-100 hover:text-white font-medium underline underline-offset-4 transition-colors duration-300">
                    ← Back to Homepage
                </a>
            </div>

        </div>

        <!-- Gradient Animation -->
        <style>
            @keyframes gradientAnimation {
                0% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
                100% { background-position: 0% 50%; }
            }
            .animate-gradient {
                animation: gradientAnimation 8s ease infinite;
            }
        </style>

        <!-- Awesome Font Icons -->
        <script src="https://kit.fontawesome.com/a2e0e6e2c1.js" crossorigin="anonymous"></script>
    </div>
</x-guest-layout>
