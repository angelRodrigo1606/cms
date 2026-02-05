<?php

namespace App\Http\Controllers;

use App\Models\Config;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    protected array $fields = [
        // Brand
        'brand_name' => ['label' => 'Nombre de la marca', 'type' => 'text', 'default' => 'GestiónPro'],
        'brand_logo' => ['label' => 'Logo de la marca', 'type' => 'image', 'default' => ''],
        'contact_email' => ['label' => 'Email de contacto', 'type' => 'email', 'default' => 'contacto@gestionpro.com'],

        // Hero
        'hero_title' => ['label' => 'Hero - Título principal', 'type' => 'text', 'default' => 'Impulsamos tu negocio hacia el futuro'],
        'hero_subtitle' => ['label' => 'Hero - Subtítulo', 'type' => 'text', 'default' => 'Soluciones de gestión empresarial rápidas, seguras y escalables.'],
        'hero_cta' => ['label' => 'Hero - Texto del botón', 'type' => 'text', 'default' => 'Solicita una demo'],
        'hero_image' => ['label' => 'Hero - Imagen de fondo', 'type' => 'image', 'default' => ''],

        // Benefits section
        'benefits_title' => ['label' => 'Beneficios - Título', 'type' => 'text', 'default' => '¿Por qué elegirnos?'],
        'benefits_subtitle' => ['label' => 'Beneficios - Subtítulo', 'type' => 'textarea', 'default' => 'Ofrecemos las herramientas que tu empresa necesita para crecer y competir en el mercado actual.'],

        // Benefit 1
        'benefit1_title' => ['label' => 'Beneficio 1 - Título', 'type' => 'text', 'default' => 'Rendimiento superior'],
        'benefit1_desc' => ['label' => 'Beneficio 1 - Descripción', 'type' => 'textarea', 'default' => 'Procesa miles de operaciones en segundos. Nuestra infraestructura está optimizada para que tu equipo trabaje sin interrupciones ni tiempos de espera.'],

        // Benefit 2
        'benefit2_title' => ['label' => 'Beneficio 2 - Título', 'type' => 'text', 'default' => 'Seguridad garantizada'],
        'benefit2_desc' => ['label' => 'Beneficio 2 - Descripción', 'type' => 'textarea', 'default' => 'Tus datos están protegidos con encriptación de nivel bancario. Cumplimos con las normativas más exigentes para que operes con total tranquilidad.'],

        // Benefit 3
        'benefit3_title' => ['label' => 'Beneficio 3 - Título', 'type' => 'text', 'default' => 'Soporte dedicado'],
        'benefit3_desc' => ['label' => 'Beneficio 3 - Descripción', 'type' => 'textarea', 'default' => 'Un equipo de expertos disponible para ayudarte. Resolvemos tus dudas y te acompañamos en cada paso de la implementación y uso del sistema.'],

        // Products section
        'products_title' => ['label' => 'Productos - Título', 'type' => 'text', 'default' => 'Productos Destacados'],
        'products_subtitle' => ['label' => 'Productos - Subtítulo', 'type' => 'textarea', 'default' => 'Descubre nuestras soluciones diseñadas para impulsar tu negocio al siguiente nivel.'],

        // CTA section
        'cta_title' => ['label' => 'CTA - Título', 'type' => 'text', 'default' => 'Empieza hoy mismo a transformar tu negocio'],
        'cta_subtitle' => ['label' => 'CTA - Subtítulo', 'type' => 'textarea', 'default' => 'Únete a cientos de empresas que ya confían en nosotros para gestionar sus operaciones de forma eficiente.'],
        'cta_button' => ['label' => 'CTA - Texto del botón', 'type' => 'text', 'default' => 'Contáctanos'],
        'cta_image' => ['label' => 'CTA - Imagen de fondo', 'type' => 'image', 'default' => ''],
    ];

    public function showHome()
    {
        $config = $this->getAllConfig();
        $products = Product::featured()->ordered()->get();

        return view('home', compact('config', 'products'));
    }

    public function edit()
    {
        $config = $this->getAllConfig();
        $fields = $this->fields;

        return view('admin.edit', compact('config', 'fields'));
    }

    public function update(Request $request)
    {
        $rules = [];
        foreach ($this->fields as $key => $field) {
            if ($field['type'] === 'image') {
                $rules[$key] = 'nullable|image|mimes:jpeg,png,webp|max:5120';
            } else {
                $rules[$key] = 'required|string|max:1000';
            }
        }

        $request->validate($rules);

        foreach ($this->fields as $key => $field) {
            if ($field['type'] === 'image') {
                if ($request->hasFile($key)) {
                    // Delete old image if exists
                    $oldImage = Config::get($key);
                    if ($oldImage) {
                        Storage::disk('public')->delete('sections/'.$oldImage);
                    }
                    // Store new image
                    $filename = $request->file($key)->hashName();
                    $request->file($key)->storeAs('sections', $filename, 'public');
                    Config::updateOrCreate(
                        ['key' => $key],
                        ['value' => $filename]
                    );
                }
            } else {
                Config::updateOrCreate(
                    ['key' => $key],
                    ['value' => $request->input($key)]
                );
            }
        }

        return redirect()->route('admin.edit')->with('status', 'Configuración guardada correctamente.');
    }

    protected function getAllConfig(): array
    {
        $config = [];
        foreach ($this->fields as $key => $field) {
            $config[$key] = Config::get($key, $field['default']);
        }

        return $config;
    }
}
