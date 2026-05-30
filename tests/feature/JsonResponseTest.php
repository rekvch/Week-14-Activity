<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * JsonResponseTest — shows assertions specific to JSON responses.
 *
 * @internal
 */
final class JsonResponseTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testJsonEndpointReturnsExpectedShape(): void
    {
        $result = $this->get('demo/json');

        $result->assertStatus(200);
        $result->assertHeader('Content-Type', 'application/json; charset=UTF-8');

        // getJSON() decodes the body for us. Then we can run any normal
        // PHPUnit assertion on it.
        $data = json_decode($result->getJSON(), true);

        $this->assertIsArray($data);
        $this->assertTrue($data['ok']);
        $this->assertSame('The Test Drive', $data['app']);
        $this->assertContains('feature', $data['features']);
    }
}
