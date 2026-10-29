<?php
require_once __DIR__ . '/includes/app.php';
require_login();

$user = current_user();
$userSettings = get_user_settings($user);
$regionSettings = $userSettings['regions'];
$theme = $userSettings['display']['theme'];
$llmConfig = get_llm_config();
$storageStatus = get_storage_mode_status();
$uploadsStatus = get_uploads_dir_status();
$errors = [];
$saved = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedRegions = $_POST['regions'] ?? [];
    $regionsInput = [];
    foreach (array_keys(default_region_settings()) as $key) {
        $entry = isset($postedRegions[$key]) && is_array($postedRegions[$key]) ? $postedRegions[$key] : [];
        $regionsInput[$key] = [
            'label' => (string) ($entry['label'] ?? ''),
            'default_query' => (string) ($entry['default_query'] ?? ''),
        ];
    }

    $input = [
        'regions' => $regionsInput,
        'display' => [
            'theme' => (string) ($_POST['theme'] ?? 'light'),
        ],
    ];

    if (save_user_settings($input, $user)) {
        $saved = true;
        $userSettings = get_user_settings($user);
        $regionSettings = $userSettings['regions'];
        $theme = $userSettings['display']['theme'];
    } else {
        $errors[] = 'Settings could not be saved. Check write permissions for the data folder.';
    }
}
?>
<!DOCTYPE html>
<html lang="en"<?= theme_attribute($user) ?>>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Texas Settings</title>
    <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
    <main class="profile-page">
        <header class="topbar">
            <div class="brand">
                <a href="profile.php" class="brand-link" aria-label="Open your profile">
                    <div class="brand-mark"><svg viewBox="0 0 64 48" aria-hidden="true" focusable="false"><path d="M32 12 C25 12 20 10 15 7 C9 4 5 3 3 6 C1 9 5 13 11 15 C16 17 21 18 25 19 L25 23 C25 26 26 29 28 31 L26 44 L38 44 L36 31 C38 29 39 26 39 23 L39 19 C43 18 48 17 53 15 C59 13 63 9 61 6 C59 3 55 4 49 7 C44 10 39 12 32 12 Z"/></svg></div>
                </a>
                <span>Texas Data</span>
            </div>

            <div class="topbar-right">
                <div class="user-chip">
                    <span>Signed in as <?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></span>
                    <a href="profile.php">Profile</a>
                    <a href="dashboard.php">Back to map</a>
                    <a href="vault.php">Vault</a>
                    <a href="assistant.php">AI Assistant</a>
                    <a href="llm.php">LLM Chat</a>
                    <a href="shakespeare.php">Shake-speare</a>
                    <a href="logout.php">Log out</a>
                </div>

                <div class="debug-shell">
                    <button type="button" class="debug-toggle" aria-controls="settings-debug-panel" aria-expanded="false">🪲</button>
                    <div id="settings-debug-panel" class="debug-panel" aria-live="polite" hidden>
                        <div class="debug-row">
                            <span class="debug-label">Data:</span>
                            <span class="debug-pill <?= $storageStatus['status'] === 'active' ? 'good' : ($storageStatus['status'] === 'fallback' ? 'warn' : 'info') ?>"><?= htmlspecialchars($storageStatus['mode'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <div class="debug-row">
                            <span class="debug-label">Uploads:</span>
                            <span class="debug-pill <?= $uploadsStatus['status'] === 'ready' ? 'good' : ($uploadsStatus['status'] === 'blocked' ? 'warn' : 'info') ?>"><?= htmlspecialchars($uploadsStatus['status'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <button type="button" class="hard-refresh" onclick="window.location.href = window.location.pathname + '?refresh=' + Date.now();">Hard refresh</button>
                    </div>
                </div>
            </div>
        </header>

        <section class="profile-panel">
            <div class="profile-header">
                <h1>Settings</h1>
            </div>

            <p class="muted-note">The Texas region names below are just examples — rename them to anything that fits your project (e.g. neighborhoods, clients, topics). The default query is pre-filled in the AI Assistant whenever that region is selected.</p>

            <?php foreach ($errors as $error): ?>
                <div class="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endforeach; ?>

            <?php if ($saved): ?>
                <div class="alert success">Settings saved.</div>
            <?php endif; ?>

            <div class="settings-columns">
                <div>
                    <form method="post" class="form-stack" style="margin-top: 0;">
                        <h2 style="margin: 0;">Display settings</h2>
                        <div class="profile-card">
                            <label style="display: flex; align-items: center; gap: 10px;">
                                <input type="radio" name="theme" value="light" <?= $theme === 'light' ? 'checked' : '' ?> />
                                Light mode (default)
                            </label>
                            <label style="display: flex; align-items: center; gap: 10px;">
                                <input type="radio" name="theme" value="dark" <?= $theme === 'dark' ? 'checked' : '' ?> />
                                Dark mode
                            </label>
                        </div>

                        <h2 style="margin: 10px 0 0;">Texas settings</h2>
                        <?php foreach ($regionSettings as $key => $setting): ?>
                            <div class="profile-card">
                                <h3 style="margin-top: 0;"><?= htmlspecialchars($setting['label'], ENT_QUOTES, 'UTF-8') ?> <span class="file-tag"><?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?></span></h3>

                                <label>
                                    Region name
                                    <input type="text" name="regions[<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>][label]" value="<?= htmlspecialchars($setting['label'], ENT_QUOTES, 'UTF-8') ?>" required />
                                </label>

                                <label>
                                    Default query
                                    <textarea name="regions[<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>][default_query]" placeholder="Example: Summarize the most important themes across these documents."><?= htmlspecialchars($setting['default_query'], ENT_QUOTES, 'UTF-8') ?></textarea>
                                </label>
                            </div>
                        <?php endforeach; ?>

                        <button type="submit" class="primary">Save settings</button>
                    </form>
                </div>

                <div>
                    <h2 style="margin: 0 0 14px;">LLM info</h2>
                    <div class="profile-card">
                        <div class="profile-meta">
                            <div class="profile-row">
                                <span>Model</span>
                                <strong><?= htmlspecialchars((string) $llmConfig['model'], ENT_QUOTES, 'UTF-8') ?></strong>
                            </div>
                            <div class="profile-row">
                                <span>Provider</span>
                                <strong><?= htmlspecialchars(ucfirst((string) $llmConfig['provider']), ENT_QUOTES, 'UTF-8') ?></strong>
                            </div>
                            <div class="profile-row">
                                <span>Endpoint</span>
                                <strong><?= htmlspecialchars((string) $llmConfig['api_url'], ENT_QUOTES, 'UTF-8') ?></strong>
                            </div>
                            <div class="profile-row">
                                <span>Default temperature</span>
                                <strong><?= htmlspecialchars((string) $llmConfig['temperature'], ENT_QUOTES, 'UTF-8') ?></strong>
                            </div>
                            <div class="profile-row">
                                <span>Status</span>
                                <strong><?= $llmConfig['enabled'] ? 'Enabled' : 'Disabled in config.php' ?></strong>
                            </div>
                        </div>
                    </div>

                    <div class="profile-card" style="margin-top: 12px;">
                        <h3 style="margin-top: 0;">About the Ollama dependency</h3>
                        <p style="color: var(--muted); line-height: 1.65; margin: 0;">
                            The AI Assistant, LLM Chat, and Shake-speare Prediction Machine all send prompts to a local
                            <a href="https://ollama.com" target="_blank" rel="noopener">Ollama</a> server. The model runs entirely
                            on your own machine &mdash; no API keys, no cloud calls, and your prompts never leave the box. To change
                            the model, pull a new one with <code>ollama pull &lt;model&gt;</code> and update the <code>llm</code> section of
                            <code>config.php</code>.
                        </p>
                    </div>

                    <div class="profile-card legal-widget" style="margin-top: 12px;">
                        <h3 style="margin-top: 0;">Terms &amp; privacy</h3>
                        <p class="muted-note">Learn how Texas Data handles local installations and hosted deployments.</p>
                        <div class="legal-widget-links">
                            <a class="legal-link" href="terms.php">Terms of Use <span>&rarr;</span></a>
                            <a class="legal-link" href="privacy.php">Privacy Policy <span>&rarr;</span></a>
                        </div>
                    </div>
                </div>
            </div>

            <footer class="site-credit">Texas Data by Daniel McKeown <a href="https://altaredwood.work">https://altaredwood.work</a></footer>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.debug-toggle').forEach(function (button) {
                var panel = document.getElementById(button.getAttribute('aria-controls'));
                if (!panel) {
                    return;
                }

                button.addEventListener('click', function () {
                    var isOpen = !panel.hidden;
                    panel.hidden = isOpen;
                    button.setAttribute('aria-expanded', String(!isOpen));
                    button.classList.toggle('is-open', !isOpen);
                });
            });
        });
    </script>
</body>
</html>
