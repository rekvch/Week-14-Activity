/**
 * The Test Drive — UI scripts.
 *
 *   1. ticking clock in the top bar
 *   2. animated counters on stat cards
 *   3. "Copy" buttons on code panels
 *   4. live test runner (POST → JSON → render)
 *   5. toast auto-dismiss
 */
(function () {
    'use strict';

    // ---- 1. clock ----
    const clockEl = document.getElementById('td-clock');
    if (clockEl) {
        const tick = () => {
            const d = new Date();
            const p = n => String(n).padStart(2, '0');
            clockEl.textContent = `${p(d.getHours())}:${p(d.getMinutes())}:${p(d.getSeconds())}`;
        };
        tick();
        setInterval(tick, 1000);
    }

    // ---- 2. animated counters ----
    const easeOut = t => 1 - Math.pow(1 - t, 3);
    document.querySelectorAll('[data-count-to]').forEach(el => {
        const target = parseInt(el.dataset.countTo, 10);
        if (isNaN(target) || target === 0) { el.textContent = String(target || 0); return; }
        const duration = 800;
        const start = performance.now();
        const step = now => {
            const t = Math.min((now - start) / duration, 1);
            el.textContent = Math.round(easeOut(t) * target).toLocaleString();
            if (t < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    });

    // ---- 3. copy buttons ----
    document.querySelectorAll('[data-copy-target]').forEach(btn => {
        btn.addEventListener('click', () => {
            const card = btn.closest('.td-code-card');
            const code = card && card.querySelector('[data-code]');
            if (!code) return;
            navigator.clipboard.writeText(code.textContent || '').then(() => {
                const original = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check2"></i> Copied';
                setTimeout(() => { btn.innerHTML = original; }, 1400);
            }).catch(() => {});
        });
    });

    // ---- 4. live test runner ----
    const runBtn   = document.getElementById('td-run');
    const stateEl  = document.getElementById('td-state');
    const outputEl = document.getElementById('td-output');
    const resultEl = document.getElementById('td-result');
    const tEl      = document.getElementById('td-stat-tests');
    const aEl      = document.getElementById('td-stat-assertions');
    const fEl      = document.getElementById('td-stat-fail');
    const dEl      = document.getElementById('td-stat-time');

    if (runBtn) {
        runBtn.addEventListener('click', async () => {
            runBtn.disabled = true;
            if (stateEl) { stateEl.textContent = 'running…'; stateEl.className = 'td-runner-state is-running'; }
            if (resultEl) { resultEl.textContent = 'spawning PHPUnit…'; resultEl.className = 'td-runner-result'; }
            if (outputEl) outputEl.textContent = '$ vendor/bin/phpunit\n…\n';

            const tokenName = getCsrfTokenName();
            const tokenHash = getCsrfTokenHash();
            const body = new FormData();
            if (tokenName && tokenHash) body.append(tokenName, tokenHash);

            try {
                const resp = await fetch('/runner/run', { method: 'POST', body, credentials: 'same-origin' });
                if (!resp.ok) {
                    throw new Error('HTTP ' + resp.status);
                }
                const data = await resp.json();
                const s = data.summary || {};
                const out = data.output || '';

                if (outputEl) outputEl.textContent = out || '(no output)';
                if (tEl) tEl.textContent = String(s.tests ?? '—');
                if (aEl) aEl.textContent = String(s.assertions ?? '—');
                if (fEl) fEl.textContent = String((s.failures ?? 0) + (s.errors ?? 0));
                if (dEl) dEl.textContent = (s.duration_s ?? 0) + 's';

                if (s.passed) {
                    stateEl.textContent = '✓ all green'; stateEl.className = 'td-runner-state is-pass';
                    resultEl.textContent = `OK (${s.tests} tests, ${s.assertions} assertions)`;
                    resultEl.className = 'td-runner-result is-pass';
                } else {
                    stateEl.textContent = '✗ red bar'; stateEl.className = 'td-runner-state is-fail';
                    resultEl.textContent = `FAILURES! Tests: ${s.tests}, Failures: ${s.failures}, Errors: ${s.errors}`;
                    resultEl.className = 'td-runner-result is-fail';
                }
            } catch (e) {
                if (outputEl) outputEl.textContent = 'Could not run: ' + (e && e.message ? e.message : 'unknown error');
                if (stateEl)  { stateEl.textContent = 'error'; stateEl.className = 'td-runner-state is-fail'; }
                if (resultEl) { resultEl.textContent = 'runner error'; resultEl.className = 'td-runner-result is-fail'; }
            } finally {
                runBtn.disabled = false;
            }
        });
    }

    // ---- 5. toast dismissal ----
    document.querySelectorAll('.td-toast').forEach(card => {
        setTimeout(() => card.classList.add('is-leaving'), 4400);
        setTimeout(() => card.remove(), 4800);
    });

    // ---- helpers ----
    function getCsrfTokenName() {
        // CI4 cookie-mode CSRF puts the token name/value in a cookie pair we
        // can't read directly. Easier: include a hidden form-field on the
        // page. For the runner we instead rely on the cookie name lookup.
        const meta = document.querySelector('meta[name="csrf-token-name"]');
        return meta ? meta.content : 'csrf_token_name';
    }
    function getCsrfTokenHash() {
        const meta = document.querySelector('meta[name="csrf-token-hash"]');
        if (meta) return meta.content;
        // fallback: read csrf cookie
        const match = document.cookie.match(/csrf_cookie_name=([^;]+)/);
        return match ? decodeURIComponent(match[1]) : '';
    }
})();
