<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * RoutesTest — sweeps every primary page in the app and asserts it
 * returns HTTP 200. A single failure here pinpoints exactly which
 * route regressed.
 *
 * @internal
 */
final class RoutesTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    /**
     * @return array<string, array{0:string}>
     */
    public static function provideRoutes(): array
    {
        return [
            'dashboard'      => ['/'],
            'lab index'      => ['lab'],
            'lab unit'       => ['lab/unit'],
            'lab feature'    => ['lab/feature'],
            'lab http'       => ['lab/http'],
            'lab database'   => ['lab/database'],
            'debug index'    => ['debug'],
            'runner index'   => ['runner'],
            'demo json'      => ['demo/json'],
            'demo echo'      => ['demo/echo/hello'],
            'demo form'      => ['demo/form'],
        ];
    }

    /**
     * @dataProvider provideRoutes
     */
    public function testRouteReturnsTwoHundred(string $path): void
    {
        $result = $this->get($path);
        $result->assertStatus(200);
    }

    public function testDemoEchoBackRendersSegment(): void
    {
        // CI4's router rejects raw HTML in URI segments at the routing
        // layer (BadRequestException, "disallowed characters") — a
        // defence-in-depth before esc() even runs. Here we verify the
        // happy path: a benign segment makes it through and renders.
        $result = $this->get('demo/echo/hello-world');
        $result->assertStatus(200);
        $result->assertSee('hello-world', 'h1');
    }
}
