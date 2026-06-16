<?php
require_once __DIR__ . '/includes/store.php';

/* ---------- Auth ---------- */
$loginError = '';

if (isset($_GET['logout'])) {
    unset($_SESSION['dash_auth']);
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    if (hash_equals(DASHBOARD_PASSWORD, $_POST['password'])) {
        $_SESSION['dash_auth'] = true;
        header('Location: dashboard.php');
        exit;
    }
    $loginError = 'Password errata.';
}

$authed = !empty($_SESSION['dash_auth']);

/* ---------- CSV export ---------- */
if ($authed && isset($_GET['export'])) {
    $rows = array_reverse(get_submissions()); // oldest first for the file
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="amiwa-contatti-' . date('Ymd') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Data', 'Nome', 'Email', 'Telefono', 'Oggetto', 'Messaggio']);
    foreach ($rows as $r) {
        fputcsv($out, [$r['date'], $r['name'], $r['email'], $r['phone'], $r['subject'], $r['message']]);
    }
    fclose($out);
    exit;
}
?>
<!DOCTYPE html>
<html lang="it-IT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Dashboard – <?= e(SITE_NAME) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dash-body">

<?php if (!$authed): ?>
    <!-- ---------- Login screen ---------- -->
    <div class="dash-login">
        <form method="post" class="login-card">
            <div class="brand brand-center">
                <span class="brand-mark" aria-hidden="true">A</span>
                <span class="brand-name">AMIWA <span class="brand-name-accent">ITALIA</span></span>
            </div>
            <h1>Dashboard</h1>
            <p>Area riservata – accedi per gestire i messaggi.</p>
            <?php if ($loginError): ?><div class="alert alert-error"><?= e($loginError) ?></div><?php endif; ?>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" autofocus required>
            </div>
            <button class="btn btn-primary btn-block" type="submit">Accedi</button>
            <a class="dash-back" href="index.html">← Torna al sito</a>
        </form>
    </div>

<?php else:
    /* ---------- Dashboard ---------- */
    $subs = get_submissions();
    $total = count($subs);
    $today = 0; $week = 0;
    $now = time();
    foreach ($subs as $s) {
        $t = strtotime($s['date']);
        if (date('Y-m-d', $t) === date('Y-m-d')) $today++;
        if ($t >= $now - 7 * 86400) $week++;
    }
?>
    <header class="dash-header">
        <div class="container dash-header-inner">
            <div class="brand">
                <span class="brand-mark" aria-hidden="true">A</span>
                <span class="brand-name">AMIWA <span class="brand-name-accent">ITALIA</span> · Dashboard</span>
            </div>
            <div class="dash-actions">
                <a class="btn btn-outline btn-sm" href="index.html" target="_blank">Vedi sito</a>
                <a class="btn btn-outline btn-sm" href="dashboard.php?export=1">Esporta CSV</a>
                <a class="btn btn-primary btn-sm" href="dashboard.php?logout=1">Esci</a>
            </div>
        </div>
    </header>

    <main class="container dash-main">
        <h1 class="dash-title">Messaggi dal modulo di contatto</h1>

        <div class="stats-grid">
            <div class="stat-card"><span class="stat-num"><?= $total ?></span><span class="stat-label">Totali</span></div>
            <div class="stat-card"><span class="stat-num"><?= $week ?></span><span class="stat-label">Ultimi 7 giorni</span></div>
            <div class="stat-card"><span class="stat-num"><?= $today ?></span><span class="stat-label">Oggi</span></div>
        </div>

        <?php if (!$total): ?>
            <div class="empty-state">
                <p>Nessun messaggio ricevuto per ora.</p>
                <a class="btn btn-outline btn-sm" href="contact.html" target="_blank">Apri il modulo di contatto</a>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Data</th><th>Nome</th><th>Contatti</th><th>Oggetto</th><th>Messaggio</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($subs as $s): ?>
                        <tr>
                            <td class="nowrap"><?= e(date('d/m/Y H:i', strtotime($s['date']))) ?></td>
                            <td><strong><?= e($s['name']) ?></strong></td>
                            <td>
                                <a href="mailto:<?= e($s['email']) ?>"><?= e($s['email']) ?></a>
                                <?php if (!empty($s['phone'])): ?><br><a href="tel:<?= e($s['phone']) ?>"><?= e($s['phone']) ?></a><?php endif; ?>
                            </td>
                            <td><span class="tag"><?= e($s['subject']) ?></span></td>
                            <td class="msg-cell"><?= nl2br(e($s['message'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
<?php endif; ?>

</body>
</html>
