<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ForceHttpsTest extends TestCase
{
    public function test_production_redirects_stay_https_when_the_app_url_is_http(): void
    {
        config(['app.url' => 'http://stream.aeris-fti.com']);
        $this->app['env'] = 'production';
        URL::forceScheme(null);

        Route::middleware('web')->get('/_https-probe', fn () => redirect()->to(url('/sesi')));

        $location = $this->get('/_https-probe')->headers->get('Location');

        $this->assertIsString($location);
        $this->assertStringStartsWith('https://', $location);
    }

    protected function tearDown(): void
    {
        URL::forceScheme(null);
        $this->app['env'] = 'testing';

        parent::tearDown();
    }
}
