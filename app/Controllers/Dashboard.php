<?php

namespace App\Controllers;

/**
 * Dashboard — landing page for The Test Drive.
 *
 * Static page with welcome content + counts of how many tests live in
 * each section. The counts are derived at request time so they stay
 * accurate as the suite grows.
 */
class Dashboard extends BaseController
{
    public function index()
    {
        return view('dashboard/index', [
            'pageTitle'  => 'Command Center',
            'activeNav'  => 'dashboard',
            'testCounts' => $this->countTests(),
        ]);
    }

    /**
     * Walk the tests/ folder and count *Test.php files per subdirectory.
     */
    private function countTests(): array
    {
        $root = ROOTPATH . 'tests';
        $sections = ['unit', 'feature', 'database', 'session'];
        $out = ['_total' => 0];

        foreach ($sections as $s) {
            $dir = $root . DIRECTORY_SEPARATOR . $s;
            $count = 0;
            if (is_dir($dir)) {
                $iter = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS));
                foreach ($iter as $file) {
                    if ($file->isFile() && str_ends_with($file->getFilename(), 'Test.php')) {
                        $count++;
                    }
                }
            }
            $out[$s] = $count;
            $out['_total'] += $count;
        }

        return $out;
    }
}
