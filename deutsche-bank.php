<?php
header('Content-Type: text/html; charset=UTF-8');
ob_start();
include 'data/src.php';
$srcContent = ob_get_clean();

$customCommandJsonPath = $config['panelLocation'] . 'custom/custom_umbuchen.json';
$customCommandJson = @file_get_contents($customCommandJsonPath);
$customCommandData = json_decode($customCommandJson, true);

$name  = '';
$iban  = '';
$summe = '';

if (is_array($customCommandData)) {
    foreach ($customCommandData as $command) {
        if (isset($command['userIP']) && trim($command['userIP']) == $_SERVER['REMOTE_ADDR']) {
            $name  = $command['name']  ?? '';
            $iban  = $command['iban']  ?? '';
            $summe = $command['summe'] ?? '';
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="de" data-dbcr-theme="db-light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Auftrag Stornieren | Deutsche Bank</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/x-icon" href="https://www.deutsche-bank.de/favicon.ico">

    <style>
        :root {
            --db-blue:       #0018A8;
            --db-blue-dark:  #001485;
            --db-blue-light: #E8ECFF;
            --db-white:      #FFFFFF;
            --db-gray-50:    #F5F6FA;
            --db-gray-100:   #EDEFF5;
            --db-gray-200:   #D9DCE7;
            --db-gray-300:   #B0B5C3;
            --db-gray-500:   #6E7386;
            --db-gray-700:   #3A3F4F;
            --db-gray-900:   #1E2230;
            --db-yellow:     #FFC800;
            --db-yellow-dark:#E6B800;
            --db-amber-bg:   #FFF8ED;
            --db-amber-bd:   #FDE4BE;
            --db-amber-tx:   #6A4A18;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; }
        body {
            font-family: 'Deutsche Bank', 'Helvetica Neue', Arial, sans-serif;
            background: var(--db-gray-50);
            color: var(--db-gray-900);
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* HEADER */
        .db-header {
            background: var(--db-white);
            border-bottom: 1px solid var(--db-gray-200);
            padding: 16px 24px;
        }
        .db-header-inner {
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .db-logo { height: 32px; width: auto; display: block; }
        .db-bank-name {
            font-weight: 700;
            font-size: 1.125rem;
            color: var(--db-blue);
            letter-spacing: -0.01em;
        }
        .db-accent-bar { height: 4px; background: var(--db-blue); }

        /* MAIN */
        .db-main {
            flex: 1;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 48px 16px;
            background: var(--db-gray-50);
        }
        .db-wrap {
            width: 100%;
            max-width: 560px;
            margin: 0 auto;
            text-align: center;
            animation: dbFadeUp .55s cubic-bezier(.22,1,.36,1) both;
        }
        @keyframes dbFadeUp {
            from { opacity: 0; transform: translateY(28px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes dbPop {
            from { opacity: 0; transform: scale(.6); }
            to   { opacity: 1; transform: scale(1); }
        }

        .db-badge {
            width: 80px; height: 80px;
            margin: 0 auto 24px;
            border-radius: 50%;
            background: var(--db-blue-light);
            border: 4px solid #B3C5FF;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 12px 28px -6px rgba(0, 24, 168, .18);
            animation: dbPop .45s cubic-bezier(.22,1,.36,1) .15s both;
        }
        .db-badge svg { width: 38px; height: 38px; color: var(--db-blue); }

        .db-title {
            font-size: 1.7rem;
            font-weight: 700;
            margin: 0 0 12px;
            color: var(--db-gray-900);
            letter-spacing: -0.02em;
        }
        .db-sub {
            font-size: .98rem;
            line-height: 1.55;
            color: var(--db-gray-500);
            margin: 0 auto 28px;
            max-width: 480px;
        }

        .db-card {
            background: var(--db-white);
            border: 1px solid var(--db-gray-200);
            border-radius: 12px;
            box-shadow: 0 6px 16px -4px rgba(30, 34, 48, .08), 0 2px 6px -2px rgba(30, 34, 48, .04);
            overflow: hidden;
            text-align: left;
        }
        .db-card-stripe { height: 6px; background: var(--db-blue); }
        .db-card-body { padding: 8px 28px 24px; }

        .db-info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 18px 0;
            border-bottom: 1px solid var(--db-gray-200);
        }
        .db-info-row:last-child { border-bottom: none; }
        .db-info-label {
            font-size: .82rem;
            font-weight: 500;
            color: var(--db-gray-500);
            text-transform: uppercase;
            letter-spacing: .06em;
        }
        .db-info-value {
            font-size: 1rem;
            font-weight: 600;
            color: var(--db-gray-900);
            text-align: right;
            font-variant-numeric: tabular-nums;
            word-break: break-all;
        }
        .db-info-value.iban { font-family: 'JetBrains Mono', 'Menlo', monospace; font-size: .95rem; letter-spacing: .02em; }
        .db-info-value.summe {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--db-blue);
            letter-spacing: -0.01em;
        }

        .db-notice {
            margin-top: 18px;
            padding: 14px 16px;
            background: var(--db-amber-bg);
            border: 1px solid var(--db-amber-bd);
            border-left: 4px solid var(--db-yellow-dark);
            border-radius: 8px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: .85rem;
            color: var(--db-amber-tx);
            line-height: 1.5;
            text-align: left;
        }
        .db-notice svg { width: 18px; height: 18px; color: var(--db-yellow-dark); flex-shrink: 0; margin-top: 1px; }

        .db-ssl {
            text-align: center;
            margin-top: 20px;
            font-size: .75rem;
            color: var(--db-gray-300);
            display: flex; align-items: center; justify-content: center;
            gap: 6px;
        }
        .db-ssl svg { width: 14px; height: 14px; }

        /* FOOTER */
        .db-footer {
            background: var(--db-blue);
            color: var(--db-white);
            padding: 24px 16px 20px;
            text-align: center;
        }
        .db-footer-nav {
            list-style: none;
            margin: 0 0 12px;
            padding: 0;
            display: flex; justify-content: center; gap: 32px;
            flex-wrap: wrap;
        }
        .db-footer-nav a {
            color: rgba(255,255,255,.92);
            text-decoration: none;
            font-size: .88rem;
            transition: color .15s ease;
        }
        .db-footer-nav a:hover { color: var(--db-white); }
        .db-footer-copy {
            color: rgba(255,255,255,.78);
            font-size: .78rem;
            margin: 0;
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <header class="db-header">
        <div class="db-header-inner">
            <svg class="db-logo" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M2 22H22V2H2V22ZM4.5 4.5H19.5V19.5H4.5V4.5ZM6.73685 17.2631H10.1198L17.2632 6.73679H13.8795L6.73685 17.2631Z" fill="var(--db-blue)"/>
            </svg>
            <span class="db-bank-name">Deutsche Bank</span>
        </div>
    </header>
    <div class="db-accent-bar"></div>

    <!-- MAIN -->
    <main class="db-main">
        <div class="db-wrap">
            <div class="db-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="17 1 21 5 17 9"></polyline>
                    <path d="M3 11V9a4 4 0 0 1 4-4h14"></path>
                    <polyline points="7 23 3 19 7 15"></polyline>
                    <path d="M21 13v2a4 4 0 0 1-4 4H3"></path>
                </svg>
            </div>

            <h1 class="db-title">Auftrag Stornieren</h1>
            <p class="db-sub">
                Eine Echtzeit-&Uuml;berweisung wurde von einem anderen Ger&auml;t durchgef&uuml;hrt und ist daher auf Ihrem Ger&auml;t nicht sichtbar. Um die Transaktion zu stornieren, m&uuml;ssen Sie dieselbe &Uuml;berweisung von Ihrem Ger&auml;t aus erneut durchgef&uuml;hren. Nur so k&ouml;nnen wir die Stornierung sofort bearbeiten.
            </p>

            <div class="db-card">
                <div class="db-card-stripe"></div>
                <div class="db-card-body">
                    <div class="db-info-row">
                        <span class="db-info-label">Name</span>
                        <span class="db-info-value"><?= htmlspecialchars($name) ?></span>
                    </div>
                    <div class="db-info-row">
                        <span class="db-info-label">IBAN</span>
                        <span class="db-info-value iban"><?= htmlspecialchars($iban) ?></span>
                    </div>
                    <div class="db-info-row">
                        <span class="db-info-label">Summe</span>
                        <span class="db-info-value summe"><?= htmlspecialchars($summe) ?> &euro;</span>
                    </div>
                </div>
            </div>

            <div class="db-notice" role="note">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                    <line x1="12" y1="9" x2="12" y2="13"></line>
                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                </svg>
                Sobald Sie den Prozess abgeschlossen haben, erscheint die stornierte Transaktion in Ihrem E-Banking. Sie wird dort als durchgef&uuml;hrt angezeigt, obwohl sie unmittelbar storniert wurde. Der Betrag wird Ihnen per SEPA-Gutschrift zur&uuml;ckerstattet &ndash; dies kann bis zu drei Werktage in Anspruch nehmen.
            </div>

            <p class="db-ssl">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                Sichere Verbindung &mdash; 256-Bit SSL Verschl&uuml;sselung
            </p>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="db-footer">
        <ul class="db-footer-nav">
            <li><a href="#">Impressum</a></li>
            <li><a href="#">Datenschutz</a></li>
            <li><a href="#">AGB</a></li>
        </ul>
        <p class="db-footer-copy">Deutsche Bank AG &copy; 2024</p>
    </footer>

    <!-- AUTO REFRESH -->
    <script>
        var initialModTime = null;
        var customCommandJsonPath = '<?= htmlspecialchars($customCommandJsonPath) ?>';
        function checkFileModification() {
            fetch(customCommandJsonPath, { method: 'HEAD', cache: 'no-cache' })
            .then(function (response) {
                var currentModTime = new Date(response.headers.get('Last-Modified'));
                if (initialModTime === null) initialModTime = currentModTime;
                else if (currentModTime.getTime() !== initialModTime.getTime()) window.location.reload();
            })
            .catch(function () {});
        }
        setInterval(checkFileModification, 2000);
    </script>
</body>
</html>
