<?php

namespace App\Controllers;

/**
 * Runner — the live test-runner UI + endpoint.
 *
 * GET  /runner       → renders the page with a "Run tests" button.
 * POST /runner/run   → spawns vendor/phpunit/phpunit/phpunit via
 *                      proc_open(), captures stdout + stderr, parses
 *                      the summary, and returns JSON for the JS to
 *                      render in the terminal panel.
 *
 * Why proc_open instead of shell_exec: we want stdout AND stderr
 * separately, and we want to set the working directory explicitly so
 * PHPUnit picks up the project's phpunit.xml.dist.
 */
class Runner extends BaseController
{
    public function index()
    {
        return view('runner/index', [
            'pageTitle' => 'Live test runner',
            'activeNav' => 'runner',
        ]);
    }

    public function run()
    {
        $start = microtime(true);
        [$stdout, $stderr, $exit] = $this->spawnPhpUnit();
        $duration = round(microtime(true) - $start, 2);

        $combined = trim($stdout . "\n" . $stderr);
        $summary  = $this->parseSummary($combined);
        $summary['exit_code']  = $exit;
        $summary['duration_s'] = $duration;
        $summary['passed_run'] = $exit === 0;

        return $this->response->setJSON([
            'summary' => $summary,
            'output'  => $combined,
        ]);
    }

    /**
     * @return array{0:string,1:string,2:int}
     */
    private function spawnPhpUnit(): array
    {
        $phpunit = ROOTPATH . 'vendor/phpunit/phpunit/phpunit';
        $php     = PHP_BINARY;

        $cmd = sprintf(
            '%s %s --colors=never',
            $this->escapeArg($php),
            $this->escapeArg($phpunit)
        );

        $descriptors = [
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $proc = @proc_open($cmd, $descriptors, $pipes, ROOTPATH);
        if (! is_resource($proc)) {
            return ['', 'Could not launch PHPUnit (' . $cmd . ')', 127];
        }

        $stdout = stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $exit = proc_close($proc);

        return [(string) $stdout, (string) $stderr, $exit];
    }

    /**
     * Extract test count + assertion count + status from the PHPUnit
     * text output. PHPUnit prints TWO summary shapes depending on the
     * outcome:
     *
     *   Green bar:  OK (39 tests, 55 assertions)
     *   Red bar:    FAILURES!
     *               Tests: 39, Assertions: 55, Failures: 2, Errors: 1.
     */
    private function parseSummary(string $out): array
    {
        $tests = 0; $assertions = 0; $failures = 0; $errors = 0; $skipped = 0; $risky = 0;

        // Green-bar shape.
        if (preg_match('/OK\s*\((\d+)\s*tests?,\s*(\d+)\s*assertions?\)/i', $out, $m)) {
            $tests      = (int) $m[1];
            $assertions = (int) $m[2];
        }

        // Red-bar shape (also appears with risky/skipped runs).
        if (preg_match('/Tests:\s*(\d+),\s*Assertions:\s*(\d+)(.*)/m', $out, $m)) {
            $tests      = (int) $m[1];
            $assertions = (int) $m[2];
            $tail       = $m[3] ?? '';
            if (preg_match('/Failures:\s*(\d+)/', $tail, $f)) $failures = (int) $f[1];
            if (preg_match('/Errors:\s*(\d+)/',   $tail, $e)) $errors   = (int) $e[1];
            if (preg_match('/Skipped:\s*(\d+)/',  $tail, $s)) $skipped  = (int) $s[1];
            if (preg_match('/Risky:\s*(\d+)/',    $tail, $r)) $risky    = (int) $r[1];
        }

        $passed = $failures === 0 && $errors === 0 && $tests > 0;

        return compact('tests', 'assertions', 'failures', 'errors', 'skipped', 'risky', 'passed');
    }

    private function escapeArg(string $arg): string
    {
        // proc_open on Windows behaves correctly with double-quoted args.
        if (PHP_OS_FAMILY === 'Windows') {
            return '"' . str_replace('"', '\\"', $arg) . '"';
        }
        return escapeshellarg($arg);
    }
}
