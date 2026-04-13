import { openCreateVisitModal, openEditVisitModal } from "../modals/visitModal.js"

// funkcja inicjująca logikę wizyt
export default function visits_init() {
    // elementy z klasą add-visit otwierają modal do tworzenia wizyty
    document.querySelectorAll('.add-visit').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const clientId = btn.dataset.id ? parseInt(btn.dataset.id) : null;
            openCreateVisitModal(clientId);
        });
    });
    // elementy z klasą .calendar-list-item otwierają modal do edycji wizyty
    document.querySelectorAll('.calendar-list-item').forEach(item => {
        item.addEventListener('click', (e) => {
            console.log("clicked")
            if (e.target.closest('.visit-checkbox')) return;
            const visitId = item.dataset.id;
            openEditVisitModal(visitId);
        });
    });

    // funkcja obsługująca kliknięcie w checkbox na elemencie listy wizyt
    // w celu zaktualizowania statusu na 'zrealizowany'
    document.querySelectorAll('.visit-checkbox').forEach(checkbox => {
        checkbox.addEventListener('click', (e) => {
            e.stopPropagation();
            const visitId = checkbox.dataset.id;
            const isChecked = checkbox.checked;

            // zapytanie do serwera do zmiany statusu w bazie
            fetch('/calendar/update-status', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    id: visitId,
                    status: isChecked ? 'zrealizowana' : 'planowana'
                })
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const statusSpan = document.getElementById(`calendar-item-status-${visitId}`);
                        const purpose = document.getElementById(`calendar-item-purpose-${visitId}`)
                        statusSpan.textContent = isChecked ? 'zrealizowana' : 'planowana';
                        purpose.style.textDecoration = isChecked ? 'line-through' : 'none';
                    } else {
                        alert('Błąd aktualizacji statusu');
                        checkbox.checked = !isChecked;
                    }
                });
        });
    });
}
