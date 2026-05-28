<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Weko Scholink</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-950 font-sans text-white antialiased">
        <main class="min-h-screen overflow-hidden">
            <section class="relative flex min-h-screen flex-col">
                <div class="absolute inset-0">
                    <div class="h-full w-full bg-[linear-gradient(135deg,rgba(15,23,42,0.96),rgba(20,83,45,0.9)_48%,rgba(113,63,18,0.82))]"></div>
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(255,255,255,0.18),transparent_34%),linear-gradient(90deg,rgba(15,23,42,0.96),rgba(15,23,42,0.46))]"></div>
                    <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-slate-950 to-transparent"></div>
                </div>

                <header class="relative z-10 mx-auto flex w-full max-w-7xl items-center justify-between px-5 py-5 sm:px-8">
                    <a href="{{ url('/') }}" class="flex items-center gap-3">
                        <img src="{{ asset('assets/img/weko-scholink-logo.png') }}" alt="Weko Scholink logo" class="h-12 w-12 rounded-md bg-white object-contain p-1 shadow-sm">
                        <span class="text-lg font-bold">Weko Scholink</span>
                    </a>

                    @if (Route::has('login'))
                        <nav class="flex items-center gap-2 text-sm font-semibold">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="rounded-md bg-white px-4 py-2 text-slate-950 shadow-sm transition hover:bg-emerald-50">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="rounded-md px-4 py-2 text-white/90 transition hover:bg-white/10 hover:text-white">
                                    Log in
                                </a>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="rounded-md bg-white px-4 py-2 text-slate-950 shadow-sm transition hover:bg-emerald-50">
                                        Register
                                    </a>
                                @endif
                            @endauth
                        </nav>
                    @endif
                </header>

                <div class="relative z-10 mx-auto grid w-full max-w-7xl flex-1 items-center gap-10 px-5 pb-16 pt-8 sm:px-8 lg:grid-cols-[1.02fr_0.98fr] lg:pb-20">
                    <div class="max-w-3xl">
                        <p class="mb-5 inline-flex rounded-md border border-white/20 bg-white/10 px-3 py-1 text-sm font-semibold text-emerald-50 backdrop-blur">
                            School operations, connected
                        </p>
                        <h1 class="max-w-4xl text-5xl font-extrabold leading-none tracking-normal text-white sm:text-6xl lg:text-7xl">
                            Weko Scholink
                        </h1>
                        <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-100 sm:text-xl">
                            Manage students, teachers, classes, subjects, attendance, exams, results, and fee payments from one focused school workspace.
                        </p>

                        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center rounded-md bg-emerald-400 px-6 py-3 text-base font-bold text-slate-950 shadow-lg shadow-emerald-950/30 transition hover:bg-emerald-300">
                                    Open dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-md bg-emerald-400 px-6 py-3 text-base font-bold text-slate-950 shadow-lg shadow-emerald-950/30 transition hover:bg-emerald-300">
                                    Access portal
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-md border border-white/25 px-6 py-3 text-base font-bold text-white transition hover:bg-white/10">
                                        Create account
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>

                    <div class="relative">
                        <div class="rounded-md border border-white/15 bg-white/95 p-4 text-slate-950 shadow-2xl shadow-slate-950/35">
                            <div class="mb-4 flex items-center justify-between border-b border-slate-200 pb-4">
                                <div>
                                    <p class="text-sm font-semibold text-slate-500">Today</p>
                                    <h2 class="text-2xl font-extrabold text-slate-950">School overview</h2>
                                </div>
                                <span class="rounded-md bg-emerald-100 px-3 py-1 text-sm font-bold text-emerald-800">Live</span>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div class="rounded-md bg-slate-100 p-4">
                                    <p class="text-sm font-semibold text-slate-500">Students</p>
                                    <p class="mt-3 text-3xl font-extrabold">1,248</p>
                                </div>
                                <div class="rounded-md bg-amber-100 p-4">
                                    <p class="text-sm font-semibold text-amber-700">Teachers</p>
                                    <p class="mt-3 text-3xl font-extrabold text-amber-950">84</p>
                                </div>
                                <div class="rounded-md bg-emerald-100 p-4">
                                    <p class="text-sm font-semibold text-emerald-700">Attendance</p>
                                    <p class="mt-3 text-3xl font-extrabold text-emerald-950">96%</p>
                                </div>
                                <div class="rounded-md bg-sky-100 p-4">
                                    <p class="text-sm font-semibold text-sky-700">Fees paid</p>
                                    <p class="mt-3 text-3xl font-extrabold text-sky-950">78%</p>
                                </div>
                            </div>

                            <div class="mt-4 rounded-md border border-slate-200 p-4">
                                <div class="mb-3 flex items-center justify-between">
                                    <h3 class="font-bold">Academic modules</h3>
                                    <span class="text-sm font-semibold text-slate-500">8 active</span>
                                </div>
                                <div class="space-y-3">
                                    @foreach (['Student records', 'Class assignments', 'Exam results', 'Fee tracking'] as $module)
                                        <div class="flex items-center justify-between rounded-md bg-slate-50 px-3 py-2">
                                            <span class="text-sm font-semibold text-slate-700">{{ $module }}</span>
                                            <span class="h-2 w-16 rounded-full bg-emerald-400"></span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </body>
</html>
