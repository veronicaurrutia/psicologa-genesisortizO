<?php

namespace Tests\Feature;

use Tests\TestCase;

class InicioTest extends TestCase
{
    public function test_la_pagina_enlaza_a_la_agenda_y_al_contacto(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Pide tu hora con Genesis Ortiz')
            ->assertSee(config('agenda.url'))
            ->assertSee('https://wa.me/'.config('agenda.whatsapp'), false)
            ->assertSee('mailto:'.config('agenda.correo'), false);
    }
}
