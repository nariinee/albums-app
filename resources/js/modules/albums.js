// Модуль для работы с альбомами
export default function initAlbums() {
    console.log('Albums module loaded');
    
    // логика для альбомов
    const albumCards = document.querySelectorAll('.album-card');
    
    albumCards.forEach(card => {
        card.addEventListener('click', function() {
            console.log('Album clicked:', this.dataset.albumId);
        });
    });
}