<?php

namespace App\Controllers;

/**
 * Debug — walks through CI4's built-in debugging tools.
 *
 * The view shows examples of dd(), dump(), the debug toolbar, and
 * reading a PHP stack trace top-down. We expose a few intentional
 * "bad input" routes via Demo so users can actually trigger errors.
 */
class Debug extends BaseController
{
    public function index()
    {
        return view('debug/index', [
            'pageTitle' => 'Debugging tools',
            'activeNav' => 'debug',
        ]);
    }
}
