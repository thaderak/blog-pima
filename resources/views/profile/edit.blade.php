@extends('layouts.app')

@section('title', 'Mi Cuenta Pima · Perfil Editorial Peru Pima')
@section('meta_description', 'Administra tu información personal, monograma editorial, preferencias textiles y seguridad de tu cuenta en Peru Pima.')

@section('content')
    <section class="min-h-[calc(100vh-12rem)] py-10 lg:py-16 relative overflow-hidden bg-gradient-to-b from-pima-100/40 via-pima-50 to-pima-50">
        {{-- Subtle ambient blur glow --}}
        <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-pima-200/40 blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 -right-24 w-96 h-96 rounded-full bg-pima-300/20 blur-3xl pointer-events-none"></div>

        <div class="max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            {{-- Top Breadcrumb & Header --}}
            <div class="mb-10 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 border-b border-pima-200/80 pb-8">
                <div>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs font-semibold tracking-wider uppercase text-pima-500 hover:text-pima-900 transition-colors group mb-4">
                        <x-icon name="arrow-left" class="w-3.5 h-3.5 group-hover:-translate-x-1 transition-transform" />
                        <span>Volver a la portada</span>
                    </a>

                    <div class="flex items-center gap-2.5 mb-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full glass-pill text-[10px] font-semibold tracking-[0.2em] uppercase text-pima-800 shadow-2xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-pima-gold"></span>
                            <span>Espacio Personal</span>
                        </span>
                    </div>

                    <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl text-pima-900 font-normal tracking-tight">
                        Mi Cuenta Pima
                    </h1>
                    <p class="text-sm text-pima-600 font-light mt-1.5 max-w-xl">
                        Personaliza tu identidad editorial, tus preferencias de tejidos de algodón Pima y la seguridad de tu acceso.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <a 
                        href="{{ route('blog.index') }}" 
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-xs font-semibold uppercase tracking-wider bg-white border border-pima-200 text-pima-800 hover:bg-pima-100 transition-colors shadow-2xs"
                    >
                        <span>Explorar Artículos</span>
                        <x-icon name="arrow-right" class="w-3.5 h-3.5" />
                    </a>
                </div>
            </div>

            {{-- Main 2-Column Editorial Layout --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                {{-- Left Column: Luxury Identity Card & Quick Anchor Nav (4 Cols) --}}
                <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-28">
                    
                    {{-- Member Editorial Card --}}
                    <div class="relative rounded-3xl overflow-hidden bg-pima-900 text-white shadow-xl border border-pima-800">
                        <div class="absolute inset-0 z-0">
                            <img 
                                src="{{ asset('images/blog/hero-editorial.jpg') }}" 
                                alt="Peru Pima Textura" 
                                class="w-full h-full object-cover opacity-20 mix-blend-luminosity scale-105"
                            />
                            <div class="absolute inset-0 bg-gradient-to-b from-pima-900/70 via-pima-900/90 to-pima-900"></div>
                        </div>

                        <div class="relative z-10 p-8 text-center flex flex-col items-center">
                            {{-- Live Monogram Avatar --}}
                            <div 
                                id="profile-monogram-preview"
                                class="w-20 h-20 rounded-full flex items-center justify-center font-serif text-2xl font-semibold tracking-wider shadow-xl ring-4 ring-white/15 transition-all duration-300 mb-4 {{ $user->avatar_classes }}"
                            >
                                {{ $user->initials }}
                            </div>

                            <span class="text-[10px] tracking-[0.22em] uppercase text-pima-gold font-semibold mb-1">
                                Miembro Editorial
                            </span>

                            <h2 id="profile-sidebar-name" class="font-serif text-2xl font-medium text-white leading-snug">
                                {{ $user->name }}
                            </h2>

                            <p class="text-xs text-pima-300 font-light mt-0.5 break-all">
                                {{ $user->email }}
                            </p>

                            @if ($user->city || $user->preferred_weave_label)
                                <div class="mt-4 flex flex-wrap items-center justify-center gap-2">
                                    @if ($user->city)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-white/10 text-[11px] text-pima-100">
                                            <x-icon name="map-pin" class="w-3 h-3 text-pima-gold" />
                                            <span>{{ $user->city }}</span>
                                        </span>
                                    @endif

                                    @if ($user->preferred_weave_label)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-white/10 text-[11px] text-pima-100">
                                            <x-icon name="sparkles" class="w-3 h-3 text-pima-gold" />
                                            <span>{{ $user->preferred_weave_label }}</span>
                                        </span>
                                    @endif
                                </div>
                            @endif

                            @if ($user->bio)
                                <p class="mt-5 pt-5 border-t border-white/10 text-xs text-pima-300 font-light italic leading-relaxed">
                                    “{{ $user->bio }}”
                                </p>
                            @endif

                            <div class="mt-6 pt-5 border-t border-white/10 w-full flex items-center justify-between text-[11px] text-pima-400">
                                <span>Miembro desde</span>
                                <span class="text-pima-200 font-medium">{{ $user->created_at?->translatedFormat('M Y') ?? 'Nov 2026' }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Section Navigation Card --}}
                    <nav class="bg-white rounded-2xl p-3 border border-pima-200/80 shadow-xs space-y-1 text-xs font-medium">
                        <a href="#informacion-personal" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-pima-800 hover:bg-pima-100/70 hover:text-pima-900 transition-colors">
                            <x-icon name="user" class="w-4 h-4 text-pima-500" />
                            <span>Información Personal</span>
                        </a>
                        <a href="#preferencias-textiles" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-pima-800 hover:bg-pima-100/70 hover:text-pima-900 transition-colors">
                            <x-icon name="sliders" class="w-4 h-4 text-pima-500" />
                            <span>Preferencias Textiles</span>
                        </a>
                        <a href="#seguridad-acceso" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-pima-800 hover:bg-pima-100/70 hover:text-pima-900 transition-colors">
                            <x-icon name="shield" class="w-4 h-4 text-pima-500" />
                            <span>Seguridad y Contraseña</span>
                        </a>
                        <a href="#privacidad-cuenta" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-red-700/80 hover:bg-red-50 hover:text-red-800 transition-colors">
                            <x-icon name="trash" class="w-4 h-4" />
                            <span>Privacidad de Cuenta</span>
                        </a>
                    </nav>
                </aside>

                {{-- Right Column: Interactive Forms (8 Cols) --}}
                <div class="lg:col-span-8 space-y-8">

                    {{-- CARD 1: Profile & Textile Preferences Form --}}
                    <form 
                        id="informacion-personal"
                        method="POST" 
                        action="{{ route('profile.update') }}" 
                        class="bg-white rounded-3xl p-6 sm:p-10 border border-pima-200/80 shadow-sm space-y-8"
                    >
                        @csrf
                        @method('PUT')

                        {{-- Section Header --}}
                        <div class="border-b border-pima-200/70 pb-5">
                            <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-pima-gold block mb-1">
                                Identidad Editorial
                            </span>
                            <h2 class="font-serif text-2xl sm:text-3xl text-pima-900 font-normal">
                                Información Personal
                            </h2>
                            <p class="text-xs text-pima-500 font-light mt-1">
                                Actualiza tus datos de contacto, biografía y el tono de tu monograma en la comunidad.
                            </p>
                        </div>

                        {{-- Validation Errors for Profile --}}
                        @if ($errors->profileUpdate->any())
                            <div class="p-4 rounded-2xl bg-red-50/80 border border-red-200 text-red-800 text-xs flex items-start gap-3">
                                <div class="w-5 h-5 rounded-full bg-red-100 flex items-center justify-center text-red-600 flex-shrink-0 mt-0.5">
                                    <x-icon name="x" class="w-3 h-3" />
                                </div>
                                <div>
                                    <span class="font-semibold block mb-0.5">Revisa los datos ingresados:</span>
                                    <ul class="list-disc pl-4 space-y-0.5 text-red-700">
                                        @foreach ($errors->profileUpdate->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        {{-- Monogram Color Picker --}}
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-pima-700 mb-3">
                                Tono de tu Monograma Editorial
                            </label>
                            <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5">
                                @foreach ($avatarThemes as $key => $theme)
                                    <label class="relative cursor-pointer group">
                                        <input 
                                            type="radio" 
                                            name="avatar_color" 
                                            value="{{ $key }}"
                                            data-theme-classes="{{ $theme['classes'] }}"
                                            class="sr-only peer avatar-theme-radio"
                                            {{ old('avatar_color', $user->avatar_color ?? 'charcoal') === $key ? 'checked' : '' }}
                                        />
                                        <div class="flex flex-col items-center gap-1.5 p-3 rounded-2xl border border-pima-200 bg-pima-50/40 peer-checked:border-pima-900 peer-checked:bg-pima-100/70 peer-checked:ring-1 peer-checked:ring-pima-900 hover:border-pima-400 transition-all">
                                            <span 
                                                class="w-7 h-7 rounded-full shadow-xs border border-black/10 transition-transform group-hover:scale-110" 
                                                style="background-color: {{ $theme['swatch'] }};"
                                            ></span>
                                            <span class="text-[11px] font-medium text-pima-800 text-center leading-tight">
                                                {{ $theme['label'] }}
                                            </span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Name & Email Grid --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="profile-name" class="block text-xs font-semibold uppercase tracking-wider text-pima-700 mb-2">
                                    Nombre Completo
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-pima-400">
                                        <x-icon name="user" class="w-4 h-4" />
                                    </div>
                                    <input 
                                        id="profile-name" 
                                        type="text" 
                                        name="name" 
                                        value="{{ old('name', $user->name) }}" 
                                        required
                                        class="w-full pl-11 pr-4 py-3 text-sm rounded-2xl bg-pima-50/60 border @if($errors->profileUpdate->has('name')) border-red-400 @else border-pima-200 focus:border-pima-900 focus:ring-pima-900 @endif focus:bg-white focus:outline-none focus:ring-1 transition-all text-pima-900 placeholder-pima-400"
                                    />
                                </div>
                            </div>

                            <div>
                                <label for="profile-email" class="block text-xs font-semibold uppercase tracking-wider text-pima-700 mb-2">
                                    Correo Electrónico
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-pima-400">
                                        <x-icon name="mail" class="w-4 h-4" />
                                    </div>
                                    <input 
                                        id="profile-email" 
                                        type="email" 
                                        name="email" 
                                        value="{{ old('email', $user->email) }}" 
                                        required
                                        class="w-full pl-11 pr-4 py-3 text-sm rounded-2xl bg-pima-50/60 border @if($errors->profileUpdate->has('email')) border-red-400 @else border-pima-200 focus:border-pima-900 focus:ring-pima-900 @endif focus:bg-white focus:outline-none focus:ring-1 transition-all text-pima-900 placeholder-pima-400"
                                    />
                                </div>
                            </div>
                        </div>

                        {{-- Phone & City Grid --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="profile-phone" class="block text-xs font-semibold uppercase tracking-wider text-pima-700 mb-2">
                                    Teléfono / WhatsApp <span class="text-pima-400 font-normal normal-case">(Opcional)</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-pima-400">
                                        <x-icon name="phone" class="w-4 h-4" />
                                    </div>
                                    <input 
                                        id="profile-phone" 
                                        type="text" 
                                        name="phone" 
                                        value="{{ old('phone', $user->phone) }}" 
                                        placeholder="+51 999 999 999"
                                        class="w-full pl-11 pr-4 py-3 text-sm rounded-2xl bg-pima-50/60 border @if($errors->profileUpdate->has('phone')) border-red-400 @else border-pima-200 focus:border-pima-900 focus:ring-pima-900 @endif focus:bg-white focus:outline-none focus:ring-1 transition-all text-pima-900 placeholder-pima-400"
                                    />
                                </div>
                            </div>

                            <div>
                                <label for="profile-city" class="block text-xs font-semibold uppercase tracking-wider text-pima-700 mb-2">
                                    Ciudad / País <span class="text-pima-400 font-normal normal-case">(Opcional)</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-pima-400">
                                        <x-icon name="map-pin" class="w-4 h-4" />
                                    </div>
                                    <input 
                                        id="profile-city" 
                                        type="text" 
                                        name="city" 
                                        value="{{ old('city', $user->city) }}" 
                                        placeholder="Ej. Lima, Perú"
                                        class="w-full pl-11 pr-4 py-3 text-sm rounded-2xl bg-pima-50/60 border @if($errors->profileUpdate->has('city')) border-red-400 @else border-pima-200 focus:border-pima-900 focus:ring-pima-900 @endif focus:bg-white focus:outline-none focus:ring-1 transition-all text-pima-900 placeholder-pima-400"
                                    />
                                </div>
                            </div>
                        </div>

                        {{-- Bio --}}
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label for="profile-bio" class="block text-xs font-semibold uppercase tracking-wider text-pima-700">
                                    Nota Personal / Biografía <span class="text-pima-400 font-normal normal-case">(Opcional)</span>
                                </label>
                                <span id="bio-counter" class="text-[11px] text-pima-400 font-mono">
                                    {{ mb_strlen(old('bio', $user->bio ?? '')) }} / 400
                                </span>
                            </div>
                            <textarea 
                                id="profile-bio" 
                                name="bio" 
                                rows="3" 
                                maxlength="400"
                                placeholder="Cuéntanos sobre tu estilo de descanso, diseño interior o rituales favoritos en casa..."
                                class="w-full px-4 py-3 text-sm rounded-2xl bg-pima-50/60 border @if($errors->profileUpdate->has('bio')) border-red-400 @else border-pima-200 focus:border-pima-900 focus:ring-pima-900 @endif focus:bg-white focus:outline-none focus:ring-1 transition-all text-pima-900 placeholder-pima-400 resize-none"
                            >{{ old('bio', $user->bio) }}</textarea>
                        </div>

                        {{-- Sub-section: Textile Preferences --}}
                        <div id="preferencias-textiles" class="pt-6 border-t border-pima-200/70 space-y-5">
                            <div>
                                <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-pima-gold block mb-1">
                                    Curaduría Personalizada
                                </span>
                                <h3 class="font-serif text-xl sm:text-2xl text-pima-900 font-normal">
                                    Preferencias Textiles & Boletín
                                </h3>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-pima-700 mb-3">
                                    Tejido de Algodón Pima Favorito
                                </label>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    @foreach ($weavePreferences as $key => $weave)
                                        <label class="relative cursor-pointer">
                                            <input 
                                                type="radio" 
                                                name="preferred_weave" 
                                                value="{{ $key }}" 
                                                class="sr-only peer"
                                                {{ old('preferred_weave', $user->preferred_weave) === $key ? 'checked' : '' }}
                                            />
                                            <div class="h-full p-4 rounded-2xl border border-pima-200 bg-pima-50/40 peer-checked:border-pima-900 peer-checked:bg-pima-100/70 peer-checked:ring-1 peer-checked:ring-pima-900 peer-checked:[&_.weave-ring]:border-pima-900 peer-checked:[&_.weave-dot]:opacity-100 hover:border-pima-400 transition-all">
                                                <div class="flex items-center justify-between mb-1.5">
                                                    <span class="font-serif text-base font-semibold text-pima-900">{{ $weave['title'] }}</span>
                                                    <span class="weave-ring w-4 h-4 rounded-full border border-pima-300 flex items-center justify-center transition-colors">
                                                        <span class="weave-dot w-2 h-2 rounded-full bg-pima-gold opacity-0 transition-opacity"></span>
                                                    </span>
                                                </div>
                                                <p class="text-[11px] text-pima-600 font-light leading-relaxed">
                                                    {{ $weave['subtitle'] }}
                                                </p>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Newsletter Toggle --}}
                            <div class="flex items-center justify-between gap-4 p-4 rounded-2xl bg-pima-50/70 border border-pima-200/80">
                                <div>
                                    <span class="text-sm font-medium text-pima-900 block">Recibir El Diario Pima mensual</span>
                                    <span class="text-xs text-pima-500 font-light">Nuevos ensayos de bienestar, guías de cuidado y acceso anticipado a colecciones.</span>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                    <input 
                                        type="checkbox" 
                                        name="newsletter_subscribed" 
                                        value="1" 
                                        class="sr-only peer"
                                        {{ old('newsletter_subscribed', $user->newsletter_subscribed) ? 'checked' : '' }}
                                    />
                                    <div class="w-11 h-6 bg-pima-300 rounded-full peer peer-checked:bg-pima-900 transition-colors after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full shadow-inner"></div>
                                </label>
                            </div>
                        </div>

                        {{-- Save Button --}}
                        <div class="pt-4 flex justify-end">
                            <button 
                                type="submit" 
                                class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-pima-900 text-white hover:bg-pima-800 text-xs font-semibold uppercase tracking-[0.18em] transition-all duration-300 shadow-lg hover:shadow-xl cursor-pointer"
                            >
                                <x-icon name="check" class="w-4 h-4 text-pima-gold" />
                                <span>Guardar Cambios</span>
                            </button>
                        </div>
                    </form>

                    {{-- CARD 2: Security & Password Update --}}
                    <form 
                        id="seguridad-acceso"
                        method="POST" 
                        action="{{ route('profile.password') }}" 
                        class="bg-white rounded-3xl p-6 sm:p-10 border border-pima-200/80 shadow-sm space-y-6"
                    >
                        @csrf
                        @method('PUT')

                        <div class="border-b border-pima-200/70 pb-5">
                            <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-pima-gold block mb-1">
                                Protección de Acceso
                            </span>
                            <h2 class="font-serif text-2xl sm:text-3xl text-pima-900 font-normal">
                                Seguridad y Contraseña
                            </h2>
                            <p class="text-xs text-pima-500 font-light mt-1">
                                Utiliza una contraseña única de al menos 8 caracteres para resguardar tu cuenta.
                            </p>
                        </div>

                        @if ($errors->passwordUpdate->any())
                            <div class="p-4 rounded-2xl bg-red-50/80 border border-red-200 text-red-800 text-xs flex items-start gap-3">
                                <div class="w-5 h-5 rounded-full bg-red-100 flex items-center justify-center text-red-600 flex-shrink-0 mt-0.5">
                                    <x-icon name="x" class="w-3 h-3" />
                                </div>
                                <div>
                                    <span class="font-semibold block mb-0.5">No se pudo actualizar la contraseña:</span>
                                    <ul class="list-disc pl-4 space-y-0.5 text-red-700">
                                        @foreach ($errors->passwordUpdate->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        {{-- Current Password --}}
                        <div>
                            <label for="current_password" class="block text-xs font-semibold uppercase tracking-wider text-pima-700 mb-2">
                                Contraseña Actual
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-pima-400">
                                    <x-icon name="lock" class="w-4 h-4" />
                                </div>
                                <input 
                                    id="current_password" 
                                    type="password" 
                                    name="current_password" 
                                    required 
                                    placeholder="Ingresa tu contraseña vigente"
                                    class="w-full pl-11 pr-12 py-3 text-sm rounded-2xl bg-pima-50/60 border @if($errors->passwordUpdate->has('current_password')) border-red-400 @else border-pima-200 focus:border-pima-900 focus:ring-pima-900 @endif focus:bg-white focus:outline-none focus:ring-1 transition-all text-pima-900 placeholder-pima-400"
                                />
                                <button type="button" onclick="toggleProfilePassword('current_password', this)" class="absolute inset-y-0 right-0 pr-4 flex items-center text-pima-400 hover:text-pima-700 transition-colors cursor-pointer" aria-label="Mostrar contraseña actual">
                                    <x-icon name="eye" class="w-4 h-4 eye-open" />
                                    <x-icon name="eye-off" class="w-4 h-4 eye-closed hidden" />
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="new_password" class="block text-xs font-semibold uppercase tracking-wider text-pima-700 mb-2">
                                    Nueva Contraseña
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-pima-400">
                                        <x-icon name="shield" class="w-4 h-4" />
                                    </div>
                                    <input 
                                        id="new_password" 
                                        type="password" 
                                        name="password" 
                                        required 
                                        placeholder="Mínimo 8 caracteres"
                                        class="w-full pl-11 pr-12 py-3 text-sm rounded-2xl bg-pima-50/60 border @if($errors->passwordUpdate->has('password')) border-red-400 @else border-pima-200 focus:border-pima-900 focus:ring-pima-900 @endif focus:bg-white focus:outline-none focus:ring-1 transition-all text-pima-900 placeholder-pima-400"
                                    />
                                    <button type="button" onclick="toggleProfilePassword('new_password', this)" class="absolute inset-y-0 right-0 pr-4 flex items-center text-pima-400 hover:text-pima-700 transition-colors cursor-pointer" aria-label="Mostrar nueva contraseña">
                                        <x-icon name="eye" class="w-4 h-4 eye-open" />
                                        <x-icon name="eye-off" class="w-4 h-4 eye-closed hidden" />
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label for="new_password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-pima-700 mb-2">
                                    Confirmar Nueva Contraseña
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-pima-400">
                                        <x-icon name="check" class="w-4 h-4" />
                                    </div>
                                    <input 
                                        id="new_password_confirmation" 
                                        type="password" 
                                        name="password_confirmation" 
                                        required 
                                        placeholder="Repite la nueva contraseña"
                                        class="w-full pl-11 pr-12 py-3 text-sm rounded-2xl bg-pima-50/60 border border-pima-200 focus:border-pima-900 focus:ring-pima-900 focus:bg-white focus:outline-none focus:ring-1 transition-all text-pima-900 placeholder-pima-400"
                                    />
                                    <button type="button" onclick="toggleProfilePassword('new_password_confirmation', this)" class="absolute inset-y-0 right-0 pr-4 flex items-center text-pima-400 hover:text-pima-700 transition-colors cursor-pointer" aria-label="Mostrar confirmación de contraseña">
                                        <x-icon name="eye" class="w-4 h-4 eye-open" />
                                        <x-icon name="eye-off" class="w-4 h-4 eye-closed hidden" />
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2 flex justify-end">
                            <button 
                                type="submit" 
                                class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-pima-100 text-pima-900 hover:bg-pima-200 border border-pima-300/70 text-xs font-semibold uppercase tracking-[0.18em] transition-all cursor-pointer"
                            >
                                <x-icon name="lock" class="w-3.5 h-3.5 text-pima-700" />
                                <span>Actualizar Contraseña</span>
                            </button>
                        </div>
                    </form>

                    {{-- CARD 3: Account Privacy / Deletion --}}
                    <div 
                        id="privacidad-cuenta"
                        class="bg-white rounded-3xl p-6 sm:p-10 border border-red-200/70 shadow-sm space-y-5"
                    >
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div>
                                <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-red-600 block mb-1">
                                    Privacidad y Control
                                </span>
                                <h2 class="font-serif text-2xl text-pima-900 font-normal">
                                    Eliminar Cuenta
                                </h2>
                                <p class="text-xs text-pima-500 font-light mt-1 max-w-xl">
                                    Al eliminar tu cuenta, tus datos personales y preferencias editoriales serán removidos de forma permanente.
                                </p>
                            </div>

                            <button 
                                type="button"
                                onclick="document.getElementById('delete-account-panel').classList.toggle('hidden')"
                                class="shrink-0 inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-red-300 text-red-700 hover:bg-red-50 text-xs font-semibold uppercase tracking-wider transition-colors cursor-pointer"
                            >
                                <x-icon name="trash" class="w-3.5 h-3.5" />
                                <span>Gestionar Baja</span>
                            </button>
                        </div>

                        <form 
                            id="delete-account-panel"
                            method="POST" 
                            action="{{ route('profile.destroy') }}" 
                            class="{{ $errors->accountDeletion->any() ? '' : 'hidden' }} pt-5 border-t border-red-100 space-y-4"
                        >
                            @csrf
                            @method('DELETE')

                            @if ($errors->accountDeletion->any())
                                <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700">
                                    @foreach ($errors->accountDeletion->all() as $error)
                                        <p>{{ $error }}</p>
                                    @endforeach
                                </div>
                            @endif

                            <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
                                <div class="flex-1">
                                    <label for="delete_password" class="block text-xs font-semibold uppercase tracking-wider text-red-800 mb-1.5">
                                        Confirma con tu contraseña actual
                                    </label>
                                    <input 
                                        id="delete_password" 
                                        type="password" 
                                        name="delete_password" 
                                        required 
                                        placeholder="Contraseña para confirmar eliminación"
                                        class="w-full px-4 py-2.5 text-sm rounded-2xl bg-red-50/40 border border-red-200 focus:bg-white focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 text-pima-900 placeholder-red-300"
                                    />
                                </div>

                                <button 
                                    type="submit" 
                                    class="px-6 py-2.5 rounded-full bg-red-700 hover:bg-red-800 text-white text-xs font-semibold uppercase tracking-wider transition-colors cursor-pointer whitespace-nowrap"
                                >
                                    Eliminar Permanentemente
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <script>
        function toggleProfilePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const eyeOpen = btn.querySelector('.eye-open');
            const eyeClosed = btn.querySelector('.eye-closed');

            if (input.type === 'password') {
                input.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const nameInput = document.getElementById('profile-name');
            const sidebarName = document.getElementById('profile-sidebar-name');
            const previewBadge = document.getElementById('profile-monogram-preview');
            const bioInput = document.getElementById('profile-bio');
            const bioCounter = document.getElementById('bio-counter');
            const themeRadios = document.querySelectorAll('.avatar-theme-radio');

            const allThemeClasses = [
                @foreach ($avatarThemes as $theme)
                    ...@json(explode(' ', $theme['classes'])),
                @endforeach
            ];

            if (nameInput && sidebarName && previewBadge) {
                nameInput.addEventListener('input', function () {
                    const raw = this.value.trim();
                    sidebarName.textContent = raw || 'Miembro Pima';

                    const parts = raw.split(/\s+/).filter(Boolean).slice(0, 2);
                    const initials = parts.map(p => p.charAt(0).toUpperCase()).join('');
                    previewBadge.textContent = initials || 'PP';
                });
            }

            if (bioInput && bioCounter) {
                bioInput.addEventListener('input', function () {
                    bioCounter.textContent = this.value.length + ' / 400';
                });
            }

            themeRadios.forEach(function (radio) {
                radio.addEventListener('change', function () {
                    if (!previewBadge) return;
                    const newClasses = (this.dataset.themeClasses || '').split(' ').filter(Boolean);
                    previewBadge.classList.remove(...allThemeClasses);
                    previewBadge.classList.add(...newClasses);
                });
            });
        });
    </script>
@endsection
