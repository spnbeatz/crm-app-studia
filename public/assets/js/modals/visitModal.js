// otwiera modal do tworzenia i edycji wizyt

import modal from './modalManager.js';

export function openEditVisitModal(visitId) {
    fetch(`/modal/edit-visit?id=${visitId}`)
        .then(res => res.text())
        .then(html => modal.open(html));
}

export function openCreateVisitModal(client_id = null) {
    console.log("open vbisit")
    fetch(`/modal/create-visit?client_id=${client_id}`)
        .then(res => res.text())
        .then(html => modal.open(html));
}
