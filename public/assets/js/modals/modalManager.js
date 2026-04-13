// klasa do zarządzania modalem

class ModalManager {
    constructor() {
        this.root = document.getElementById('modal-root');
    }

    open(html) {
        this.root.innerHTML = html;
        this.root.classList.add('open');
    }

    close() {
        this.root.innerHTML = '';
        this.root.classList.remove('open');
    }
}

export default new ModalManager();
