<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0f172a">
    <meta name="description" content="Portal de asistencia para registrar entrada, descansos y salida del personal.">
    <title>Iniciar sesión · Registro de Asistencia</title>

    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='22' fill='%230f172a'/%3E%3Ccircle cx='50' cy='50' r='26' fill='none' stroke='%2334d399' stroke-width='7'/%3E%3Cpath d='M50 34v17l11 7' fill='none' stroke='%2334d399' stroke-width='7' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body class="min-h-full page-bg text-slate-900 antialiased selection:bg-emerald-200/70" data-timezone="America/Matamoros">

    <div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-8 sm:px-6 sm:py-12">

        <main class="w-full max-w-5xl fade-up">
            <div class="grid overflow-hidden rounded-[1.75rem] bg-white shadow-[0_24px_70px_-24px_rgba(15,23,42,0.28)] ring-1 ring-slate-900/5 lg:grid-cols-2">

                <!-- ============ Brand panel ============ -->
                <section class="relative hidden flex-col justify-between overflow-hidden bg-slate-900 p-10 text-white lg:flex xl:p-12">

                    <!-- Decorative layers -->
                    <div class="pointer-events-none absolute inset-0 brand-grid" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -left-24 top-24 h-72 w-72 rounded-full bg-emerald-400/20 blur-3xl" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -bottom-32 -right-20 h-80 w-80 rounded-full bg-sky-400/15 blur-3xl" aria-hidden="true"></div>

                    <!-- Brand -->
                    <div class="relative flex items-center gap-3.5">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/10 ring-1 ring-white/15 backdrop-blur">
                            <svg class="h-6 w-6 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[1.05rem] font-semibold tracking-tight">Registro de Asistencia</p>
                            <p class="text-[0.68rem] font-medium uppercase tracking-[0.18em] text-slate-400">Monadez</p>
                        </div>
                    </div>

                    <!-- Clock -->
                    <div class="relative flex flex-1 flex-col justify-center py-10">
                        <p class="mb-3 text-[0.68rem] font-semibold uppercase tracking-[0.22em] text-emerald-300/90">Hora del sitio</p>
                        <p id="clock" class="text-5xl font-semibold tabular-nums tracking-tight text-white xl:text-[3.5rem]">--:--:--</p>
                        <p id="today" class="mt-3 text-sm capitalize text-slate-400 first-letter:uppercase">Cargando fecha…</p>
                    </div>

                    <!-- Footer note -->
                    <div class="relative flex items-center gap-2.5 border-t border-white/10 pt-6 text-[0.72rem] text-slate-400">
                        <span class="h-1.5 w-1.5 flex-none rounded-full bg-emerald-400"></span>
                        Los registros se sellan con la hora del servidor.
                    </div>
                </section>

                <!-- ============ Login panel ============ -->
                <section class="flex flex-col justify-center px-6 py-9 sm:px-10 sm:py-12 lg:px-11 xl:px-14">

                    <!-- Mobile brand -->
                    <div class="mb-8 flex items-center gap-3 lg:hidden">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-900">
                            <svg class="h-5 w-5 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold tracking-tight text-slate-900">Registro de Asistencia</p>
                            <p class="text-[0.62rem] font-medium uppercase tracking-[0.16em] text-slate-500">Monadez</p>
                        </div>
                    </div>

                    <!-- Heading -->
                    <div>
                        <p class="mb-2 text-[0.68rem] font-semibold uppercase tracking-[0.2em] text-emerald-600">Portal de asistencia</p>
                        <h1 class="text-[1.9rem] font-semibold tracking-tight text-slate-900 sm:text-3xl">Iniciar sesión</h1>
                        <p class="mt-2.5 text-sm leading-relaxed text-slate-500">
                            Ingresa con tu usuario para registrar tu entrada, descansos y salida.
                        </p>
                    </div>

                    <!-- Error alert (server-side: render visible when credentials are invalid) -->
                    <div id="login-error" class="hidden" role="alert" aria-live="polite">
                        <div class="mt-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-3.5">
                            <svg class="mt-px h-5 w-5 flex-none text-red-500" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                            </svg>
                            <p class="text-sm leading-relaxed text-red-800">
                                Usuario o contraseña incorrectos. Intenta de nuevo.
                            </p>
                        </div>
                    </div>

                    <!-- Form -->
                    <form action="" method="post" class="mt-7 space-y-5">

                        <div>
                            <label for="username" class="mb-1.5 block text-sm font-medium text-slate-700">Usuario</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                    </svg>
                                </span>
                                <input
                                    type="text"
                                    id="username"
                                    name="username"
                                    placeholder="Tu usuario"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    autocapitalize="none"
                                    spellcheck="false"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 py-3.5 pl-11 pr-4 text-[0.95rem] text-slate-900 placeholder:text-slate-400 transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Contraseña</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                                    </svg>
                                </span>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="••••••••"
                                    required
                                    autocomplete="current-password"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 py-3.5 pl-11 pr-12 text-[0.95rem] text-slate-900 placeholder:text-slate-400 transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10"
                                >
                                <button
                                    type="button"
                                    id="toggle-password"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 transition hover:text-slate-600 focus:outline-none focus-visible:text-emerald-600"
                                    aria-label="Mostrar contraseña"
                                    aria-pressed="false"
                                >
                                    <svg id="eye-open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                    <svg id="eye-closed" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>
                            <p id="caps-warning" class="mt-2 hidden text-xs font-medium text-amber-600">
                                Bloq Mayús está activado.
                            </p>
                        </div>

                        <button
                            type="submit"
                            id="submit-button"
                            class="group relative mt-1 flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-slate-900/10 transition hover:bg-slate-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-slate-900/20 active:scale-[0.995] disabled:cursor-wait disabled:opacity-80"
                        >
                            <svg id="submit-spinner" class="hidden h-4 w-4 animate-spin text-white" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z"></path>
                            </svg>
                            <span id="submit-label">Entrar</span>
                            <svg id="submit-arrow" class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </button>
                    </form>

                    <!-- Help -->
                    <p class="mt-5 text-center text-xs leading-relaxed text-slate-500">
                        ¿Problemas para entrar? Contacta al administrador.
                    </p>

                </section>
            </div>
        </main>

        <footer class="mt-6 text-center text-[0.68rem] text-slate-400">
            © <span id="year">2026</span> Registro de Asistencia Monadez · Uso interno
        </footer>
    </div>

    <script>
        (function () {
            'use strict';

            /* ---------- Password visibility ---------- */
            const password = document.getElementById('password');
            const toggle = document.getElementById('toggle-password');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');

            toggle.addEventListener('click', function () {
                const show = password.type === 'password';
                password.type = show ? 'text' : 'password';
                eyeOpen.classList.toggle('hidden', show);
                eyeClosed.classList.toggle('hidden', !show);
                toggle.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
                toggle.setAttribute('aria-pressed', String(show));
                password.focus({ preventScroll: true });
            });

            /* ---------- Caps lock hint ---------- */
            const capsWarning = document.getElementById('caps-warning');

            function updateCapsLock(event) {
                if (typeof event.getModifierState !== 'function') return;
                capsWarning.classList.toggle('hidden', !event.getModifierState('CapsLock'));
            }

            password.addEventListener('keydown', updateCapsLock);
            password.addEventListener('keyup', updateCapsLock);
            password.addEventListener('blur', function () {
                capsWarning.classList.add('hidden');
            });

            /* ---------- Submit state ---------- */
            const form = document.querySelector('form');
            const submitButton = document.getElementById('submit-button');
            const submitLabel = document.getElementById('submit-label');
            const submitSpinner = document.getElementById('submit-spinner');
            const submitArrow = document.getElementById('submit-arrow');

            form.addEventListener('submit', function () {
                submitButton.disabled = true;
                submitLabel.textContent = 'Entrando…';
                submitSpinner.classList.remove('hidden');
                submitArrow.classList.add('hidden');
            });

            window.addEventListener('pageshow', function () {
                submitButton.disabled = false;
                submitLabel.textContent = 'Entrar';
                submitSpinner.classList.add('hidden');
                submitArrow.classList.remove('hidden');
            });

            /* ---------- Live clock ---------- */
            const clock = document.getElementById('clock');
            const today = document.getElementById('today');
            const siteTimezone = document.body.dataset.timezone || 'America/Matamoros';

            function tick() {
                const now = new Date();

                clock.textContent = new Intl.DateTimeFormat('es-MX', {
                    timeZone: siteTimezone,
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false
                }).format(now);

                today.textContent = new Intl.DateTimeFormat('es-MX', {
                    timeZone: siteTimezone,
                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                }).format(now);
            }

            tick();
            setInterval(tick, 1000);

            document.getElementById('year').textContent = new Date().getFullYear();
        })();
    </script>

</body>
</html>
