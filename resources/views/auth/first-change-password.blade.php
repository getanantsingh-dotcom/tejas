<!--
|--------------------------------------------------------------------------
| Modern, Responsive, and Colorful Change Password Blade
|--------------------------------------------------------------------------
| - Uses a deeper, more vibrant blue/purple gradient background.
| - Implements enhanced glass-morphism (glass-card) for the form.
| - Integrates Lucide icons for input fields for better UX.
| - Ensures full responsiveness and modern button styling.
-->
<!-- Tailwind CSS setup for the preview environment -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Inter', 'sans-serif'],
                },
            }
        }
    }
</script>
<style>
    /* Custom style for the blurred glass effect */
    .glass-card {
        /* Slightly brighter and more subtle background for readability */
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }
</style>
<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center p-4 sm:p-6"
         style="background: linear-gradient(135deg, #1e3a8a, #4f46e5, #9333ea);"> <!-- Deeper, more vibrant gradient -->

        <!-- Responsive Card Container -->
        <div class="w-full max-w-sm glass-card shadow-2xl rounded-2xl p-6 sm:p-8 transform transition-all duration-500 hover:shadow-3xl">

            <!-- Header -->
            <div class="text-center mb-6">
                <div class="text-white text-5xl mb-3">
                    <!-- Icon: Shield Lock (Lucide-like SVG) -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mx-auto"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="M9 12l2 2 4-4"/></svg>
                </div>
                <h2 class="text-3xl font-extrabold text-white">Update Your Security</h2>
                <p class="text-center text-sm text-indigo-100 mt-1">
                    Secure your account by setting a new strong password.
                </p>
            </div>

            <!-- Success Message (Modernized) -->
            @if (session('status'))
                <div class="mb-5 p-4 rounded-xl bg-green-500/90 text-white font-medium text-sm flex items-center shadow-lg">
                    <!-- Icon: Check Circle -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <!-- Validation Errors (Modernized) -->
            @if ($errors->any())
                <div class="mb-5 p-4 rounded-xl bg-red-600/90 text-white shadow-lg">
                    <div class="flex items-start mb-2">
                        <!-- Icon: Alert Triangle -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 mr-2 flex-shrink-0"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        <span class="font-semibold">Please correct the following errors:</span>
                    </div>
                    <ul class="list-disc list-inside text-sm pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('password.first-change.update') }}" class="space-y-6">
                @csrf

                <!-- Old Password -->
                <div>
                    <label for="old_password" class="block text-white font-medium mb-2 text-sm">Old Password</label>
                    <div class="relative">
                        <!-- Icon: Key -->
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-indigo-200">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 18V6c0-1.1.9-2 2-2h12l4 4v8c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2z"/><path d="M15 9l2 2 4-4"/></svg>
                        </div>
                        <input id="old_password" type="password" name="old_password" required autocomplete="current-password"
                            class="w-full pl-10 pr-4 py-2 rounded-xl border border-white/40 bg-white/10 text-white placeholder-indigo-200 focus:ring-4 focus:ring-indigo-400 focus:bg-white/20 transition duration-300 shadow-inner"
                            placeholder="Enter current password" />
                    </div>
                </div>

                <!-- New Password -->
                <div>
                    <label for="new_password" class="block text-white font-medium mb-2 text-sm">New Password</label>
                    <div class="relative">
                        <!-- Icon: Lock -->
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-indigo-200">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </div>
                        <input id="new_password" type="password" name="new_password" required autocomplete="new-password"
                            class="w-full pl-10 pr-4 py-2 rounded-xl border border-white/40 bg-white/10 text-white placeholder-indigo-200 focus:ring-4 focus:ring-indigo-400 focus:bg-white/20 transition duration-300 shadow-inner"
                            placeholder="Create a strong password" />
                    </div>
                </div>

                <!-- Confirm New Password -->
                <div>
                    <label for="new_password_confirmation" class="block text-white font-medium mb-2 text-sm">Confirm Password</label>
                    <div class="relative">
                        <!-- Icon: Check (for confirmation) -->
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-indigo-200">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        </div>
                        <input id="new_password_confirmation" type="password" name="new_password_confirmation" required autocomplete="new-password"
                            class="w-full pl-10 pr-4 py-2 rounded-xl border border-white/40 bg-white/10 text-white placeholder-indigo-200 focus:ring-4 focus:ring-indigo-400 focus:bg-white/20 transition duration-300 shadow-inner"
                            placeholder="Confirm your new password" />
                    </div>
                </div>

                <!-- Button -->
                <div class="pt-4">
                    <button type="submit"
                        class="w-full text-center bg-white text-indigo-700 font-extrabold text-lg py-3 rounded-xl shadow-xl hover:bg-indigo-50 transition-all duration-300 transform hover:scale-[1.01] active:scale-[0.99] focus:outline-none focus:ring-4 focus:ring-indigo-300/50">
                        <span class="flex items-center justify-center">
                             <!-- Icon: Save/Diskette -->
                             <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8"/><path d="M7 3v5h8"/></svg>
                             Set New Password
                        </span>
                    </button>
                </div>
            </form>

            <!-- Footer -->
            <div class="mt-8 text-center">
                <a href="{{ route('login') }}" class="text-sm font-semibold text-indigo-200 hover:text-white transition-colors duration-200 underline underline-offset-4">
                    ← Back to Login
                </a>
            </div>
        </div>
    </div>

    <!-- SweetAlert Popup for success (kept for original functionality) -->
    @if (session('status'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            const statusMessage = "{{ session('status') }}";
            Swal.fire({
                icon: 'success',
                title: 'Password Updated!',
                text: statusMessage,
                confirmButtonColor: '#4f46e5' // Strong Indigo
            });
        </script>
    @endif
</x-guest-layout>
