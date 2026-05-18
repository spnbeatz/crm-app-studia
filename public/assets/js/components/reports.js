import { openEditReportModal, openCreateReportModal } from "../modals/reportModal.js";

// funkcja inicjująca logikę związaną z raportami
export default function reports_init() {
    // elementy z klasą add-report po kliknięciu otwierają modal do tworzenia raportu
    document.querySelectorAll(".add-report").forEach(btn => {
        btn.addEventListener("click", (e) => {
            e.preventDefault();
            openCreateReportModal();
        });
    });
    // elementy z klasą report otwierają modal to edycji raportu
    document.querySelectorAll('.report').forEach(item => {
        item.addEventListener('click', (e) => {
            const reportId = item.dataset.id;
            openEditReportModal(reportId);
        })
    })
    // elementy z klasą report-item otwierają modal do edycji raportu
    document.querySelectorAll('.report-item').forEach(item => {
        item.addEventListener('click', (e) => {
            const reportId = item.dataset.id;
            openEditReportModal(reportId);
        })
    })
}