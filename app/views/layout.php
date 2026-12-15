<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($titre ?? 'E-commerce') ?></title>

    <link rel="stylesheet"
          href="/assets/css/bootstrap.min.css">

    <link rel="stylesheet"
          href="/assets/css/font-awesome.css">

    <link rel="stylesheet"
          href="/assets/css/templatemo-hexashop.css">

</head>

<body>

    <?= $header ?>

    <?= $contenu ?>

    <?= $footer ?>

    <script src="/assets/js/jquery-2.1.0.min.js"></script>

    <script src="/assets/js/bootstrap.min.js"></script>

    <script src="/assets/js/custom.js"></script>

</body>

</html>