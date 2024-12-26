<section>
    <h2>A Propos</h2>
    <p>
        Je suis un étudiant en BTS Cybersécurité et Réseaux passionné par la sécurité informatique et le développement web.
        Avec plus de 30 semaines de stage et 4 expériences concrètes dans des environnements professionnels,
        je cherche à approfondir mes compétences et contribuer à des projets techniques innovants.
    </p>

    <h2>Mes Projets</h2>

    <div class="cards-container">
        <div class="menu-card">
            <img src="assets/images/test.png" alt="Projet 1" class="card-image">
            <div class="card-content">
                <h3>Contrôle de Drone</h3>
                <p>Développement d'une interface web pour piloter des drones à distance.</p>
                <a href="#" class="view-all">En savoir plus ➜</a>
            </div>
        </div>

        <div class="menu-card">
            <img src="assets/images/test.png" alt="Projet 2" class="card-image">
            <div class="card-content">
                <h3>Analyse de Sécurité</h3>
                <p>Audit de sécurité et mise en œuvre de stratégies pour sécuriser les systèmes.</p>
                <a href="#" class="view-all">En savoir plus ➜</a>
            </div>
        </div>
    </div>

    <style>
        section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 5px;
            padding-top: -10px;
            font-family: Arial, sans-serif;
        }

        .menu-card img {
            padding: 5px;
            border-radius: 10px;
        }

        .cards-container {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .menu-card {
            flex: 1 1 calc(50% - 20px);
            /* 50% width with a gap */
            max-width: 500px;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            background-color: #fff;
            display: flex;
            flex-direction: column;
            text-align: center;
        }

        .card-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .card-content {
            padding: 20px;
        }

        .card-content h3 {
            font-size: 20px;
            color: #333;
            margin-bottom: 10px;
        }

        .card-content p {
            font-size: 14px;
            color: #666;
            margin-bottom: 20px;
        }

        .view-all {
            font-size: 14px;
            color: #4caf50;
            text-decoration: none;
            font-weight: bold;
        }

        .view-all:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .menu-card {
                flex: 1 1 100%;
                /* Full width on smaller screens */
            }
        }
    </style>
</section>