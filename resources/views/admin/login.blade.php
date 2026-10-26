<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - WAnA Impact Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        forest: '#365e3e',
                        forest_light: '#28462e',
                        orange_wana: '#d97d25',
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #365e3e 0%, #28462e 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="absolute inset-0 bg-no-repeat bg-cover opacity-10 pointer-events-none" style="background-image: radial-gradient(circle at center, #d97d25 0%, transparent 60%);"></div>

    <div class="w-full max-w-md bg-white/5 backdrop-blur-lg border border-white/10 p-8 rounded-2xl shadow-2xl relative z-10 flex flex-col items-center">
        
        <div class="mb-6 p-4 bg-white/5 rounded-full border border-white/10">
            <!-- Simulating WAnA Logo or premium icon -->
            <svg class="w-12 h-12 text-orange_wana" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918" />
            </svg>
        </div>

        <h2 class="text-2xl font-bold text-white text-center mb-1">Admin WAnA</h2>
        <p class="text-sm text-gray-400 text-center mb-8 font-light">Masuk untuk mengelola laporan dampak & konten</p>

        @if($errors->any())
            <div class="w-full bg-red-500/10 border border-red-500/20 text-red-300 p-4 rounded-xl mb-6 text-sm flex items-start space-x-2">
                <svg class="w-5 h-5 text-red-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="w-full space-y-5">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-2">Email Address</label>
                <input type="email" name="email" id="email" required value="{{ old('email') }}" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-orange_wana focus:ring-1 focus:ring-orange_wana transition text-sm" placeholder="admin@wana.or.id">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-2">Password</label>
                <input type="password" name="password" id="password" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-orange_wana focus:ring-1 focus:ring-orange_wana transition text-sm" placeholder="••••••••">
            </div>

            <button type="submit" class="w-full py-3.5 px-4 bg-orange_wana text-white font-bold rounded-xl hover:bg-orange_wana/90 shadow-lg shadow-orange_wana/20 transition duration-300 transform active:scale-95 text-sm tracking-wide mt-2">
                MASUK (SIGN IN)
            </button>
        </form>

        <a href="{{ url('/') }}" class="text-xs text-gray-500 hover:text-white transition duration-300 mt-8 font-light">
            ← Kembali ke Beranda
        </a>

    </div>

</body>
</html>

