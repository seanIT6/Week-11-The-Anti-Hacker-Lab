<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anti-Hacker Lab — CSRF &amp; XSS</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: system-ui, sans-serif;
            max-width: 640px;
            margin: 2rem auto;
            padding: 0 1rem;
            color: #1a1a2e;
            line-height: 1.5;
        }
        h1 { font-size: 1.5rem; margin-bottom: 0.25rem; }
        .subtitle { color: #555; margin-bottom: 1.5rem; }
        section {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 1.25rem;
            margin-bottom: 1.25rem;
        }
        section h2 { font-size: 1rem; margin: 0 0 0.75rem; }
        label { display: block; font-weight: 600; margin-bottom: 0.35rem; }
        input[type="text"] {
            width: 100%;
            padding: 0.5rem 0.65rem;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1rem;
        }
        button {
            margin-top: 0.75rem;
            padding: 0.5rem 1.25rem;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            cursor: pointer;
        }
        button:hover { background: #1d4ed8; }
        button.danger { background: #dc2626; }
        button.danger:hover { background: #b91c1c; }
        .output {
            margin-top: 1rem;
            padding: 0.75rem 1rem;
            background: #f0fdf4;
            border: 1px solid #86efac;
            border-radius: 4px;
        }
        .hint { font-size: 0.875rem; color: #666; margin-top: 0.5rem; }
        code { background: #f3f4f6; padding: 0.1em 0.35em; border-radius: 3px; font-size: 0.9em; }
    </style>
</head>
<body>
    <h1>Anti-Hacker Lab</h1>
    <p class="subtitle">CSRF protection and XSS escaping (CodeIgniter 4)</p>

    <section>
        <h2>Task 02 — Form with CSRF token</h2>
        <form method="post" action="">
            <?= csrf_field() ?>
            <label for="name">Your name (try <code>&lt;b&gt;John&lt;/b&gt;</code> for XSS test)</label>
            <input type="text" id="name" name="name" value="<?= esc(old('name', '')) ?>" placeholder="e.g. &lt;b&gt;John&lt;/b&gt;">
            <button type="submit">Submit</button>
        </form>
        <p class="hint">This form includes <code>csrf_field()</code> — it should submit successfully.</p>
    </section>

    <section>
        <h2>Task 02b — CSRF test (no token → 403)</h2>
        <form method="post" action="">
            <label for="csrf_test_name">Enter any name and submit:</label>
            <input type="text" id="csrf_test_name" name="name" placeholder="Test">
            <button type="submit" class="danger">Submit without CSRF token</button>
        </form>
        <p class="hint">This form has <strong>no</strong> <code>csrf_field()</code>. Submitting it must show <strong>403 Forbidden</strong>.</p>
    </section>

    <?php if ($submitted): ?>
    <section>
        <h2>Task 03 — Escaped output</h2>
        <p>You entered:</p>
        <div class="output"><?= esc($userInput) ?></div>
        <p class="hint">If escaping works, <code>&lt;b&gt;John&lt;/b&gt;</code> appears as plain text, not bold.</p>
    </section>
    <?php endif; ?>
</body>
</html>
