<?php

namespace Tests\Feature;

use App\Models\Tool;
use App\Tools\ToolRegistry;
use Database\Seeders\InvisibleCharacterTranslationsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvisibleCharacterTranslationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_publishes_translated_spanish_and_portuguese_pages(): void
    {
        $this->seed(InvisibleCharacterTranslationsSeeder::class);
        $this->app->forgetInstance(ToolRegistry::class);

        $this->get('/es/caracter-invisible')
            ->assertOk()
            ->assertSee('<html lang="es"', false)
            ->assertSee('<title>Caracter Invisible (ㅤ) – Copiar y Pegar Letra Invisible</title>', false)
            ->assertSee('Dónde usar caracteres invisibles')
            ->assertSee('Copiar grande')
            ->assertSee('"name":"Inicio"', false)
            ->assertSee('hreflang="pt" href="'.url('/pt/caractere-invisivel').'"', false);

        $this->get('/pt/caractere-invisivel')
            ->assertOk()
            ->assertSee('<html lang="pt"', false)
            ->assertSee('mantenha premido')
            ->assertSee('"copied":"Copiado"', false)
            ->assertSee('hreflang="es" href="'.url('/es/caracter-invisible').'"', false);

        $this->get('/br/espaco-invisivel')
            ->assertOk()
            ->assertSee('<html lang="pt-BR"', false)
            ->assertSee('<title>Espaço Invisível (ㅤ) – Letra Invisível para Copiar e Colar</title>', false)
            ->assertSee('Nick invisível no Free Fire')
            ->assertSee('hreflang="pt-BR" href="'.url('/br/espaco-invisivel').'"', false)
            ->assertSee('hreflang="pt" href="'.url('/pt/caractere-invisivel').'"', false);
    }

    public function test_seeder_can_run_again_without_duplicating_language_versions(): void
    {
        $this->seed(InvisibleCharacterTranslationsSeeder::class);
        $this->seed(InvisibleCharacterTranslationsSeeder::class);

        $children = Tool::where('key', 'like', 'invisible-character--%')->get();

        $this->assertEqualsCanonicalizing(['es', 'pt', 'br'], $children->pluck('locale')->all());
        $this->assertSame(1, $children->firstWhere('locale', 'es')->contentFields()->where('key', 'h1')->count());
    }
}
