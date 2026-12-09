<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Iniciar Sesión — Restaurante SCZ</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-950 text-gray-100 min-h-screen flex items-center justify-center relative overflow-hidden">

    <!-- Fondo atmosférico de parrilla local + viñeta oscura -->
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-cover bg-center scale-105 blur-[2px] opacity-75"
             style="background-image: url('{{ asset('images/bg-parrilla.jpg') }}');">
        </div>
        <div class="absolute inset-0 bg-gradient-to-br from-gray-950/70 via-gray-950/55 to-amber-950/30"></div>
    </div>

    <!-- Tarjeta Glassmorphism -->
    <div class="relative z-10 w-full max-w-md mx-4">
        <div class="bg-gray-900/80 backdrop-blur-xl border border-amber-500/30 rounded-3xl shadow-2xl p-8 sm:p-10 space-y-6">

            <!-- Logo y Título -->
            <div class="text-center space-y-2">
                <div class="w-24 h-24 mx-auto rounded-full overflow-hidden border-2 border-amber-500/60 shadow-lg shadow-amber-500/10 bg-gray-950 flex items-center justify-center">
                    <img src="{{ asset('images/logo-scz.png') }}"
                         alt="Logo Restaurante SCZ"
                         class="w-full h-full object-cover">
                </div>

                <h1 class="text-2xl font-extrabold tracking-wide text-white pt-2">
                    RESTAURANTE <span class="text-amber-400">SCZ</span>
                </h1>
                <p class="text-xs font-medium uppercase tracking-widest text-amber-400/80">
                    Sistema de Gestión POS
                </p>
            </div>

            <!-- Estado de Sesión -->
            @if (session('status'))
                <div class="p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-xs text-emerald-400 text-center">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Formulario -->
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Correo Electrónico -->
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-gray-300 mb-1.5">
                        Correo Electrónico
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400">
                            <i class="fas fa-envelope text-sm"></i>
                        </span>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               placeholder="erick@gmail.com"
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-gray-950/90 border border-gray-700 text-gray-100 text-sm placeholder-gray-500 focus:border-amber-500 focus:ring-amber-500 transition">
                    </div>
                    @error('email')
                        <p class="text-rose-400 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Contraseña -->
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-gray-300 mb-1.5">
                        Contraseña
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400">
                            <i class="fas fa-key text-sm"></i>
                        </span>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                               placeholder="••••••••"
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-gray-950/90 border border-gray-700 text-gray-100 text-sm placeholder-gray-500 focus:border-amber-500 focus:ring-amber-500 transition">
                    </div>
                    @error('password')
                        <p class="text-rose-400 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Recordarme -->
                <div class="flex items-center justify-between text-xs">
                    <label for="remember_me" class="inline-flex items-center gap-2 text-gray-400 cursor-pointer">
                        <input id="remember_me" type="checkbox" name="remember"
                               class="rounded bg-gray-950 border-gray-700 text-amber-500 focus:ring-amber-500">
                        <span>Mantener sesión iniciada</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-amber-400/80 hover:text-amber-300 underline">
                            ¿Olvidaste tu contraseña?
                        </a>
                    @endif
                </div>

                <!-- Botón Principal -->
                <button type="submit"
                        class="w-full py-3.5 px-4 bg-amber-500 hover:bg-amber-400 text-gray-950 font-extrabold text-sm rounded-xl shadow-lg shadow-amber-500/20 transition transform active:scale-[0.99] flex items-center justify-center gap-2">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Iniciar Sesión</span>
                </button>
            </form>

            <div class="pt-2 border-t border-gray-800/80 text-center text-[11px] text-gray-500">
                Santa Cruz de la Sierra • Bolivia
            </div>
        </div>
    </div>

</body>
</html>
