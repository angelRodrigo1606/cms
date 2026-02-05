@use('Illuminate\Support\Facades\Storage')
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administrador | {{ $config['brand_name'] }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
        html { scroll-behavior: smooth; }
        .preview-section { transform: scale(0.95); transform-origin: top right; }
        input:focus, textarea:focus { box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1); }
    </style>
</head>
<body class="antialiased bg-[#F3F4F6] min-h-screen">
    <!-- Header -->
    <header class="bg-[#1E3A8A] shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-white font-bold text-lg">Panel de Administración</h1>
                    <p class="text-white/60 text-sm">Gestiona el contenido de tu sitio</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 text-white/80 hover:text-white transition-colors text-sm bg-white/10 hover:bg-white/20 px-3 py-2 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    Productos
                </a>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-white/80 hover:text-white transition-colors text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Ver sitio
                </a>
                <div class="h-6 w-px bg-white/20"></div>
                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-white text-sm font-medium">{{ Auth::user()->name }}</p>
                        <p class="text-white/60 text-xs">{{ Auth::user()->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 text-white/80 hover:text-white transition-colors text-sm bg-white/10 hover:bg-white/20 px-3 py-2 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span class="hidden sm:inline">Salir</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-8 pb-24">
        <!-- Status Messages -->
        @if(session('status'))
            <div class="mb-6 bg-[#10B981]/10 border border-[#10B981]/20 rounded-xl p-4 flex items-center gap-3">
                <div class="w-8 h-8 bg-[#10B981] rounded-full flex items-center justify-center flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                </div>
                <p class="text-[#10B981] font-medium">{{ session('status') }}</p>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-8 h-8 bg-red-500 rounded-full flex items-center justify-center flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <p class="text-red-600 font-medium">Por favor corrige los siguientes errores:</p>
                </div>
                <ul class="ml-11 text-red-600 text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="config-form" method="POST" action="{{ route('admin.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Brand Section -->
            <div class="flex flex-col lg:flex-row gap-6">
                <div class="flex-1 lg:w-2/3">
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                        <div class="bg-[#1E3A8A]/5 px-6 py-4 border-b border-[#1E3A8A]/10">
                            <h2 class="font-semibold text-[#1E3A8A] flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                Información de la Marca
                            </h2>
                        </div>
                        <div class="p-6 space-y-6">
                            <div class="grid md:grid-cols-2 gap-6">
                                <div class="field-group">
                                    <label for="brand_name" class="block text-sm font-medium text-[#374151] mb-2">{{ $fields['brand_name']['label'] }}</label>
                                    <input type="text" id="brand_name" name="brand_name" value="{{ old('brand_name', $config['brand_name']) }}" maxlength="100"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1E3A8A]/20 focus:border-[#1E3A8A] transition-all outline-none">
                                </div>
                                <div class="field-group">
                                    <label for="contact_email" class="block text-sm font-medium text-[#374151] mb-2">{{ $fields['contact_email']['label'] }}</label>
                                    <input type="email" id="contact_email" name="contact_email" value="{{ old('contact_email', $config['contact_email']) }}"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1E3A8A]/20 focus:border-[#1E3A8A] transition-all outline-none">
                                </div>
                            </div>
                            <!-- Brand Logo -->
                            <div class="field-group pt-4 border-t border-gray-100">
                                <label for="brand_logo" class="block text-sm font-medium text-[#374151] mb-2">{{ $fields['brand_logo']['label'] }}</label>
                                <div class="flex items-start gap-4">
                                    <div class="w-32 h-16 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0 flex items-center justify-center">
                                        @if($config['brand_logo'])
                                            <img src="{{ Storage::url('sections/' . $config['brand_logo']) }}" alt="Logo actual" class="max-w-full max-h-full object-contain" id="brand_logo_preview">
                                        @else
                                            <img src="{{ asset('logo.jpg') }}" alt="Logo por defecto" class="max-w-full max-h-full object-contain" id="brand_logo_preview">
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <input type="file" id="brand_logo" name="brand_logo" accept="image/jpeg,image/png,image/webp"
                                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-[#1E3A8A]/5 file:text-[#1E3A8A] hover:file:bg-[#1E3A8A]/10 file:cursor-pointer"
                                            onchange="previewImage(this, 'brand_logo_preview'); previewImage(this, 'preview_brand_logo');">
                                        <p class="text-xs text-gray-400 mt-2">JPEG, PNG o WebP. Recomendado: 200x60px</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Brand Preview -->
                <div class="hidden lg:block lg:w-1/3">
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden sticky top-24">
                        <div class="bg-gray-50 px-4 py-2 border-b border-gray-100">
                            <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Vista previa</span>
                        </div>
                        <div class="preview-section">
                            <div class="bg-[#1E3A8A] px-4 py-3">
                                <div class="flex items-center justify-between">
                                    <img id="preview_brand_logo" src="{{ $config['brand_logo'] ? Storage::url('sections/' . $config['brand_logo']) : asset('logo.jpg') }}" alt="Logo" class="h-8 object-contain">
                                    <div class="flex gap-3 text-white/70 text-xs">
                                        <span>Beneficios</span>
                                        <span>Contacto</span>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-[#1E3A8A]/10 px-4 py-6 text-center">
                                <p class="text-xs text-gray-500">Header del sitio</p>
                                <p id="preview_contact_email" class="text-xs text-[#1E3A8A] mt-1">{{ $config['contact_email'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hero Section -->
            <div class="flex flex-col lg:flex-row gap-6">
                <div class="flex-1 lg:w-2/3">
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                        <div class="bg-[#F97316]/5 px-6 py-4 border-b border-[#F97316]/10">
                            <h2 class="font-semibold text-[#F97316] flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                Sección Hero (Principal)
                            </h2>
                        </div>
                        <div class="p-6 space-y-6">
                            <div class="field-group">
                                <label for="hero_title" class="block text-sm font-medium text-[#374151] mb-2">{{ $fields['hero_title']['label'] }}</label>
                                <input type="text" id="hero_title" name="hero_title" value="{{ old('hero_title', $config['hero_title']) }}" maxlength="255"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1E3A8A]/20 focus:border-[#1E3A8A] transition-all outline-none">
                            </div>
                            <div class="field-group">
                                <label for="hero_subtitle" class="block text-sm font-medium text-[#374151] mb-2">{{ $fields['hero_subtitle']['label'] }}</label>
                                <input type="text" id="hero_subtitle" name="hero_subtitle" value="{{ old('hero_subtitle', $config['hero_subtitle']) }}" maxlength="255"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1E3A8A]/20 focus:border-[#1E3A8A] transition-all outline-none">
                            </div>
                            <div class="field-group md:w-1/2">
                                <label for="hero_cta" class="block text-sm font-medium text-[#374151] mb-2">{{ $fields['hero_cta']['label'] }}</label>
                                <input type="text" id="hero_cta" name="hero_cta" value="{{ old('hero_cta', $config['hero_cta']) }}" maxlength="50"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1E3A8A]/20 focus:border-[#1E3A8A] transition-all outline-none">
                            </div>
                            <div class="field-group pt-4 border-t border-gray-100">
                                <label for="hero_image" class="block text-sm font-medium text-[#374151] mb-2">{{ $fields['hero_image']['label'] }}</label>
                                <div class="flex items-start gap-4">
                                    <div class="w-32 h-20 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0">
                                        @if($config['hero_image'])
                                            <img src="{{ Storage::url('sections/' . $config['hero_image']) }}" alt="Hero actual" class="w-full h-full object-cover" id="hero_image_preview">
                                        @else
                                            <img src="{{ asset('hero.jpg') }}" alt="Hero por defecto" class="w-full h-full object-cover" id="hero_image_preview">
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <input type="file" id="hero_image" name="hero_image" accept="image/jpeg,image/png,image/webp"
                                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-[#F97316]/5 file:text-[#F97316] hover:file:bg-[#F97316]/10 file:cursor-pointer"
                                            onchange="previewImage(this, 'hero_image_preview'); previewImage(this, 'preview_hero_bg');">
                                        <p class="text-xs text-gray-400 mt-2">JPEG, PNG o WebP. Máximo 5MB.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Hero Preview -->
                <div class="hidden lg:block lg:w-1/3">
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden sticky top-24">
                        <div class="bg-gray-50 px-4 py-2 border-b border-gray-100">
                            <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Vista previa</span>
                        </div>
                        <div class="preview-section relative h-48 overflow-hidden">
                            <img id="preview_hero_bg" src="{{ $config['hero_image'] ? Storage::url('sections/' . $config['hero_image']) : asset('hero.jpg') }}" alt="Hero BG" class="absolute inset-0 w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-r from-[#1E3A8A]/90 to-[#1E3A8A]/70"></div>
                            <div class="relative z-10 flex flex-col items-center justify-center h-full px-4 text-center">
                                <h3 id="preview_hero_title" class="text-white font-bold text-sm leading-tight mb-2">{{ $config['hero_title'] }}</h3>
                                <p id="preview_hero_subtitle" class="text-white/80 text-xs mb-3 line-clamp-2">{{ $config['hero_subtitle'] }}</p>
                                <span id="preview_hero_cta" class="bg-[#F97316] text-white text-xs font-medium px-3 py-1.5 rounded">{{ $config['hero_cta'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Benefits Section -->
            <div class="flex flex-col lg:flex-row gap-6">
                <div class="flex-1 lg:w-2/3">
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                        <div class="bg-[#10B981]/5 px-6 py-4 border-b border-[#10B981]/10">
                            <h2 class="font-semibold text-[#10B981] flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                                </svg>
                                Sección de Beneficios
                            </h2>
                        </div>
                        <div class="p-6 space-y-6">
                            <div class="grid md:grid-cols-2 gap-6">
                                <div class="field-group">
                                    <label for="benefits_title" class="block text-sm font-medium text-[#374151] mb-2">{{ $fields['benefits_title']['label'] }}</label>
                                    <input type="text" id="benefits_title" name="benefits_title" value="{{ old('benefits_title', $config['benefits_title']) }}" maxlength="100"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1E3A8A]/20 focus:border-[#1E3A8A] transition-all outline-none">
                                </div>
                                <div class="field-group">
                                    <label for="benefits_subtitle" class="block text-sm font-medium text-[#374151] mb-2">{{ $fields['benefits_subtitle']['label'] }}</label>
                                    <textarea id="benefits_subtitle" name="benefits_subtitle" rows="2" maxlength="500"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1E3A8A]/20 focus:border-[#1E3A8A] transition-all outline-none resize-none">{{ old('benefits_subtitle', $config['benefits_subtitle']) }}</textarea>
                                </div>
                            </div>
                            <div class="grid md:grid-cols-3 gap-6 pt-4 border-t border-gray-100">
                                <div class="space-y-4">
                                    <div class="flex items-center gap-2 text-sm font-medium text-[#1E3A8A]">
                                        <span class="w-6 h-6 bg-[#1E3A8A] text-white rounded-full flex items-center justify-center text-xs">1</span>
                                        Beneficio 1
                                    </div>
                                    <div class="field-group">
                                        <label for="benefit1_title" class="block text-xs text-[#374151]/70 mb-1">Título</label>
                                        <input type="text" id="benefit1_title" name="benefit1_title" value="{{ old('benefit1_title', $config['benefit1_title']) }}" maxlength="100"
                                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-[#1E3A8A]/20 focus:border-[#1E3A8A] transition-all outline-none">
                                    </div>
                                    <div class="field-group">
                                        <label for="benefit1_desc" class="block text-xs text-[#374151]/70 mb-1">Descripción</label>
                                        <textarea id="benefit1_desc" name="benefit1_desc" rows="3" maxlength="500"
                                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-[#1E3A8A]/20 focus:border-[#1E3A8A] transition-all outline-none resize-none">{{ old('benefit1_desc', $config['benefit1_desc']) }}</textarea>
                                    </div>
                                </div>
                                <div class="space-y-4">
                                    <div class="flex items-center gap-2 text-sm font-medium text-[#1E3A8A]">
                                        <span class="w-6 h-6 bg-[#1E3A8A] text-white rounded-full flex items-center justify-center text-xs">2</span>
                                        Beneficio 2
                                    </div>
                                    <div class="field-group">
                                        <label for="benefit2_title" class="block text-xs text-[#374151]/70 mb-1">Título</label>
                                        <input type="text" id="benefit2_title" name="benefit2_title" value="{{ old('benefit2_title', $config['benefit2_title']) }}" maxlength="100"
                                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-[#1E3A8A]/20 focus:border-[#1E3A8A] transition-all outline-none">
                                    </div>
                                    <div class="field-group">
                                        <label for="benefit2_desc" class="block text-xs text-[#374151]/70 mb-1">Descripción</label>
                                        <textarea id="benefit2_desc" name="benefit2_desc" rows="3" maxlength="500"
                                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-[#1E3A8A]/20 focus:border-[#1E3A8A] transition-all outline-none resize-none">{{ old('benefit2_desc', $config['benefit2_desc']) }}</textarea>
                                    </div>
                                </div>
                                <div class="space-y-4">
                                    <div class="flex items-center gap-2 text-sm font-medium text-[#1E3A8A]">
                                        <span class="w-6 h-6 bg-[#1E3A8A] text-white rounded-full flex items-center justify-center text-xs">3</span>
                                        Beneficio 3
                                    </div>
                                    <div class="field-group">
                                        <label for="benefit3_title" class="block text-xs text-[#374151]/70 mb-1">Título</label>
                                        <input type="text" id="benefit3_title" name="benefit3_title" value="{{ old('benefit3_title', $config['benefit3_title']) }}" maxlength="100"
                                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-[#1E3A8A]/20 focus:border-[#1E3A8A] transition-all outline-none">
                                    </div>
                                    <div class="field-group">
                                        <label for="benefit3_desc" class="block text-xs text-[#374151]/70 mb-1">Descripción</label>
                                        <textarea id="benefit3_desc" name="benefit3_desc" rows="3" maxlength="500"
                                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-[#1E3A8A]/20 focus:border-[#1E3A8A] transition-all outline-none resize-none">{{ old('benefit3_desc', $config['benefit3_desc']) }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Benefits Preview -->
                <div class="hidden lg:block lg:w-1/3">
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden sticky top-24">
                        <div class="bg-gray-50 px-4 py-2 border-b border-gray-100">
                            <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Vista previa</span>
                        </div>
                        <div class="preview-section bg-[#F3F4F6] p-4">
                            <div class="text-center mb-3">
                                <h3 id="preview_benefits_title" class="text-[#1E3A8A] font-bold text-sm">{{ $config['benefits_title'] }}</h3>
                                <p id="preview_benefits_subtitle" class="text-gray-500 text-xs mt-1 line-clamp-2">{{ $config['benefits_subtitle'] }}</p>
                            </div>
                            <div class="space-y-2">
                                <div class="bg-white rounded-lg p-2">
                                    <h4 id="preview_benefit1_title" class="text-[#1E3A8A] font-medium text-xs">{{ $config['benefit1_title'] }}</h4>
                                    <p id="preview_benefit1_desc" class="text-gray-500 text-xs mt-0.5 line-clamp-2">{{ $config['benefit1_desc'] }}</p>
                                </div>
                                <div class="bg-white rounded-lg p-2">
                                    <h4 id="preview_benefit2_title" class="text-[#1E3A8A] font-medium text-xs">{{ $config['benefit2_title'] }}</h4>
                                    <p id="preview_benefit2_desc" class="text-gray-500 text-xs mt-0.5 line-clamp-2">{{ $config['benefit2_desc'] }}</p>
                                </div>
                                <div class="bg-white rounded-lg p-2">
                                    <h4 id="preview_benefit3_title" class="text-[#1E3A8A] font-medium text-xs">{{ $config['benefit3_title'] }}</h4>
                                    <p id="preview_benefit3_desc" class="text-gray-500 text-xs mt-0.5 line-clamp-2">{{ $config['benefit3_desc'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products Section -->
            <div class="flex flex-col lg:flex-row gap-6">
                <div class="flex-1 lg:w-2/3">
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                        <div class="bg-[#F97316]/5 px-6 py-4 border-b border-[#F97316]/10">
                            <h2 class="font-semibold text-[#F97316] flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                                Sección de Productos
                            </h2>
                        </div>
                        <div class="p-6 space-y-6">
                            <div class="grid md:grid-cols-2 gap-6">
                                <div class="field-group">
                                    <label for="products_title" class="block text-sm font-medium text-[#374151] mb-2">{{ $fields['products_title']['label'] }}</label>
                                    <input type="text" id="products_title" name="products_title" value="{{ old('products_title', $config['products_title']) }}" maxlength="100"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1E3A8A]/20 focus:border-[#1E3A8A] transition-all outline-none">
                                </div>
                                <div class="field-group">
                                    <label for="products_subtitle" class="block text-sm font-medium text-[#374151] mb-2">{{ $fields['products_subtitle']['label'] }}</label>
                                    <textarea id="products_subtitle" name="products_subtitle" rows="2" maxlength="500"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1E3A8A]/20 focus:border-[#1E3A8A] transition-all outline-none resize-none">{{ old('products_subtitle', $config['products_subtitle']) }}</textarea>
                                </div>
                            </div>
                            <div class="bg-[#F97316]/5 rounded-xl p-4 flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-[#F97316]/10 rounded-lg flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#F97316]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-[#374151]">Gestionar productos</p>
                                        <p class="text-xs text-gray-500">Agrega, edita o elimina productos destacados</p>
                                    </div>
                                </div>
                                <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 bg-[#F97316] hover:bg-[#EA580C] text-white font-medium px-4 py-2 rounded-lg transition-colors text-sm">
                                    Ir a productos
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Products Preview -->
                <div class="hidden lg:block lg:w-1/3">
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden sticky top-24">
                        <div class="bg-gray-50 px-4 py-2 border-b border-gray-100">
                            <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Vista previa</span>
                        </div>
                        <div class="preview-section bg-white p-4">
                            <div class="text-center mb-3">
                                <h3 id="preview_products_title" class="text-[#1E3A8A] font-bold text-sm">{{ $config['products_title'] }}</h3>
                                <p id="preview_products_subtitle" class="text-gray-500 text-xs mt-1 line-clamp-2">{{ $config['products_subtitle'] }}</p>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <div class="bg-[#F3F4F6] rounded-lg p-2 text-center">
                                    <div class="w-full aspect-square bg-gray-200 rounded mb-1"></div>
                                    <div class="h-2 bg-gray-300 rounded w-3/4 mx-auto"></div>
                                </div>
                                <div class="bg-[#F3F4F6] rounded-lg p-2 text-center">
                                    <div class="w-full aspect-square bg-gray-200 rounded mb-1"></div>
                                    <div class="h-2 bg-gray-300 rounded w-3/4 mx-auto"></div>
                                </div>
                                <div class="bg-[#F3F4F6] rounded-lg p-2 text-center">
                                    <div class="w-full aspect-square bg-gray-200 rounded mb-1"></div>
                                    <div class="h-2 bg-gray-300 rounded w-3/4 mx-auto"></div>
                                </div>
                            </div>
                            <p class="text-center text-xs text-gray-400 mt-2">Productos gestionados aparte</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="flex flex-col lg:flex-row gap-6">
                <div class="flex-1 lg:w-2/3">
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                        <div class="bg-[#1E3A8A]/5 px-6 py-4 border-b border-[#1E3A8A]/10">
                            <h2 class="font-semibold text-[#1E3A8A] flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                                </svg>
                                Sección CTA (Llamada a la Acción)
                            </h2>
                        </div>
                        <div class="p-6 space-y-6">
                            <div class="field-group">
                                <label for="cta_title" class="block text-sm font-medium text-[#374151] mb-2">{{ $fields['cta_title']['label'] }}</label>
                                <input type="text" id="cta_title" name="cta_title" value="{{ old('cta_title', $config['cta_title']) }}" maxlength="255"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1E3A8A]/20 focus:border-[#1E3A8A] transition-all outline-none">
                            </div>
                            <div class="field-group">
                                <label for="cta_subtitle" class="block text-sm font-medium text-[#374151] mb-2">{{ $fields['cta_subtitle']['label'] }}</label>
                                <textarea id="cta_subtitle" name="cta_subtitle" rows="2" maxlength="500"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1E3A8A]/20 focus:border-[#1E3A8A] transition-all outline-none resize-none">{{ old('cta_subtitle', $config['cta_subtitle']) }}</textarea>
                            </div>
                            <div class="field-group md:w-1/2">
                                <label for="cta_button" class="block text-sm font-medium text-[#374151] mb-2">{{ $fields['cta_button']['label'] }}</label>
                                <input type="text" id="cta_button" name="cta_button" value="{{ old('cta_button', $config['cta_button']) }}" maxlength="50"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1E3A8A]/20 focus:border-[#1E3A8A] transition-all outline-none">
                            </div>
                            <div class="field-group pt-4 border-t border-gray-100">
                                <label for="cta_image" class="block text-sm font-medium text-[#374151] mb-2">{{ $fields['cta_image']['label'] }}</label>
                                <div class="flex items-start gap-4">
                                    <div class="w-32 h-20 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0">
                                        @if($config['cta_image'])
                                            <img src="{{ Storage::url('sections/' . $config['cta_image']) }}" alt="CTA actual" class="w-full h-full object-cover" id="cta_image_preview">
                                        @else
                                            <img src="{{ asset('img/cta-bg.webp') }}" alt="CTA por defecto" class="w-full h-full object-cover" id="cta_image_preview">
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <input type="file" id="cta_image" name="cta_image" accept="image/jpeg,image/png,image/webp"
                                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-[#1E3A8A]/5 file:text-[#1E3A8A] hover:file:bg-[#1E3A8A]/10 file:cursor-pointer"
                                            onchange="previewImage(this, 'cta_image_preview'); previewImage(this, 'preview_cta_bg');">
                                        <p class="text-xs text-gray-400 mt-2">JPEG, PNG o WebP. Máximo 5MB.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- CTA Preview -->
                <div class="hidden lg:block lg:w-1/3">
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden sticky top-24">
                        <div class="bg-gray-50 px-4 py-2 border-b border-gray-100">
                            <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">Vista previa</span>
                        </div>
                        <div class="preview-section relative h-44 overflow-hidden">
                            <img id="preview_cta_bg" src="{{ $config['cta_image'] ? Storage::url('sections/' . $config['cta_image']) : asset('img/cta-bg.webp') }}" alt="CTA BG" class="absolute inset-0 w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-br from-[#1E3A8A]/95 to-[#10B981]/80"></div>
                            <div class="relative z-10 flex flex-col items-center justify-center h-full px-4 text-center">
                                <h3 id="preview_cta_title" class="text-white font-bold text-sm leading-tight mb-2">{{ $config['cta_title'] }}</h3>
                                <p id="preview_cta_subtitle" class="text-white/80 text-xs mb-3 line-clamp-2">{{ $config['cta_subtitle'] }}</p>
                                <span id="preview_cta_button" class="bg-[#F97316] text-white text-xs font-medium px-3 py-1.5 rounded">{{ $config['cta_button'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </form>
    </main>

    <!-- Sticky Save Button -->
    <div class="fixed bottom-0 left-0 right-0 bg-white/80 backdrop-blur-lg border-t border-gray-200 shadow-[0_-4px_20px_rgba(0,0,0,0.08)] z-40">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <p class="text-sm text-[#374151]/60 hidden sm:block">
                Los cambios se aplicarán inmediatamente en el sitio
            </p>
            <div class="flex items-center gap-4 ml-auto">
                <a href="{{ route('home') }}" class="px-5 py-2.5 text-[#374151] hover:text-[#1E3A8A] font-medium transition-colors text-sm">
                    Cancelar
                </a>
                <button type="submit" form="config-form"
                    class="inline-flex items-center gap-2 bg-[#F97316] hover:bg-[#EA580C] text-white font-semibold px-6 py-2.5 rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                    Guardar cambios
                </button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="py-6 border-t border-gray-200 bg-[#F3F4F6]">
        <div class="max-w-7xl mx-auto px-6 text-center text-sm text-[#374151]/60">
            Panel de administración de {{ $config['brand_name'] }}
        </div>
    </footer>

    <script>
        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            if (input.files && input.files[0] && preview) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Live preview bindings
        const bindings = [
            // Brand
            { input: 'brand_name', preview: 'preview_brand_name' },
            { input: 'contact_email', preview: 'preview_contact_email' },
            // Hero
            { input: 'hero_title', preview: 'preview_hero_title' },
            { input: 'hero_subtitle', preview: 'preview_hero_subtitle' },
            { input: 'hero_cta', preview: 'preview_hero_cta' },
            // Benefits
            { input: 'benefits_title', preview: 'preview_benefits_title' },
            { input: 'benefits_subtitle', preview: 'preview_benefits_subtitle' },
            { input: 'benefit1_title', preview: 'preview_benefit1_title' },
            { input: 'benefit1_desc', preview: 'preview_benefit1_desc' },
            { input: 'benefit2_title', preview: 'preview_benefit2_title' },
            { input: 'benefit2_desc', preview: 'preview_benefit2_desc' },
            { input: 'benefit3_title', preview: 'preview_benefit3_title' },
            { input: 'benefit3_desc', preview: 'preview_benefit3_desc' },
            // Products
            { input: 'products_title', preview: 'preview_products_title' },
            { input: 'products_subtitle', preview: 'preview_products_subtitle' },
            // CTA
            { input: 'cta_title', preview: 'preview_cta_title' },
            { input: 'cta_subtitle', preview: 'preview_cta_subtitle' },
            { input: 'cta_button', preview: 'preview_cta_button' },
        ];

        document.addEventListener('DOMContentLoaded', function() {
            // Setup live preview
            bindings.forEach(function(binding) {
                const input = document.getElementById(binding.input);
                const preview = document.getElementById(binding.preview);
                if (input && preview) {
                    input.addEventListener('input', function() {
                        preview.textContent = this.value || ' ';
                    });
                }
            });

            // Validator setup
            if (window.Validator) {
                Validator.init('#config-form', {
                    fields: {
                        brand_name: ['required', { maxLength: 100 }],
                        contact_email: ['required', 'email'],
                        hero_title: ['required', { maxLength: 255 }],
                        hero_subtitle: ['required', { maxLength: 255 }],
                        hero_cta: ['required', { maxLength: 50 }],
                        benefits_title: ['required', { maxLength: 100 }],
                        benefits_subtitle: ['required', { maxLength: 500 }],
                        benefit1_title: ['required', { maxLength: 100 }],
                        benefit1_desc: ['required', { maxLength: 500 }],
                        benefit2_title: ['required', { maxLength: 100 }],
                        benefit2_desc: ['required', { maxLength: 500 }],
                        benefit3_title: ['required', { maxLength: 100 }],
                        benefit3_desc: ['required', { maxLength: 500 }],
                        products_title: ['required', { maxLength: 100 }],
                        products_subtitle: ['required', { maxLength: 500 }],
                        cta_title: ['required', { maxLength: 255 }],
                        cta_subtitle: ['required', { maxLength: 500 }],
                        cta_button: ['required', { maxLength: 50 }]
                    }
                });

                Validator.addCharCounter('#hero_title', 255);
                Validator.addCharCounter('#hero_subtitle', 255);
                Validator.addCharCounter('#benefits_subtitle', 500);
                Validator.addCharCounter('#benefit1_desc', 500);
                Validator.addCharCounter('#benefit2_desc', 500);
                Validator.addCharCounter('#benefit3_desc', 500);
                Validator.addCharCounter('#products_subtitle', 500);
                Validator.addCharCounter('#cta_title', 255);
                Validator.addCharCounter('#cta_subtitle', 500);
            }
        });
    </script>
</body>
</html>
