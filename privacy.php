<?php
require_once __DIR__ . '/includes/app.php';

$user = current_user();
?>
<!DOCTYPE html>
<html lang="en"<?= theme_attribute() ?>>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Privacy Policy | Texas Data</title>
    <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
    <main class="profile-page">
        <header class="topbar">
            <div class="brand">
                <a href="<?= $user ? 'profile.php' : 'index.php' ?>" class="brand-link" aria-label="Open Texas Data">
                    <div class="brand-mark"><svg viewBox="0 0 64 48" aria-hidden="true" focusable="false"><path d="M32 12 C25 12 20 10 15 7 C9 4 5 3 3 6 C1 9 5 13 11 15 C16 17 21 18 25 19 L25 23 C25 26 26 29 28 31 L26 44 L38 44 L36 31 C38 29 39 26 39 23 L39 19 C43 18 48 17 53 15 C59 13 63 9 61 6 C59 3 55 4 49 7 C44 10 39 12 32 12 Z"/></svg></div>
                </a>
                <span>Texas Data</span>
            </div>
            <div class="topbar-right">
                <div class="user-chip">
                    <?php if ($user): ?>
                        <span>Signed in as <?= htmlspecialchars((string) ($user['name'] ?? 'User'), ENT_QUOTES, 'UTF-8') ?></span>
                        <a href="profile.php">Profile</a>
                        <a href="settings.php">Settings</a>
                        <a href="logout.php">Log out</a>
                    <?php else: ?>
                        <a href="index.php">Sign in</a>
                        <a href="signup.php">Create account</a>
                    <?php endif; ?>
                </div>
            </div>
        </header>

        <section class="profile-panel legal-layout">
            <article class="legal-content">
                <div class="profile-header">
                    <h1>Privacy Policy</h1>
                    <span class="meta-badge">Effective October 28, 2026</span>
                </div>

                <p class="legal-lead">This policy explains what Texas Data can store and where that information may go. The answer depends on whether you run the application locally or use a hosted deployment.</p>

                <h2>1. Information the application may handle</h2>
                <ul>
                    <li><strong>Account information:</strong> name, email address, password credentials, and account timestamps. Optional Google sign-in may provide basic profile information returned by Google.</li>
                    <li><strong>Your content:</strong> uploaded files, prompts, AI responses, chat history, prediction history, and other content you choose to create.</li>
                    <li><strong>Settings and technical information:</strong> region labels, display preferences, configured service status, session information, and ordinary server logs created by the web server or PHP runtime.</li>
                </ul>

                <h2>2. Where data is stored</h2>
                <p>In the default local configuration, data is stored in the application's local <code>data</code> and <code>storage</code> directories. A configured MySQL or MariaDB connection can store account and application data in that database instead. A hosted operator may use additional storage, backups, monitoring, or security tools; check that operator's notices for details.</p>

                <h2>3. AI and third-party services</h2>
                <p>When enabled, AI features send prompts and relevant selected content to the configured LLM endpoint. The default configuration points to Ollama on <code>localhost</code>, so prompts normally remain on the same machine. If an operator configures a remote or cloud endpoint, that provider may receive the submitted content under its own terms and privacy policy.</p>
                <p>Google sign-in is optional and disabled unless configured. When enabled, authentication involves Google and is subject to Google's policies. The application does not promise that a third-party service will be available or that it will retain data for a particular period.</p>

                <h2>4. How information is used</h2>
                <p>Information is used to authenticate users, provide file and AI features, save settings and history, maintain the installation, diagnose failures, and protect the application. Texas Data is not designed to sell personal information or use uploaded content for advertising.</p>

                <h2>5. Sharing and access</h2>
                <p>In a local installation, anyone with access to the computer, its files, its database, or its configured services may be able to access stored data. In a hosted installation, the operator and its infrastructure providers may be able to access data as needed to run, secure, back up, or support the service. Account credentials should never be shared.</p>

                <h2>6. Retention and deletion</h2>
                <p>Data is retained according to the storage and backup practices of the installation. Profile controls can delete uploaded data, generated content, or an account where those controls are available. Deleting a record from the application may not immediately remove copies in backups, server logs, database replicas, or third-party services. A hosted operator should publish its own retention schedule and deletion process.</p>

                <h2>7. Security and your choices</h2>
                <p>Use strong, unique credentials and protect the machine or hosting account running Texas Data. No software or transmission method is completely secure. You can choose not to provide optional information, disable optional integrations, avoid uploading sensitive content, and ask the installation operator what data it holds about you.</p>

                <h2>8. Policy updates and contact</h2>
                <p>This policy may be updated when the application or its deployment changes. The effective date above identifies the current version. For questions, access requests, or deletion requests, contact the organization that operates your hosted deployment. For a local installation, contact the person who administers the machine.</p>
            </article>

            <aside class="legal-sidebar">
                <h2>Legal</h2>
                <a class="legal-link" href="terms.php">Terms of Use <span>&rarr;</span></a>
                <a class="legal-link active" href="privacy.php">Privacy Policy <span>&rarr;</span></a>
                <p class="muted-note">This page is general project language, not legal advice. A hosted deployment should review and customize it with qualified counsel.</p>
            </aside>
        </section>
    </main>
</body>
</html>
