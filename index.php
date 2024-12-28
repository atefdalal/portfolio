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
        <!-- Section Profile -->
        <aside class="profile-section">
            <img src="assets/icons/profile-icon.png" alt="" class="profile-photo">
            <h2 id="atefdalal">Atef Dalal</h2>
            <p class="job-title">Étudiant en Cybersécurité, Informatique et Réseau</p>

            <div class="social-links">
                <a href="#"><img src="assets/icons/github-icon.png" alt="github"></a>
                <a href="#"><img src="assets/icons/linkedin-icon.png" alt="LinkedIn"></a>
            </div>

            <div class="contact-info">
                <div class="info-item">
                    <p class="label">Téléphone</p>
                    <div class="info-content">
                        <div class="icon">
                            <img src="assets/icons/github-icon.png" alt="Phone Icon">
                        </div>
                        <p>+33 07 68 08 02 03</p>
                    </div>
                </div>
                <hr>
                <div class="info-item">
                    <p class="label">Email</p>
                    <div class="info-content">
                        <div class="icon">
                            <img src="assets/icons/github-icon.png" alt="Email Icon">
                        </div>
                        <p>atef.dalal2005@mail.com</p>
                    </div>
                </div>
                <hr>
                <div class="info-item">
                    <p class="label">Location</p>
                    <div class="info-content">
                        <div class="icon">
                            <img src="assets/icons/github-icon.png" alt="Location Icon">
                        </div>
                        <p>Rosny-sous-bois, France</p>
                    </div>
                </div>
                <hr>
                <div class="info-item">
                    <p class="label">Anniversaire</p>
                    <div class="info-content">
                        <div class="icon">
                            <img src="assets/icons/github-icon.png" alt="Birthday Icon">
                        </div>
                        <p>1er Mai 2005</p>
                    </div>
                </div>
            </div>

            <button class="download-cv-button">Télécharger CV</button>
        </aside> <!-- Section Main Content -->

        <section class="main-section">
            <?php include 'routes.php'; ?>
        </section>

        <!-- Section Navigation -->
        <aside id="side-nav">
            <div class="nav-links">
                <a href="index.php?page=about">Profil</a>
                <a href="index.php?page=parcours">Parcours</a>
                <a href="index.php?page=projects">Projets</a>
                <a href="index.php?page=contact">Contact</a>
            </div>
        </aside>
    </main>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <!--<script src="https://cdn.rawgit.com/tengbao/vanta/master/dist/vanta.net.min.js"></script>-->
    <script src="assets/js/script.js"></script>
    <script src="assets/js/vanta.js"></script>
</body>

</html>