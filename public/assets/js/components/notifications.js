export const notifications_init = () => {
    const notificationBtn = document.getElementById('notification-btn');
    const notificationDropdown = document.getElementById('notification-dropdown');

    notificationBtn.addEventListener('click', (e) => {
        e.stopPropagation(); // zatrzymujemy propagację do document
        const isOpen = notificationDropdown.style.display === 'flex';
        notificationDropdown.style.display = isOpen ? 'none' : 'flex';
    });

    // kliknięcie w dropdown nie zamyka go
    notificationDropdown.addEventListener('click', (e) => {
        e.stopPropagation();
    });

    // kliknięcie poza dropdown i przycisk zamyka dropdown
    document.addEventListener('click', (e) => {
        if (!notificationDropdown.contains(e.target) && !notificationBtn.contains(e.target)) {
            notificationDropdown.style.display = 'none';
        }
    });

    document.addEventListener('click', (e) => {
        if (e.target.dataset.closeNotify !== undefined) {
            document.querySelector('.notification')?.remove();
        }
    })
}