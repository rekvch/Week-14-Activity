<?php

namespace App\Controllers;

/**
 * Lab — educational walkthrough pages.
 *
 * Each method renders a page that shows annotated source code for one
 * style of test (unit, feature, HTTP, database). The actual test files
 * referenced live under tests/.
 */
class Lab extends BaseController
{
    private const TESTS_ROOT = 'tests';

    public function index()
    {
        return view('lab/index', [
            'pageTitle' => 'Testing Lab',
            'activeNav' => 'lab',
        ]);
    }

    public function unit()
    {
        return view('lab/unit', [
            'pageTitle'  => 'Unit testing',
            'activeNav'  => 'lab',
            'sutPath'    => 'app/Helpers/math_helper.php',
            'testPath'   => self::TESTS_ROOT . '/unit/MathHelperTest.php',
            'sutCode'    => $this->readFile(APPPATH . 'Helpers/math_helper.php'),
            'testCode'   => $this->readFile(ROOTPATH . self::TESTS_ROOT . '/unit/MathHelperTest.php'),
        ]);
    }

    public function feature()
    {
        return view('lab/feature', [
            'pageTitle' => 'Feature testing',
            'activeNav' => 'lab',
            'testPath'  => self::TESTS_ROOT . '/feature/HomeTest.php',
            'testCode'  => $this->readFile(ROOTPATH . self::TESTS_ROOT . '/feature/HomeTest.php'),
            'routesPath'=> self::TESTS_ROOT . '/feature/RoutesTest.php',
            'routesCode'=> $this->readFile(ROOTPATH . self::TESTS_ROOT . '/feature/RoutesTest.php'),
        ]);
    }

    public function http()
    {
        return view('lab/http', [
            'pageTitle' => 'HTTP response testing',
            'activeNav' => 'lab',
            'testPath'  => self::TESTS_ROOT . '/feature/FormSubmissionTest.php',
            'testCode'  => $this->readFile(ROOTPATH . self::TESTS_ROOT . '/feature/FormSubmissionTest.php'),
        ]);
    }

    public function database()
    {
        return view('lab/database', [
            'pageTitle' => 'Database testing',
            'activeNav' => 'lab',
            'modelPath' => 'app/Models/PostModel.php',
            'testPath'  => self::TESTS_ROOT . '/database/PostModelTest.php',
            'modelCode' => $this->readFile(APPPATH . 'Models/PostModel.php'),
            'testCode'  => $this->readFile(ROOTPATH . self::TESTS_ROOT . '/database/PostModelTest.php'),
        ]);
    }

    private function readFile(string $path): string
    {
        return is_file($path) ? (string) file_get_contents($path) : "// file not found: {$path}";
    }
}
