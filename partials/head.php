<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <meta property="og:image" content="assets/favicon.png">
    <meta name="description" content="<?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?>">
    <script src="assets/theme.js"></script>
    <link rel="stylesheet" href="css/jetons.css">
    <link rel="stylesheet" href="css/exemples.css">
    <link rel="stylesheet" href="css/theme.css">
    <link rel="stylesheet" href="assets/styles.css">
    <link rel="icon" type="image/png" href="assets/favicon.png">
    <?php if (isset($pageScript)): ?>
        <script defer src="<?= htmlspecialchars($pageScript, ENT_QUOTES, 'UTF-8') ?>"></script>
    <?php endif; ?>
</head>
