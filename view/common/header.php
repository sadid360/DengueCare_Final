<?php if (!isset($title,$section,$accountRole)) { http_response_code(404); exit(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($title); ?> | DengueCare</title>
    <link rel="stylesheet" href="../../css/common.css?v=3">
    <link rel="stylesheet" href="../../css/forms.css?v=3">
    <link rel="stylesheet" href="../../css/layout.css?v=3">
    <link rel="stylesheet" href="../../css/mystyle.css?v=3">
    <script src="../../js/myjs.js?v=2" defer></script>
    <script src="../../js/dashboard-validation.js" defer></script>
</head>
<body data-today="<?php echo $today; ?>">
<header class="fixed-heading">
    <a class="brand" href="../../Homepage/View/home.php">DengueCare</a>
    <nav class="navigation">
        <a href="../../Homepage/View/home.php">Home</a>
        <?php if ($accountRole!="") { ?>
            <a href="../<?php echo htmlspecialchars($accountRole); ?>/dashboard.php">Dashboard</a>
        <?php } ?>
        <a href="../common/information.php">Dengue guide</a>
        <a href="../common/reports.php">Area reports</a>
        <a href="../common/doctors.php">Doctors</a>
        <a href="../common/risk.php">Risk checker</a>
        <?php if ($accountRole!="") { ?>
            <form novalidate method="post" action="../../control/common/logout_control.php">
                <input type="hidden" name="token" value="<?php echo $token; ?>">
                <button>Log out</button>
            </form>
        <?php } else { ?>
            <a href="../../Login/View/login.php">Login</a>
            <a href="../../Register/View/home.php">Register</a>
        <?php } ?>
    </nav>
</header>
<main class="container">
    <p class="eyebrow"><?php echo htmlspecialchars($section); ?></p>
    <h1><?php echo htmlspecialchars($title); ?></h1>
    <?php if ($message!="") { ?>
        <p class="message" role="status"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>
