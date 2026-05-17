<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>403 Forbidden</title>
    <style>
        body {
            background: #fafafa;
            font-family: system-ui, sans-serif;
            color: #333;
            margin: 0;
            padding: 2rem;
        }
        .wrap {
            max-width: 560px;
            margin: 4rem auto;
            padding: 2rem;
            background: #fff;
            text-align: center;
            border: 1px solid #fecaca;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
        }
        h1 {
            font-size: 4rem;
            margin: 0 0 0.5rem;
            color: #b91c1c;
        }
        h2 {
            margin: 0 0 1rem;
            font-size: 1.25rem;
            color: #991b1b;
        }
        p { line-height: 1.6; color: #555; }
        a {
            display: inline-block;
            margin-top: 1.25rem;
            color: #2563eb;
            text-decoration: none;
        }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>403</h1>
    <h2>Forbidden</h2>
    <p>
        <?php if (! empty($message)) : ?>
            <?= esc($message) ?>
        <?php else : ?>
            The action you requested is not allowed.
        <?php endif; ?>
    </p>
    <p><strong>CSRF protection blocked this request.</strong><br>The form was submitted without a valid <code>csrf_field()</code> token.</p>
    <a href="javascript:history.back()">&larr; Go back to the lab</a>
</div>
</body>
</html>
