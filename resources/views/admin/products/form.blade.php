<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($product) ? 'Editar' : 'Nuevo' }} Producto | Administrador</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
        html { scroll-behavior: smooth; }
        input:focus, textarea:focus { box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1); }
    </style>
</head>
<body class="antialiased bg-[#F3F4F6] min-h-screen">
    <!-- Header -->
    <header class="bg-[#1E3A8A] shadow-lg sticky top-0 z-50">
        <div class="max-w-3xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-white font-bold text-lg">{{ isset($product) ? 'Editar' : 'Nuevo' }} Producto</h1>
                    <p class="text-white/60 text-sm">{{ isset($product) ? 'Modifica los datos del producto' : 'Crea un nuevo producto destacado' }}</p>
                </div>
            </div>
            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 text-white/80 hover:text-white transition-colors text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Volver
            </a>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-6 py-8 pb-24">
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

        <form id="product-form" method="POST" action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @if(isset($product))
                @method('PUT')
            @endif

            <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                <div class="bg-[#1E3A8A]/5 px-6 py-4 border-b border-[#1E3A8A]/10">
                    <h2 class="font-semibold text-[#1E3A8A] flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Información del Producto
                    </h2>
                </div>
                <div class="p-6 space-y-6">
                    <!-- Title -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-[#374151] mb-2">Título *</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $product->title ?? '') }}" required maxlength="255"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1E3A8A]/20 focus:border-[#1E3A8A] transition-all outline-none">
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-[#374151] mb-2">Descripción *</label>
                        <textarea id="description" name="description" rows="4" required maxlength="1000"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1E3A8A]/20 focus:border-[#1E3A8A] transition-all outline-none resize-none">{{ old('description', $product->description ?? '') }}</textarea>
                    </div>

                    <!-- Price -->
                    <div class="md:w-1/2">
                        <label for="price" class="block text-sm font-medium text-[#374151] mb-2">Precio *</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">$</span>
                            <input type="number" id="price" name="price" value="{{ old('price', $product->price ?? '') }}" required min="0" max="999999.99" step="0.01"
                                class="w-full pl-8 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1E3A8A]/20 focus:border-[#1E3A8A] transition-all outline-none">
                        </div>
                    </div>

                    <!-- Image -->
                    <div>
                        <label for="image" class="block text-sm font-medium text-[#374151] mb-2">Imagen</label>
                        <div class="flex items-start gap-4">
                            <!-- Preview -->
                            <div id="image-preview" class="w-24 h-24 bg-gray-100 rounded-xl flex items-center justify-center overflow-hidden flex-shrink-0">
                                @if(isset($product) && $product->image_url)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->title }}" class="w-full h-full object-cover" id="preview-img">
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-300" id="preview-placeholder" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <img src="" alt="Preview" class="w-full h-full object-cover hidden" id="preview-img">
                                @endif
                            </div>
                            <div class="flex-1">
                                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
                                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-[#1E3A8A]/5 file:text-[#1E3A8A] hover:file:bg-[#1E3A8A]/10 file:cursor-pointer">
                                <p class="text-xs text-gray-400 mt-2">JPEG, PNG o WebP. Máximo 2MB.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Sort Order & Featured -->
                    <div class="grid md:grid-cols-2 gap-6 pt-4 border-t border-gray-100">
                        <div>
                            <label for="sort_order" class="block text-sm font-medium text-[#374151] mb-2">Orden de visualización</label>
                            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 0) }}" min="0"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1E3A8A]/20 focus:border-[#1E3A8A] transition-all outline-none">
                            <p class="text-xs text-gray-400 mt-1">Menor número = aparece primero</p>
                        </div>
                        <div class="flex items-center">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="featured" value="1" class="sr-only peer" {{ old('featured', $product->featured ?? true) ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-[#10B981]/20 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#10B981]"></div>
                                <span class="ms-3 text-sm font-medium text-[#374151]">Mostrar en homepage</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </main>

    <!-- Sticky Save Button -->
    <div class="fixed bottom-0 left-0 right-0 bg-white/80 backdrop-blur-lg border-t border-gray-200 shadow-[0_-4px_20px_rgba(0,0,0,0.08)]">
        <div class="max-w-3xl mx-auto px-6 py-4 flex items-center justify-between">
            <p class="text-sm text-[#374151]/60 hidden sm:block">
                * Campos requeridos
            </p>
            <div class="flex items-center gap-4 ml-auto">
                <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 text-[#374151] hover:text-[#1E3A8A] font-medium transition-colors text-sm">
                    Cancelar
                </a>
                <button type="submit" form="product-form"
                    class="inline-flex items-center gap-2 bg-[#F97316] hover:bg-[#EA580C] text-white font-semibold px-6 py-2.5 rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                    {{ isset($product) ? 'Guardar cambios' : 'Crear producto' }}
                </button>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('preview-img');
                    const placeholder = document.getElementById('preview-placeholder');
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    if (placeholder) {
                        placeholder.classList.add('hidden');
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>
