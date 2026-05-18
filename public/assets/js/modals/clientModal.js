// obsługa modali do tworzenia i edycji klienta

import modal from "./modalManager.js";

export function openCreateClientModal() {
    fetch(`/modal/create-client`)
        .then(res => res.text())
        .then(html => modal.open(html));
}

export function openEditClientModal(client_id) {
    fetch(`/modal/edit-client?id=${client_id}`)
        .then(res => res.text())
        .then(html => modal.open(html));
}