# The Test Drive — CodeIgniter 4 Testing Laboratory

A self-contained CI4 application that teaches **automated testing** through hands-on PHPUnit examples. Covers **unit tests**, **feature tests**, **HTTP-response tests**, and **database tests** — with a dark, VS Code-styled UI and a live in-browser test runner that shells out to `vendor/bin/phpunit` and renders the result.

The suite ships with **39 passing tests** and **55 assertions** out of the box.

---

## 1. What's inside

| Page                | Route                | Purpose                                                              |
|---------------------|----------------------|----------------------------------------------------------------------|
| Command Center      | `/`                  | Welcome page, animated test-file counts, four-step workflow          |
| Testing Lab — index | `/lab`               | Four module cards + vocabulary cheatsheet                            |
| Unit testing        | `/lab/unit`          | Math-helper SUT + `MathHelperTest` walkthrough                       |
| Feature testing     | `/lab/feature`       | **TASK 01–04** — `HomeTest` + `RoutesTest` walkthrough               |
| HTTP testing        | `/lab/http`          | Assertion catalogue + `FormSubmissionTest`                           |
| Database testing    | `/lab/database`      | `PostModel` + `PostModelTest` with `DatabaseTestTrait`               |
| Debugging           | `/debug`             | `dd()`, `dump()`, stack-trace reading, PHPUnit error catalogue       |
| Live runner         | `/runner`            | Click "Run tests" → shells out to PHPUnit → renders the output       |
| Demo form           | `/demo/form`         | CSRF-protected form used by `FormSubmissionTest`                     |
| Demo JSON           | `/demo/json`         | JSON endpoint used by `JsonResponseTest`                             |
| Demo echo           | `/demo/echo/{seg}`   | URL-segment echo used by `RoutesTest`                                |

---

## 2. Folder structure (custom files only)

```
test-drive/
├── .env                                       # baseURL, dev DB, tests DB
├── app/
│   ├── Config/
│   │   ├── Database.php                       # default group + tests group
│   │   ├── Filters.php                        # global 'csrf' before-filter
│   │   └── Routes.php                         # every named route
│   ├── Controllers/
│   │   ├── BaseController.php                 # form/url/html/text helpers
│   │   ├── Dashboard.php                      # / — counts tests on disk
│   │   ├── Lab.php                            # /lab/* educational pages
│   │   ├── Debug.php                          # /debug walkthrough
│   │   ├── Demo.php                           # test targets: json/echo/form
│   │   ├── Runner.php                         # POST /runner/run — spawns PHPUnit
│   │   └── Home.php                           # redirects "/" → Dashboard
│   ├── Database/Migrations/
│   │   └── 2026-01-01-000001_CreatePostsTable.php
│   ├── Helpers/
│   │   └── math_helper.php                    # SUT for unit tests
│   ├── Models/
│   │   └── PostModel.php                      # SUT for database tests
│   └── Views/
│       ├── layouts/main.php                   # dark VS Code-style shell
│       ├── partials/
│       │   ├── sidebar.php
│       │   └── codeblock.php                  # syntax-highlighted code panel
│       ├── dashboard/index.php
│       ├── lab/{index,unit,feature,http,database}.php
│       ├── debug/index.php
│       ├── runner/index.php
│       └── demo/{form,form_ok}.php
├── public/assets/
│   ├── css/style.css                          # dark theme + glassmorphism
│   └── js/main.js                             # clock, counters, runner AJAX
└── tests/                                     # ← the main deliverable
    ├── _support/                              # CI4-shipped helpers
    ├── unit/
    │   ├── HealthTest.php                     # CI4-shipped baseline
    │   └── MathHelperTest.php                 # ← 11 tests, 13 assertions
    ├── feature/
    │   ├── HomeTest.php                       # ← TASK 01–03
    │   ├── RoutesTest.php                     # ← @dataProvider sweep
    │   ├── FormSubmissionTest.php             # ← CSRF + validation flow
    │   └── JsonResponseTest.php               # ← JSON shape + headers
    ├── database/
    │   ├── ExampleDatabaseTest.php            # CI4-shipped baseline
    │   └── PostModelTest.php                  # ← DatabaseTestTrait
    └── session/
        └── ExampleSessionTest.php             # CI4-shipped baseline
```

Everything else is the unmodified CI 4.4 skeleton produced by `composer create-project codeigniter4/appstarter "^4.4"`.

---

## 3. Setup (XAMPP / Windows)

### 3.1 Prerequisites

* **XAMPP** with PHP 8.0+ and MySQL 5.7+ / MariaDB 10.4+
* **Composer 2** (for the initial framework install)
* PHP extensions: `intl`, `mbstring`, `mysqlnd`, `fileinfo`

### 3.2 Two databases

Both databases live in MySQL. The development DB holds whatever data the running app writes; the **tests** DB is separate so PHPUnit can truncate and refresh between runs without ever touching dev state.

```bash
# Production / development DB
C:\xampp\php\php.exe -r "$m=new mysqli('localhost','root','allecram123','',3306); $m->query('CREATE DATABASE IF NOT EXISTS testdrive_lab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'); echo $m->error ?: 'OK';"

# Isolated tests DB
C:\xampp\php\php.exe -r "$m=new mysqli('localhost','root','allecram123','',3306); $m->query('CREATE DATABASE IF NOT EXISTS testdrive_lab_tests CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'); echo $m->error ?: 'OK';"
```

Credentials baked into `.env`:

```
database.default.database = testdrive_lab
database.tests.database   = testdrive_lab_tests
```

### 3.3 Install + migrate

```bash
cd H:\Replit_mobile_dev\test-drive
composer install
C:\xampp\php\php.exe spark migrate
```

Expected output:

```
Running: (App) 2026-01-01-000001_App\Database\Migrations\CreatePostsTable
Migrations complete.
```

### 3.4 Launch

```bash
C:\xampp\php\php.exe spark serve
```

Browse to **http://localhost:8080**.

---

## 4. Run the tests — the activity

### Activity TASK 01 — open the test file

Open `tests/feature/HomeTest.php`. This is the entry point.

### Activity TASK 02 — read the test method

```php
public function testHomePage(): void
{
    // 1. Fire a GET request through the framework.
    $result = $this->get('/');

    // 2. Assert: the response status code is 200 OK.
    $result->assertStatus(200);
}
```

* `public function test...()` — PHPUnit auto-discovers any public method whose name starts with `test`.
* `$this->get('/')` — comes from `FeatureTestTrait`. It runs a synthetic GET through the CI4 router; no web server needed.
* `$result` is a `TestResponse` with helper assertions like `assertStatus()`, `assertSee()`, `assertHeader()`.

### Activity TASK 03 — understand the assertion

`$result->assertStatus(200)` says **the response status code MUST equal 200**.

* `200 OK` — the server received and successfully processed your request.
* `302/303` — redirect (you'd assert these after form submissions).
* `403 Forbidden` — CSRF token missing or invalid.
* `404 Not Found` — route doesn't exist.
* `500 Internal Server Error` — uncaught exception (a bug).

If the homepage returns anything other than 200, PHPUnit prints a red `F` with the file and line. Go fix it.

### Activity TASK 04 — run the suite

**From the terminal:**

```bash
cd H:\Replit_mobile_dev\test-drive

# run everything
vendor\bin\phpunit

# run just the home test class
vendor\bin\phpunit tests/feature/HomeTest.php

# run just the home test method, with prose output
vendor\bin\phpunit --filter testHomePage --testdox
```

Expected output on a green run:

```
PHPUnit 9.6.34 by Sebastian Bergmann and contributors.

.......................................                          39 / 39 (100%)

Time: 00:01.198, Memory: 14.00 MB

OK (39 tests, 55 assertions)
```

**From the browser:** visit `/runner` and click **Run tests**. The button POSTs to `/runner/run`, which spawns `vendor/bin/phpunit` server-side and pipes the output back into the terminal panel on the page.

---

## 5. Reading PHPUnit output

```
PHPUnit 9.6.34 by Sebastian Bergmann and contributors.

........F..E............................                          39 / 39 (100%)
        ↑   ↑
        |   └── 'E' = an error (uncaught exception in the test)
        └────── 'F' = a failed assertion

Time: 00:01.198, Memory: 14.00 MB

FAILURES!
Tests: 39, Assertions: 55, Failures: 1, Errors: 1.
```

* **A dot** `.` — a passing test.
* **An `F`** — a failed assertion. The expected and actual values are printed below.
* **An `E`** — an uncaught exception (the test method threw). Stack trace is printed below.
* **An `S`** — skipped. **An `R`** — risky.
* **The summary line** tells you how many of each.

---

## 6. The four flavours of test we cover

### 6.1 Unit tests — `tests/unit/`

Pure functions, no framework state. `MathHelperTest` verifies `sum_numbers()`, `is_even()`, `factorial()`, `slugify()` — including the negative-input case that must throw (`expectException()`).

### 6.2 Feature tests — `tests/feature/`

Drive the framework end-to-end without booting a web server. `HomeTest` is the canonical example. `RoutesTest` uses `@dataProvider` to sweep every named page in one method.

### 6.3 HTTP response tests — `tests/feature/`

Specialised feature tests that focus on headers / JSON shape / redirects. `FormSubmissionTest` exercises the CSRF-protected POST endpoint three ways: GET the form, valid POST, invalid POST. `JsonResponseTest` verifies the JSON endpoint's content type and decoded structure.

### 6.4 Database tests — `tests/database/`

Use `DatabaseTestTrait`. The trait auto-migrates the `App` namespace into the `tests` connection group and refreshes between test methods, so each one starts from a known empty state.

---

## 7. Debugging tools

| Tool             | Purpose                                                                                      |
|------------------|-----------------------------------------------------------------------------------------------|
| `dd($value)`     | "Dump and die" — pretty-print, then stop.                                                     |
| `dump($value)`   | Same printer, but execution continues. Useful in loops.                                       |
| Debug toolbar    | Bottom-right corner of every page in `CI_ENVIRONMENT=development`. Timing, queries, request.  |
| Stack trace      | Top frame (`#0`) is the failing call. Walk down until you reach **your** code; that's the bug.|
| CI4 logs         | `writable/logs/log-YYYY-MM-DD.log` captures every exception with full stack.                  |
| `--testdox`      | PHPUnit flag: prints a human-readable list of every test method instead of dots.              |

The Debugging page at `/debug` has examples of each plus a "common PHPUnit error" table.

---

## 8. Troubleshooting

| Symptom                                                              | Likely cause / fix                                                                                                |
|----------------------------------------------------------------------|--------------------------------------------------------------------------------------------------------------------|
| `Class "SQLite3" not found`                                          | This project uses MySQL for the tests DB; make sure `testdrive_lab_tests` exists and `.env` points there.         |
| `Unable to connect to your database server`                          | MySQL not running, or wrong password in `.env`.                                                                   |
| `Class "Locale" not found`                                           | `intl` extension not enabled in `C:\xampp\php\php.ini`.                                                            |
| All tests pass locally but the runner endpoint shows zeros           | Browser refresh — the parser was updated to handle both "OK (...)" and "FAILURES!" summary shapes.                |
| Live runner errors with "Could not launch PHPUnit"                   | The bundled phpunit lives at `vendor/phpunit/phpunit/phpunit`. Run `composer install` to restore it.              |

---

## 9. Credits

Built as a teaching deliverable for a CI4 testing module. Framework: [CodeIgniter 4.4](https://codeigniter.com). UI: Bootstrap 5 + Bootstrap Icons + Google Fonts (Inter / JetBrains Mono) + [highlight.js](https://highlightjs.org) atom-one-dark theme.
