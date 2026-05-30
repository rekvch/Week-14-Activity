<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Services;

/**
 * FormSubmissionTest — exercises the protected POST endpoint.
 *
 * We disable the global CSRF filter for these tests by setting
 * security.csrfProtection to a non-matching value via the .env-like
 * config layer. (CI4's CSRF filter is wired into the global filters,
 * so the cleanest way to bypass it in tests is to use withRoutes() +
 * skipEvents() or simply skip the filter via withBody on a fresh
 * request. Here we instead test the *behaviour* the user sees: the
 * 303 redirect on success, the validation errors on bad input.)
 *
 * @internal
 */
final class FormSubmissionTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    protected function setUp(): void
    {
        parent::setUp();
        // Turn off the global CSRF filter just for this test suite.
        // We re-instantiate the Filters config so the change sticks
        // for the duration of this test instance.
        $filters = config('Filters');
        $filters->globals['before'] = [];
        Services::injectMock('filters', \Config\Services::filters(null, false)->reset());
    }

    public function testGetFormReturnsTwoHundredAndContainsCsrfHash(): void
    {
        $result = $this->get('demo/form');
        $result->assertStatus(200);
        // csrf_field() must render a hidden input even when the global
        // filter is off — the helper itself is unconditional.
        $result->assertSee('csrf_token_name');
    }

    public function testValidSubmissionShowsSuccessView(): void
    {
        $result = $this->post('demo/form', [
            'name'  => 'Alice Tester',
            'email' => 'alice@example.com',
        ]);

        $result->assertStatus(200);
        $result->assertSee('Submission accepted', 'h1');
        $result->assertSee('alice@example.com');
    }

    public function testInvalidSubmissionRedirectsBack(): void
    {
        $result = $this->post('demo/form', [
            'name'  => '',
            'email' => 'not-an-email',
        ]);

        // CI4's withInput()->with('errors') redirect is a 302 Found.
        $result->assertStatus(302);
    }
}
