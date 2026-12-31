<?php
// Receive and validate form values using PHP. No database is required.
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html#register', true, 303);
    exit;
}
function input($key) {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}
function e($value) {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function valid_text($value, $max) {
    $length = preg_match_all('/./us', $value, $matches);
    return $length !== false && $length > 0 && $length <= $max;
}
$name = input('full_name');
$username = input('username');
$email = input('email');
$college = input('college');
$game = input('game');
$mode = input('mode');
$experience = input('experience');
$session = input('session');
$team = input('team_name');
$confirm = input('confirm');
$players = [input('player1'), input('player2'), input('player3'), input('player4')];
$errors = [];
if (!valid_text($name, 100)) $errors[] = 'Enter a valid full name.';
if (!valid_text($username, 30)) $errors[] = 'Enter a valid gamer tag (maximum 30 characters).';
if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
if (!valid_text($college, 150)) $errors[] = 'Enter your college name.';
$gameModes = ['BGMI' => ['Solo','Duo','Squad'], 'Valorant' => ['Team of 5'], 'Free Fire' => ['Solo','Duo','Squad']];
$modeSizes = ['Solo' => 1, 'Duo' => 2, 'Squad' => 4, 'Team of 5' => 5];
if (!isset($gameModes[$game]) || !in_array($mode, $gameModes[$game], true)) {
    $errors[] = 'Choose a valid game and compatible participation mode.';
}
if (!in_array($experience, ['Beginner','Intermediate','Advanced'], true)) $errors[] = 'Select your experience level.';
if (!in_array($session, ['Morning','Afternoon','Evening'], true)) $errors[] = 'Select a valid session.';
if ($confirm !== 'yes') $errors[] = 'Confirm the fair play and demonstration terms.';
$teamSize = $modeSizes[$mode] ?? 1;
$roster = [$username];
if ($teamSize > 1) {
    if (!valid_text($team, 60)) $errors[] = 'Enter a valid team name.';
    for ($i = 0; $i < $teamSize - 1; $i++) {
        if (!valid_text($players[$i], 30)) $errors[] = 'Enter a valid gamer tag for teammate ' . ($i + 1) . '.';
        $roster[] = $players[$i];
    }
    $normalized = array_map('strtolower', $roster);
    if (count(array_unique($normalized)) !== count($roster)) $errors[] = 'Each player must have a different gamer tag.';
} else {
    $team = 'Individual player';
}
if ($errors) http_response_code(422);
$pass = $errors ? '' : 'BA-' . strtoupper(bin2hex(random_bytes(4)));
$details = [
    'Full name' => $name, 'Gamer tag' => $username, 'Email' => $email,
    'College / institution' => $college, 'Game' => $game, 'Mode' => $mode,
    'Experience' => $experience, 'Preferred session' => $session,
    'Team name' => $team, 'Total players' => (string)$teamSize,
    'Fair play confirmation' => 'Accepted'
];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $errors ? 'Check your details' : 'Player pass' ?> — Battle Arena</title>
<link rel="stylesheet" href="style.css">
<script src="vendor/jquery.min.js" defer></script>
<script src="script.js" defer></script>
</head>
<body>
<header class="header"><div class="header-inner"><a class="logo" href="index.html"><span class="logo-mark" aria-hidden="true">BA</span><span>BATTLE<span class="lime">ARENA</span></span></a><nav aria-label="Main navigation"><a href="index.html#register">New registration ↗</a></nav></div></header>
<main class="container result">
<?php if ($errors): ?>
  <section class="form-card error-card">
    <p class="kicker">Submission incomplete</p>
    <h1>Check your details.</h1>
    <p>Correct these fields and try again:</p>
    <ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
    <div class="actions"><a class="btn subtle" href="index.html#register">Open form</a><button id="edit-form" class="btn primary" type="button" hidden>Go back and edit</button></div>
  </section>
<?php else: ?>
  <div class="result-heading"><p class="kicker"><span class="pulse"></span> Submission successful</p><h1>YOU'RE IN<span class="lime">.</span></h1><p>Here is your demo player pass and the details you submitted.</p></div>
  <div class="result-grid">
    <section class="form-card" aria-labelledby="summary-title">
      <h2 id="summary-title">Registration summary</h2>
      <dl class="details-grid">
        <?php foreach ($details as $label => $value): ?>
          <div><dt><?= e($label) ?></dt><dd><?= e($value) ?></dd></div>
        <?php endforeach; ?>
      </dl>
      <h3>Player roster</h3>
      <ol class="roster-list">
        <?php foreach ($roster as $i => $player): ?>
          <li><strong><?= e($player) ?></strong><span><?= $i === 0 ? 'Captain' : 'Teammate ' . $i ?></span></li>
        <?php endforeach; ?>
      </ol>
      <div class="actions"><a class="btn subtle" href="index.html#register">New registration</a><button id="print-pass" type="button" class="btn primary" hidden>Print / Save PDF</button></div>
    </section>
    <aside class="preview">
      <div class="pass-preview final-pass">
        <div class="pass-brand"><span>BATTLE<span class="lime">ARENA</span></span><span class="mono">DEMO PASS</span></div>
        <p class="preview-label">GAMER TAG</p>
        <strong class="pass-name"><?= e($username) ?></strong>
        <div class="preview-row"><div><span>Game</span><b><?= e($game) ?></b></div><div><span>Mode</span><b><?= e($mode) ?></b></div></div>
        <div class="preview-row"><div><span>Session</span><b><?= e($session) ?></b></div><div><span>Players</span><b><?= e((string)$teamSize) ?></b></div></div>
        <div class="barcode" aria-hidden="true"></div>
        <span class="mono pass-id"><?= e($pass) ?></span>
        <span class="pass-watermark">Demonstration only · not a scannable ticket</span>
      </div>
      <p class="field-help">This pass is generated by PHP from the submitted details. No registration is stored and no real event entry is granted.</p>
    </aside>
  </div>
<?php endif; ?>
</main>
<footer class="footer"><div class="container"><strong>BATTLE<span class="lime">ARENA</span></strong><p>Developed by Shabhareesh.S · BCSL504 Web Technology Lab</p></div></footer>
</body>
</html>
