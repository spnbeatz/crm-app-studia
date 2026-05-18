
import { initComponents } from "./components/index.js";
import Calendar from "./components/Calendar.js";


function initAPP() {
    console.log('APP JS LOADED');
    // inicjuje wszystkie komponenty
    initComponents();

    // obsługa kalendarza
    const calendarEl = document.getElementById("calendar");
    const monthYearEl = document.getElementById("month-year");
    const prevBtn = document.getElementById("prev");
    const nextBtn = document.getElementById("next");

    if (calendarEl && monthYearEl && prevBtn && nextBtn) {
        const cal = new Calendar("calendar", "month-year");
        cal.render();
        // kliknięcia w przód i wstecz w wyborze miesiąca na kalendarzu
        prevBtn.addEventListener("click", () => cal.prevMonth());
        nextBtn.addEventListener("click", () => cal.nextMonth());
    } else {
        console.warn("Nie znaleziono elementów kalendarza w DOM");
    }
    // elementy z ustawionym atrybutem data-close zamykają modal po kliknięciu
    document.addEventListener('click', (e) => {
        if (e.target.dataset.close !== undefined) {
            import('./modals/modalManager.js')
                .then(m => m.default.close());
        }
    });
}

initAPP();




