<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProxyTest extends TestCase
{
    private const CABECERAS = ['X-Forwarded-Proto' => 'https', 'X-Forwarded-Host' => 'otro-sitio.test'];

    public function test_detras_del_proxy_los_enlaces_salen_con_https_y_sin_cambiar_de_sitio(): void
    {
        config(['trustedproxy.proxies' => '*']);

        $this->get('http://genesis.test/panel', self::CABECERAS)->assertRedirect('https://genesis.test/panel/entrar');
    }

    public function test_sin_proxy_configurado_se_ignoran_sus_cabeceras(): void
    {
        $this->get('http://genesis.test/panel', self::CABECERAS)->assertRedirect('http://genesis.test/panel/entrar');
    }
}
