<?php

namespace Tests\Feature;

use App\Models\Biometrico;
use App\Models\Celular;
use App\Models\EquipoComputo;
use App\Models\Impresora;
use App\Models\LectorCodigoBarras;
use App\Models\Radio;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RelacionInventarioConteoTest extends TestCase
{
    use RefreshDatabase;

    public function test_las_tarjetas_muestran_la_cantidad_de_equipos_registrados(): void
    {
        EquipoComputo::factory()->count(3)->create();
        Impresora::factory()->count(2)->create();
        Radio::factory()->create();
        Celular::factory()->count(4)->create();
        Biometrico::factory()->create();

        $respuesta = $this->get(route('modules.relacion'))->assertOk();

        $conteos = collect($respuesta->viewData('submodules'))->pluck('count', 'title');

        $this->assertSame(3, $conteos['Equipos de Cómputo']);
        $this->assertSame(2, $conteos['Impresoras']);
        $this->assertSame(1, $conteos['Radios de Comunicación']);
        $this->assertSame(4, $conteos['Celulares y Tablets']);
        $this->assertSame(1, $conteos['Biométricos']);
        $this->assertSame(0, $conteos['Lectores Códigos de Barras']);

        $respuesta->assertSee('registrados')->assertSee('registrado');
    }

    public function test_el_conteo_excluye_equipos_dados_de_baja(): void
    {
        LectorCodigoBarras::factory()->count(2)->create();
        LectorCodigoBarras::factory()->create()->delete();

        $conteos = collect($this->get(route('modules.relacion'))->viewData('submodules'))->pluck('count', 'title');

        $this->assertSame(2, $conteos['Lectores Códigos de Barras']);
    }
}
