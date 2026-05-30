<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * HomeTest — the "Hello, world" of CI4 testing.
 *
 *  Activity TASK 01: open this file.
 *  Activity TASK 02: read testHomePage() below.
 *  Activity TASK 03: notice $result->assertStatus(200) — that is the
 *                    assertion: "the homepage MUST respond with HTTP 200".
 *  Activity TASK 04: run `composer test` (or `vendor/bin/phpunit`)
 *                    and watch this case turn green.
 *
 * The FeatureTestTrait gives us $this->get(), $this->post(), etc. —
 * helper methods that simulate a real HTTP request through the
 * framework, without ever starting a web server.
 *
 * @internal
 */
final class HomeTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    /**
     * Hitting "/" should redirect to /the dashboard, which itself
     * returns HTTP 200. The redirect chain is followed automatically
     * by FeatureTestTrait when we hit the named route directly.
     */
    public function testHomePage(): void
    {
        // 1. Fire a GET request through the framework.
        $result = $this->get('/');

        // 2. Assert: the response status code is 200 OK.
        //    If the controller throws, returns 404, or emits 500 — this
        //    line fails and PHPUnit prints a red diff so we can see why.
        $result->assertStatus(200);
    }

    /**
     * The dashboard page contains the literal word "Command Center"
     * in its <h1>. assertSee() checks the rendered HTML body.
     */
    public function testDashboardShowsCommandCenter(): void
    {
        $result = $this->get('/');
        $result->assertStatus(200);
        $result->assertSee('Command Center', 'h1');
    }

    /**
     * 404 path — requesting a route that doesn't exist must raise a
     * PageNotFoundException. expectException() tells PHPUnit "this
     * MUST throw" — if no exception is raised, the test fails.
     *
     * Inside the live HTTP layer this becomes an HTTP 404 response;
     * inside the testing layer the exception propagates so we can
     * catch it directly.
     */
    public function testUnknownRouteRaisesPageNotFoundException(): void
    {
        $this->expectException(\CodeIgniter\Exceptions\PageNotFoundException::class);
        $this->get('this-route-does-not-exist');
    }
}
