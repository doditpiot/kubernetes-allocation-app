<?php
// Author: HAMAILI Ahmed-IMAD
// Small layout helpers used by the allocation pages.

function page_header(string $title): void
{
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . h($title) . '</title>';
    echo '<style>
        body { font-family: Arial, sans-serif; margin: 32px; color: #1f2937; }
        a { color: #1d4ed8; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .card { max-width: 760px; border: 1px solid #d7dde8; border-radius: 8px; padding: 20px; }
        .nav a { display: block; margin: 8px 0; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select { min-width: 280px; padding: 8px; margin-top: 4px; border: 1px solid #cbd5e1; border-radius: 4px; }
        button { margin-top: 16px; padding: 8px 14px; border: 0; border-radius: 4px; background: #2563eb; color: white; cursor: pointer; }
        button:hover { background: #1d4ed8; }
        table { border-collapse: collapse; margin-top: 16px; min-width: 650px; }
        th, td { border: 1px solid #d7dde8; padding: 8px 10px; text-align: left; }
        th { background: #f1f5f9; }
        .ok { color: #047857; }
        .error { color: #b91c1c; }
    </style></head><body><div class="card">';
    echo '<h1>' . h($title) . '</h1>';
}

function page_footer(): void
{
    echo '<p><a href="index.php">Back to Home</a></p>';
    echo '</div></body></html>';
}
