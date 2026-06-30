<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IHI Auth — Akses Internal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top left, #ECFDF5 0%, #F3F7F5 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <!-- Logo and Heading -->
        <div class="text-center mb-8">
            <div class="inline-flex p-3 bg-white rounded-3xl shadow-xl shadow-emerald-950/5 border border-emerald-50 mb-4">
                <img src="{{ asset('images/logo.png') }}" alt="Logo IHI" class="h-16 w-16 object-contain">
            </div>
            <h2 class="text-2xl font-bold text-[#064E3B] tracking-tight">Akses Terbatas</h2>
            <p class="text-sm text-emerald-700/60 mt-1 font-medium">Masukkan kredensial Institut Hijau Indonesia</p>
        </div>

        <!-- Card Form -->
        <div class="bg-white p-8 md:p-10 rounded-[2.5rem] shadow-xl shadow-emerald-900/5 border border-emerald-50 relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-emerald-400 via-emerald-600 to-emerald-800"></div>

            <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
                @csrf
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-emerald-850/50 uppercase tracking-widest ml-1">Email Kantor</label>
                    <div class="relative">
                        <input type="email" name="email" placeholder="admin@instituthijauindonesia.or.id" required
                            class="w-full bg-emerald-50/20 border border-emerald-100 p-4 rounded-2xl text-sm focus:ring-2 focus:ring-emerald-500 focus:bg-white outline-none transition-all font-medium text-emerald-950">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-emerald-850/50 uppercase tracking-widest ml-1">Password</label>
                    <div class="relative">
                        <input type="password" name="password" placeholder="••••••••" required
                            class="w-full bg-emerald-50/20 border border-emerald-100 p-4 rounded-2xl text-sm focus:ring-2 focus:ring-emerald-500 focus:bg-white outline-none transition-all font-medium text-emerald-950">
                    </div>
                </div>

                @if($errors->any())
                    <div class="p-4 bg-red-50 border border-red-100 rounded-2xl text-center">
                        <p class="text-xs text-red-600 font-medium">{{ $errors->first() }}</p>
                    </div>
                @endif

                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-emerald-250/30 transition-all duration-300 transform active:scale-[0.98] uppercase tracking-wider text-xs">
                    Masuk Dashboard
                </button>
            </form>
        </div>

        <div class="text-center mt-8">
            <p class="text-xs text-emerald-800/40 font-medium">© {{ date('Y') }} Institut Hijau Indonesia. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
