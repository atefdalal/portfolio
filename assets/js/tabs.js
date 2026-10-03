document.addEventListener('DOMContentLoaded', () => {
    const links = document.querySelectorAll('.nav-links a');
    const tabs = document.querySelectorAll('.tab-content');

    links.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const targetId = link.getAttribute('data-target');

            // Masque tous les onglets
            tabs.forEach(tab => tab.style.display = 'none');
            // Affiche l'onglet ciblé
            document.getElementById(targetId).style.display = 'block';

            // Met à jour la classe "active" sur le menu
            links.forEach(l => l.classList.remove('active'));
            link.classList.add('active');
        });
    });
});

// Affiche le détail d'un projet et masque la grille
window.openProject = function(projectId) {
    document.getElementById('projects-grid').style.display = 'none';
    document.getElementById(projectId).style.display = 'block';
    
    // Remonte la barre de scroll tout en haut du bloc central
    document.querySelector('.main-section').scrollTop = 0;
};

// Masque le détail et réaffiche la grille
window.closeProject = function(projectId) {
    document.getElementById(projectId).style.display = 'none';
    document.getElementById('projects-grid').style.display = 'block';
};

document.addEventListener('DOMContentLoaded', () => {
    const links = document.querySelectorAll('.nav-links a');
    const tabs = document.querySelectorAll('.tab-content');

    links.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const targetId = link.getAttribute('data-target');

            // 1. Masque tous les onglets
            tabs.forEach(tab => tab.style.display = 'none');
            // 2. Affiche l'onglet ciblé
            document.getElementById(targetId).style.display = 'block';

            // 3. Met à jour la classe "active" sur le menu
            links.forEach(l => l.classList.remove('active'));
            link.classList.add('active');

            // NOUVEAU : Fait glisser la page doucement vers la section centrale
            // Uniquement si on est sur un petit écran (téléphone/tablette)
            if (window.innerWidth <= 992) {
                document.querySelector('.main-section').scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'start' 
                });
            }
        });
    });
});