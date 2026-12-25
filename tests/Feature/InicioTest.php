<?php

namespace Tests\Feature;

use Tests\TestCase;

class InicioTest extends TestCase
{
    public function test_la_pagina_muestra_el_contacto_y_carga_la_agenda(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Pide tu hora con Genesis Ortiz')
            ->assertSee('https://wa.me/'.config('agenda.whatsapp'), false)
            ->assertSee('mailto:'.config('agenda.correo'), false)
            ->assertSee('window.CONFIG', false);
    }

    public function test_el_aviso_desaparece_al_confirmar_el_horario(): void
    {
        config(['agenda.horarioConfirmado' => false]);
        $this->get('/')->assertSee('Versión de prueba');

        config(['agenda.horarioConfirmado' => true]);
        $this->get('/')->assertDontSee('Versión de prueba');
    }
}
