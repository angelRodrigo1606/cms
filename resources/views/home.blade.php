@use('Illuminate\Support\Facades\Storage')
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $config['hero_title'] }} | {{ $config['brand_name'] }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
        html { scroll-behavior: smooth; }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up { animation: fadeInUp 0.6s ease-out forwards; }
    </style>
</head>
<body class="antialiased">
    <!-- Header -->
    <header class="absolute top-0 left-0 right-0 z-50">
        <nav class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center">
                <img src="{{ $config['brand_logo'] ? Storage::url('sections/' . $config['brand_logo']) : asset('logo.jpg') }}" alt="{{ $config['brand_name'] }}" class="h-10 object-contain">
            </a>
            <div class="hidden md:flex items-center gap-8">
                <a href="#beneficios" class="text-white/90 hover:text-white transition-colors text-sm font-medium">Beneficios</a>
                <a href="#productos" class="text-white/90 hover:text-white transition-colors text-sm font-medium">Productos</a>
                <a href="#contacto" class="text-white/90 hover:text-white transition-colors text-sm font-medium">Contacto</a>
                @auth
                    <a href="{{ route('admin.edit') }}" class="text-white/70 hover:text-white transition-colors text-xs">Admin</a>
                @else
                    <a href="{{ route('login') }}" class="text-white/70 hover:text-white transition-colors text-xs">Acceder</a>
                @endauth
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0">
            <img
                src="{{ $config['hero_image'] ? Storage::url('sections/' . $config['hero_image']) : asset('hero.jpg') }}"
                alt="Hero background"
                class="w-full h-full object-cover"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-[#1E3A8A]/90 to-[#1E3A8A]/70"></div>
        </div>

        <!-- Content -->
        <div class="relative z-10 max-w-5xl mx-auto px-6 text-center">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white leading-tight mb-6 animate-fade-in-up">
                {{ $config['hero_title'] }}
            </h1>
            <p class="text-lg md:text-xl text-white/90 max-w-2xl mx-auto mb-10 leading-relaxed animate-fade-in-up" style="animation-delay: 0.1s;">
                {{ $config['hero_subtitle'] }}
            </p>
            <a
                href="#contacto"
                class="inline-flex items-center gap-2 bg-[#F97316] hover:bg-[#EA580C] text-white font-semibold px-8 py-4 rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-0.5 animate-fade-in-up"
                style="animation-delay: 0.2s;"
            >
                {{ $config['hero_cta'] }}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </a>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white/70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
            </svg>
        </div>
    </section>

    <!-- Benefits Section -->
    <section id="beneficios" class="py-24 lg:py-32 bg-[#F3F4F6]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-[#1E3A8A] mb-4">
                    {{ $config['benefits_title'] }}
                </h2>
                <p class="text-[#374151] text-lg max-w-2xl mx-auto">
                    {{ $config['benefits_subtitle'] }}
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8 lg:gap-12">
                <!-- Benefit 1: Fast -->
                <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                    <div class="w-14 h-14 bg-[#10B981]/10 rounded-xl flex items-center justify-center mb-6">
                        <img src="{{ asset('icons/fast.svg') }}" alt="Velocidad" class="w-8 h-8">
                    </div>
                    <h3 class="text-xl font-semibold text-[#1E3A8A] mb-3">
                        {{ $config['benefit1_title'] }}
                    </h3>
                    <p class="text-[#374151] leading-relaxed">
                        {{ $config['benefit1_desc'] }}
                    </p>
                </div>

                <!-- Benefit 2: Secure -->
                <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                    <div class="w-14 h-14 bg-[#10B981]/10 rounded-xl flex items-center justify-center mb-6">
                        <img src="{{ asset('icons/security.svg') }}" alt="Seguridad" class="w-8 h-8">
                    </div>
                    <h3 class="text-xl font-semibold text-[#1E3A8A] mb-3">
                        {{ $config['benefit2_title'] }}
                    </h3>
                    <p class="text-[#374151] leading-relaxed">
                        {{ $config['benefit2_desc'] }}
                    </p>
                </div>

                <!-- Benefit 3: Support -->
                <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                    <div class="w-14 h-14 bg-[#10B981]/10 rounded-xl flex items-center justify-center mb-6">
                        <img src="{{ asset('icons/support.svg') }}" alt="Soporte" class="w-8 h-8">
                    </div>
                    <h3 class="text-xl font-semibold text-[#1E3A8A] mb-3">
                        {{ $config['benefit3_title'] }}
                    </h3>
                    <p class="text-[#374151] leading-relaxed">
                        {{ $config['benefit3_desc'] }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    @if($products->isNotEmpty())
    <section id="productos" class="py-20 lg:py-32 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-[#1E3A8A] mb-4">
                    {{ $config['products_title'] }}
                </h2>
                <p class="text-[#374151] text-lg max-w-2xl mx-auto">
                    {{ $config['products_subtitle'] }}
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($products as $product)
                <div class="bg-[#F3F4F6] rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group">
                    <!-- Product Image -->
                    <div class="aspect-[4/3] bg-gray-200 overflow-hidden">
                        @if($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#1E3A8A]/10 to-[#10B981]/10">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-[#1E3A8A]/20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                        @endif
                    </div>
                    <!-- Product Info -->
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-[#1E3A8A] mb-2">{{ $product->title }}</h3>
                        <p class="text-[#374151] text-sm mb-4 line-clamp-2">{{ $product->description }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-2xl font-bold text-[#10B981]">${{ number_format($product->price, 2) }}</span>
                            <a href="#contacto" class="inline-flex items-center gap-1 text-[#F97316] hover:text-[#EA580C] font-medium text-sm transition-colors group">
                                Más info
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:translate-x-1" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- CTA Section -->
    <section id="contacto" class="relative py-32 lg:py-56 overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0">
            <img
                src="{{ $config['cta_image'] ? Storage::url('sections/' . $config['cta_image']) : asset('img/cta-bg.webp') }}"
                alt="CTA background"
                class="w-full h-full object-cover"
            >
            <div class="absolute inset-0 bg-gradient-to-br from-[#1E3A8A]/95 to-[#10B981]/80"></div>
        </div>

        <!-- Content -->
        <div class="relative z-10 max-w-4xl mx-auto px-6 text-center">
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-6 leading-tight">
                {{ $config['cta_title'] }}
            </h2>
            <p class="text-white/90 text-lg md:text-xl mb-10 max-w-2xl mx-auto">
                {{ $config['cta_subtitle'] }}
            </p>
            <a
                href="mailto:{{ $config['contact_email'] }}"
                class="inline-flex items-center gap-3 bg-white text-[#1E3A8A] hover:bg-[#F97316] hover:text-white font-bold text-lg px-10 py-5 rounded-xl transition-all duration-300 shadow-xl hover:shadow-2xl hover:-translate-y-1"
            >
                {{ $config['cta_button'] }}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                </svg>
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#0F172A] py-16">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="flex items-center gap-3">
                    <img src="{{ $config['brand_logo'] ? Storage::url('sections/' . $config['brand_logo']) : asset('logo.jpg') }}" alt="{{ $config['brand_name'] }}" class="h-8 object-contain brightness-0 invert opacity-90">
                </div>
                <div class="flex items-center gap-8 text-white/60 text-sm">
                    <a href="#beneficios" class="hover:text-white transition-colors duration-200">Beneficios</a>
                    <a href="#productos" class="hover:text-white transition-colors duration-200">Productos</a>
                    <a href="#contacto" class="hover:text-white transition-colors duration-200">Contacto</a>
                    <span class="w-px h-4 bg-white/20"></span>
                    @auth
                        <a href="{{ route('admin.edit') }}" class="hover:text-white transition-colors duration-200">Admin</a>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-white transition-colors duration-200">Acceder</a>
                    @endauth
                </div>
                <p class="text-white/40 text-sm">
                    © {{ date('Y') }} {{ $config['brand_name'] }}
                </p>
            </div>
        </div>
    </footer>
</body>
</html>
