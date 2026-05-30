<?php

namespace Tests\Database;

use App\Models\PostModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * PostModelTest — exercises a real database through CI4's
 * DatabaseTestTrait.
 *
 * The trait auto-migrates the App namespace into a fresh database
 * before each test method, so we get a guaranteed-clean state and
 * never poison the dev DB. By default it uses the 'tests' connection
 * group from .env (SQLite in-memory, in our case), so the suite is
 * fast AND isolated.
 *
 * @internal
 */
final class PostModelTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $namespace = 'App';
    protected $refresh   = true;

    public function testCanInsertAndFindPost(): void
    {
        $model = new PostModel();
        $id = $model->insert(['title' => 'First', 'body' => 'Hello world'], true);

        $this->assertIsInt($id);
        $this->seeInDatabase('posts', ['id' => $id, 'title' => 'First']);
    }

    public function testCannotInsertWithoutTitle(): void
    {
        $model = new PostModel();
        $ok = $model->insert(['title' => '', 'body' => 'whatever']);

        $this->assertFalse($ok);
        $errors = $model->errors();
        $this->assertArrayHasKey('title', $errors);
    }

    public function testFindByTitleReturnsRow(): void
    {
        $model = new PostModel();
        $model->insert(['title' => 'Lookup me', 'body' => 'body text']);

        $row = $model->findByTitle('Lookup me');
        $this->assertIsArray($row);
        $this->assertSame('Lookup me', $row['title']);
    }

    public function testFindByTitleReturnsNullWhenMissing(): void
    {
        $model = new PostModel();
        $this->assertNull($model->findByTitle('does-not-exist'));
    }
}
