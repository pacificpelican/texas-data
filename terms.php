<?php
require_once __DIR__ . '/includes/app.php';

$user = current_user();
?>
<!DOCTYPE html>
<html lang="en"<?= theme_attribute() ?>>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Terms of Use | Texas Data</title>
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
                    <h1>Terms of Use</h1>
                    <span class="meta-badge">Effective October 28, 2026</span>
                </div>

                <p class="legal-lead">These Terms of Use describe the ground rules for using Texas Data. Texas Data is designed to run on your own computer, but it may also be operated by an organization on a hosted server.</p>

                <h2>1. Using Texas Data</h2>
                <p>You may use Texas Data only in compliance with applicable law and these terms. You are responsible for the account credentials you create, the files and prompts you submit, and the people you authorize to access an installation.</p>

                <h2>2. Local and hosted installations</h2>
                <p>A default local installation stores application data in local JSON files and can send AI prompts to an Ollama service on the configured machine. In that setup, the person who controls the computer also controls access, backups, operating-system security, and deletion.</p>
                <p>A hosted or cloud installation can use MySQL, remote services, different authentication providers, or a differently configured AI endpoint. The operator of that installation is responsible for its infrastructure, access controls, notices, retention rules, backups, and legal compliance. These terms do not promise that every deployment has the same storage or privacy behavior.</p>

                <h2>3. Your content and AI output</h2>
                <p>You keep your rights in content you upload or provide, subject to the rights needed to operate the application. You must have permission to use that content and must not upload confidential or regulated information unless the installation and its operator are appropriate for it.</p>
                <p>AI responses may be incomplete, inaccurate, biased, or unsuitable for your purpose. Review outputs before relying on them. Texas Data is not a substitute for professional, legal, medical, financial, or other expert advice, and you remain responsible for decisions made using its output.</p>

                <h2>4. Prohibited use</h2>
                <p>Do not use Texas Data to violate the law, infringe another person's rights, distribute malware, attempt unauthorized access, interfere with another user's data, or evade authentication and storage controls. Do not use generated output to make high-impact decisions about people without appropriate human review and safeguards.</p>

                <h2>5. Availability and changes</h2>
                <p>Texas Data may be changed, interrupted, or discontinued. Local services such as PHP, MySQL, Ollama, file permissions, and network connections may fail independently of the application. We may update these terms as the project or deployment model changes; the effective date above identifies the current version.</p>

                <h2>6. Disclaimer and limitation</h2>
                <p>To the extent permitted by law, Texas Data is provided “as is” and without warranties of any kind. No promise is made that it will be secure, uninterrupted, error-free, or suitable for a particular purpose. To the extent permitted by law, the project authors and an installation operator are not liable for indirect, incidental, special, consequential, or data-loss damages arising from use of the application.</p>

                <h2>7. Contact and governing terms</h2>
                <p>For a hosted deployment, contact the organization that operates that deployment. For the project, see the contact information in the project documentation. If a provision of these terms is unenforceable, the remaining provisions remain in effect. Any governing law or dispute process should be supplied by the operator for a particular hosted service.</p>
            </article>

            <aside class="legal-sidebar">
                <h2>Legal</h2>
                <a class="legal-link active" href="terms.php">Terms of Use <span>&rarr;</span></a>
                <a class="legal-link" href="privacy.php">Privacy Policy <span>&rarr;</span></a>
                <p class="muted-note">This page is general project language, not legal advice. A hosted deployment should review and customize it with qualified counsel.</p>
            </aside>
        </section>
    </main>
</body>
</html>
