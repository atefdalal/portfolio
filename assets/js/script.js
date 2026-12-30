function openProject(detailId) {
    const overlay = document.getElementById('project-modal-overlay');
    document.querySelectorAll('.project-detail').forEach(el => el.style.display = 'none');
    const target = document.getElementById(detailId);
    if (target && overlay) {
        target.style.display = 'block';
        overlay.classList.add('active');
        overlay.querySelector('.modal-card').scrollTop = 0;
    }
}

function closeProject() {
    const overlay = document.getElementById('project-modal-overlay');
    if (overlay) overlay.classList.remove('active');
        document.querySelectorAll('.project-detail').forEach(el => el.style.display = 'none');
}

function handleOverlayClick(event) {
    if (event.target.id === 'project-modal-overlay') {
        closeProject();
    }
}

function openLightbox(imgElement) {
    const lightbox = document.getElementById('image-lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCaption = document.getElementById('lightbox-caption');
    const figcaption = imgElement.closest('figure')?.querySelector('figcaption');

    if (lightbox && lightboxImg) {
        lightboxImg.src = imgElement.src;
        lightboxImg.alt = imgElement.alt;
        lightboxCaption.textContent = figcaption ? figcaption.textContent : imgElement.alt;
        lightbox.classList.add('active');
    }
}

function closeLightbox() {
    const lightbox = document.getElementById('image-lightbox');
    if (lightbox) lightbox.classList.remove('active');
}

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        const lightbox = document.getElementById('image-lightbox');
        if (lightbox && lightbox.classList.contains('active')) {
            closeLightbox();
        } else {
            closeProject();
        }
    }
});
