<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Aura Restaurant</title>
    
    <!-- Tailwind CSS Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #0D4F3B;
        }
    </style>
</head>
<body class="h-full text-[#111827] antialiased flex items-center justify-center p-4">

    <div class="w-full max-w-[420px] bg-white p-8 rounded-[20px] shadow-[0_20px_50px_rgba(0,0,0,0.15)] border border-gray-100">
        
        <!-- LOGO & HEADER -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl border shadow-sm mb-3" style="background-color: rgba(13, 79, 59, 0.05); border-color: rgba(13, 79, 59, 0.2);">
                <img src="{{ asset('images/logo.jpg') }}" alt="Aura Logo" class="w-full h-full object-contain rounded-2xl">
            </div>
            <h2 class="text-xl font-bold text-gray-900">Aura Management</h2>
            <p class="text-xs text-gray-500 mt-1">Restaurant Menu & Admin Panel</p>
        </div>

        <!-- ERROR MESSAGE BANNER -->
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-xs shadow-sm">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- LOGIN FORM -->
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-3 py-2.5 text-xs border border-gray-300 rounded-[10px] outline-none transition-all" 
                    onfocus="this.style.borderColor='#0D4F3B'; this.style.boxShadow='0 0 0 3px rgba(13, 79, 59, 0.12)';" 
                    onblur="this.style.borderColor='#d1d5db'; this.style.boxShadow='none';"
                    placeholder="admin@restaurant.com">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="password" required
                        class="w-full px-3 py-2.5 pr-10 text-xs border border-gray-300 rounded-[10px] outline-none transition-all" 
                        onfocus="this.style.borderColor='#0D4F3B'; this.style.boxShadow='0 0 0 3px rgba(13, 79, 59, 0.12)';" 
                        onblur="this.style.borderColor='#d1d5db'; this.style.boxShadow='none';"
                        placeholder="••••••••">
                    
                    <!-- Show / Hide Password Button -->
                    <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                        <!-- Eye Open Icon -->
                        <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        <!-- Eye Slash Icon (Hidden by default) -->
                        <svg id="eye-slash-icon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.05 10.05 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-[#0D4F3B] focus:ring-[#0D4F3B]">
                    <span class="ml-2 text-gray-600">Remember me</span>
                </label>
            </div>

            <button type="submit" class="w-full mt-2 text-white py-2.5 px-4 rounded-[10px] text-xs font-semibold shadow-sm transition duration-200" style="background-color: #0D4F3B;" onmouseover="this.style.backgroundColor='#0A3C2D'" onmouseout="this.style.backgroundColor='#0D4F3B'">
                Log In
            </button>
        </form>

    </div>

    <!-- Script for Toggling Password Visibility -->
    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            const eyeSlashIcon = document.getElementById('eye-slash-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.add('hidden');
                eyeSlashIcon.classList.remove('hidden');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('hidden');
                eyeSlashIcon.classList.add('hidden');
            }
        }
    </script>
</body>
</html>