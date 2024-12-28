<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portfolio</title>
    <link rel="stylesheet" href="assets/css/animated-background.css">
    <link rel="stylesheet" href="assets/css/about.css">
    <link rel="stylesheet" href="assets/css/parcours.css">
    <link rel="stylesheet" href="assets/css/contact.css">
    <link rel="stylesheet" href="assets/css/nav-section.css">
    <link rel="stylesheet" href="assets/css/profile-section.css">
    <link rel="stylesheet" href="assets/css/global-styles.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="assets/css/projects.css">
</head>

<body>
    <div id="vanta-bg"></div>

    <main class="main-container">
        <!-- Profile Section (allways visible) -->
        <?php include 'profile.php'; ?>
        <!-- Section Main Content -->
        <section class="main-section">
            <?php include 'routes.php'; ?>
        </section>

        <aside id="side-nav">
            <div class="nav-links">
                <a href="index.php?page=about">
                    <img src="assets/icons/user-icon.png" alt="Profil Icon">
                    <span>Profil</span>
                </a>
                <a href="index.php?page=parcours">
                    <img src="assets/icons/education-icon.png" alt="Parcours Icon">
                    <span>Parcours</span>
                </a>
                <a href="index.php?page=projects">
                    <img src="assets/icons/projects-icon.png" alt="Projets Icon">
                    <span>Projets</span>
                </a>
                <a href="index.php?page=contact">
                    <img src="assets/icons/contact-icon.png" alt="Contact Icon">
                    <span>Contact</span>
                </a>
            </div>
        </aside>
    </main>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="assets/js/script.js"></script>
    <script src="assets/js/vanta.js"></script>
</body>

</html>