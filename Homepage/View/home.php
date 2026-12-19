<?php include "../../control/common/start_control.php"; ?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DengueCare - Home</title>
    <link rel="stylesheet" href="../../css/common.css?v=3">
    <link rel="stylesheet" href="../../css/forms.css?v=3">
    <link rel="stylesheet" href="../../css/layout.css?v=3">
    <link rel="stylesheet" href="../../css/homepage.css?v=3">
</head>

<body class="home">

    <div class="fixed-heading">
        <h1 class="brand">DengueCare</h1>
        <p class="subtitle">Dengue Awareness &amp; Care System</p>

        <nav class="navigation">
            <a href="../../Homepage/View/home.php">Home</a>
            <a href="#about">About Us</a>
            <a href="../../view/common/information.php">Dengue Information</a>
            <a href="#prevention">Prevention</a>
            <a href="#symptoms">Symptoms</a>
            <a href="../../view/common/risk.php">Risk Checker</a>
            <a href="../../view/common/reports.php">Area-wise Dengue Cases</a>
            <a href="../../view/common/doctors.php">Doctor Appointment</a>
            <?php if ($accountRole!="") { ?>
                <a href="../../view/<?php echo htmlspecialchars($accountRole); ?>/dashboard.php">Dashboard</a>
                <form novalidate class="home-logout" action="../../control/common/logout_control.php" method="post">
                    <input type="hidden" name="token" value="<?php echo $token; ?>">
                    <button>Log out</button>
                </form>
            <?php } else { ?>
                <a href="../../Login/View/login.php">Login</a>
                <a href="../../Register/View/home.php">Register</a>
            <?php } ?>
        </nav>
    </div>

    <main class="container">
    <center class="hero panel" id="about">
        <h1 id="main-title">Welcome to DengueCare</h1>
        <h2>Stay Informed. Stay Protected.</h2>

        <p>
            Learn how to prevent dengue, check symptoms and find a doctor. This university demo uses sample reports and appointments.
        </p>

        <p class="actions">
            <?php if ($accountRole!="") { ?>
            <a class="button" href="../../view/<?php echo htmlspecialchars($accountRole); ?>/dashboard.php">My dashboard</a>
            <a href="../../view/common/risk.php">Risk checker</a>
            <?php } else { ?>
            <a class="button" href="../../Register/View/home.php">Create an Account</a>
            <a href="../../Login/View/login.php">Login</a>
            <?php } ?>
        </p>

    </center>

    <center>
        <h1>Our Services</h1>
    </center>
    <div class="feature-grid services">

    <fieldset>
        <legend><a href="../../view/common/information.php">Dengue Information &amp; Prevention</a></legend>
        <p>Learn about dengue and how to prevent it.</p>
    </fieldset>

    <fieldset>
        <legend><a href="#symptoms">Symptoms &amp; Warning Signs</a></legend>
        <p>Learn about common symptoms and warning signs.</p>
    </fieldset>

    <fieldset>
        <legend><a href="../../view/common/risk.php">Risk Checker</a></legend>
        <p>Review basic risk factors and guidance.</p>
    </fieldset>

    <fieldset>
        <legend><a href="../../view/common/reports.php">Area-wise Dengue Cases</a></legend>
        <p>View area-wise dengue information.</p>
    </fieldset>

    <fieldset>
        <legend><a href="../../view/common/doctors.php">Doctor Appointment</a></legend>
        <p>Submit a request for a doctor consultation.</p>
    </fieldset>

    <fieldset>
        <legend><a href="../../Register/View/home.php">Registration Center</a></legend>
        <p>Choose your account type.</p>
    </fieldset>
    </div>
    <section class="prevention panel" id="prevention">
    <div><h2>How to Prevent Dengue</h2>

<ol>
    <li>Remove stagnant water from containers.</li>
    <li>Keep water-storage containers covered.</li>
    <li>Use mosquito nets and suitable repellents.</li>
    <li>Wear protective clothing when possible.</li>
    <li>Keep your surroundings clean.</li>
</ol></div>
    <img src="../images/dengue.jpg"
             alt="Dengue awareness"
             width="220">
    </section>
    <section id="symptoms" class="panel">
        <h2>Common dengue symptoms</h2>
        <p>Fever can occur with headache, pain behind the eyes, muscle or joint pain, nausea or a rash. Contact a healthcare professional if you feel unwell.</p>
        <a href="../../view/common/information.php">Read the dengue guide &rarr;</a>
    </section>

    <fieldset class="urgent">
        <legend>Important Health Notice</legend>

        <p>
            This website provides awareness and educational information.
            The risk checker is not a medical diagnosis.
            Get immediate medical care for warning signs such as abdominal pain, repeated vomiting or bleeding, even after a fever goes away.
        </p>
    </fieldset>

    </main>
    <center>
        <p>
            DengueCare | Dengue Awareness &amp; Care System | 2026<br>
            For health advice in Bangladesh, call <a href="https://16263.dghs.gov.bd/">Shastho Batayon (16263)</a>.
        </p>
    </center>

</body>
</html>
