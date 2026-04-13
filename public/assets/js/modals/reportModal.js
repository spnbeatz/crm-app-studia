// zarządza otwieraniem modalu do kreacji i edycji raportów

import modal from "./modalManager.js";

export function openEditReportModal(report_id) {
    fetch(`/modal/edit-report?id=${report_id}`)
        .then(res => res.text())
        .then(html => modal.open(html));
}

export function openCreateReportModal(visit_id = null) {
    fetch(`/modal/create-report?visit_id=${visit_id}`)
        .then(res => res.text())
        .then(html => modal.open(html));
}