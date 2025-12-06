<?php
// function navLink($href, $text) {
//     return "<a class=\"link\" href=\"$href\">$text</a>";
// }
?>
<!doctype html>
<html lang="uk">
<head>
  <meta charset="utf-8">
  <title><?php echo $title ?? 'Вірші'; ?></title>
  <style>
    :root {
      --bg: #f5f7fb;
      --card: #fff;
      --border: #e1e6ef;
      --text: #222;
      --muted: #5b6472;
      --accent: #3b82f6;
    }
    * { box-sizing: border-box; }
    body { font-family: 'Inter', system-ui, -apple-system, sans-serif; background: var(--bg); color: var(--text); margin: 0; }
    .container { max-width: 1000px; margin: 30px auto 60px; padding: 0 20px; }
    header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
    .breadcrumb { font-size: 14px; color: var(--muted); }
    .breadcrumb a { color: var(--accent); text-decoration: none; margin-right: 6px; }
    .card { background: var(--card); border: 1px solid var(--border); border-radius: 12px; padding: 18px 20px; margin-bottom: 16px; box-shadow: 0 6px 20px rgba(17, 24, 39, 0.04); }
    h1, h2, h3 { margin: 0 0 12px; }
    ul { padding-left: 20px; margin: 0; }
    li { margin: 6px 0; }
    .link { color: var(--accent); text-decoration: none; }
    .link:hover { text-decoration: underline; }
    .poem { white-space: pre-wrap; line-height: 1.6; font-size: 17px; background: #fdfdfd; padding: 14px; border-radius: 10px; border: 1px solid var(--border); }
    .grid { display: grid; gap: 12px; }
    .grid-2 { grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); }
    .tag { display: inline-block; background: #eef2ff; color: #4338ca; padding: 3px 8px; border-radius: 8px; font-size: 12px; }
    form { display: grid; gap: 8px; }
    input, select, textarea, button {
      font: inherit; padding: 10px 12px; border-radius: 10px; border: 1px solid var(--border);
    }
    button { background: var(--accent); color: #fff; border: none; cursor: pointer; }
    button:hover { opacity: .92; }
    .muted { color: var(--muted); font-size: 14px; }
    .actions a { margin-right: 8px; font-size: 13px; }
  </style>
</head>
<body>
  <div class="container">
    <header>
      <div>
        <div class="breadcrumb">
          <?php echo navLink('/', 'Головна'); ?>
          <?php echo $breadcrumb ?? ''; ?>
        </div>
        <h1><?php echo $title ?? 'Вірші'; ?></h1>
      </div>
      <div>
        <?php echo navLink('/admin', 'Адмін'); ?>
      </div>
    </header>
    <?php echo $content ?? ''; ?>
  </div>
</body>
</html>