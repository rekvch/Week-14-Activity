<?php

namespace App\Controllers;

/**
 * Demo — endpoints that exist purely as targets for the feature tests.
 *
 *   GET  /demo/json       → returns a JSON payload (asserted on shape)
 *   GET  /demo/echo/{x}   → echoes the path segment back in HTML
 *   GET  /demo/form       → renders a CSRF-protected form
 *   POST /demo/form       → validates + responds
 */
class Demo extends BaseController
{
    public function json()
    {
        return $this->response->setJSON([
            'ok'       => true,
            'app'      => 'The Test Drive',
            'version'  => '1.0.0',
            'features' => ['unit', 'feature', 'http', 'database'],
        ]);
    }

    public function echoBack(string $segment)
    {
        return $this->response->setBody(
            '<!doctype html><html><body><h1 id="echo">' . esc($segment) . '</h1></body></html>'
        );
    }

    public function form()
    {
        return view('demo/form', [
            'pageTitle' => 'Demo form',
            'activeNav' => 'lab',
        ]);
    }

    public function submit()
    {
        $rules = [
            'name'  => 'required|min_length[2]|max_length[100]',
            'email' => 'required|valid_email|max_length[150]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        return view('demo/form_ok', [
            'pageTitle' => 'Submission accepted',
            'activeNav' => 'lab',
            'name'      => (string) $this->request->getPost('name'),
            'email'     => (string) $this->request->getPost('email'),
        ]);
    }
}
