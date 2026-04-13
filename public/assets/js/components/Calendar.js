import visits_init from "./visits.js";

// komponent renderujący logikę i widok kalendarza na stronie
export default class Calendar {
    constructor(calendarId, monthYearId) {
        this.calendar = document.getElementById(calendarId);
        this.title = document.getElementById(monthYearId);
        this.currentMonth = new Date().getMonth();
        this.currentYear = new Date().getFullYear();
        this.focused = null; // wybrany dzień
    }
    // funkcja formatująca datę na format RRRR-MM-DD
    formatDate(date) {
        const y = date.getFullYear();
        const m = String(date.getMonth() + 1).padStart(2, "0");
        const d = String(date.getDate()).padStart(2, "0");
        return `${y}-${m}-${d}`;
    }
    // główna funkcja renderująca
    async render() {
        // czyści kontener przed ponownym uruchomieniem funkcji renderującej z nowymi parametrami
        this.calendar.innerHTML = "";

        // lista nazw miesiąców
        const monthNames = [
            "Styczeń", "Luty", "Marzec", "Kwiecień", "Maj", "Czerwiec",
            "Lipiec", "Sierpień", "Wrzesień", "Październik", "Listopad", "Grudzień"
        ];

        // lista nazw dni
        const daysOfWeek = ["Pn", "Wt", "Śr", "Cz", "Pt", "Sb", "Nd"];

        // tytuł przedstawiający wybrany miesiąc i rok
        this.title.textContent = `${monthNames[this.currentMonth]} ${this.currentYear}`;

        // dni tygodnia
        daysOfWeek.forEach(day => {
            const el = document.createElement("div");
            el.classList.add("weekday");
            el.textContent = day;
            this.calendar.appendChild(el);
        });

        // pierwszy dzień miesiąca (1-7, poniedziałek = 1)
        let firstDay = new Date(this.currentYear, this.currentMonth, 1).getDay();
        if (firstDay === 0) firstDay = 7;

        // puste komórki przed pierwszym dniem
        for (let i = 1; i < firstDay; i++) {
            const empty = document.createElement("div");
            empty.classList.add("empty");
            this.calendar.appendChild(empty);
        }

        // pobiera wizyty dla bieżącego miesiąca przed generowaniem dni
        await this.fetchVisitsForMonth(this.currentYear, this.currentMonth);

        // dni wybranego miesiąca
        const daysInMonth = new Date(this.currentYear, this.currentMonth + 1, 0).getDate();
        // dzisiejsza data w formacie RRRR-MM-DD
        const todayStr = this.formatDate(new Date());


        for (let d = 1; d <= daysInMonth; d++) {
            // tworzy nowy element i dodaje mu klasę dnia - przedstawia kafelek z dniem
            const dayEl = document.createElement("div");
            dayEl.classList.add("day");
            dayEl.textContent = d; // numer dnia przypisany jako tekst do elementu

            // data w formacie RRRR-MM-DD - w przypadku np 1 stycznia dodaje 0 do 1 (2026-01-01)
            const dateString = `${this.currentYear}-${String(this.currentMonth + 1).padStart(2, "0")}-${String(d).padStart(2, "0")}`;
            // ustawia datę do elementu do atrybutu data-date
            dayEl.dataset.date = dateString;

            // podświetlenie dzisiejszego dnia
            if (dateString === todayStr) dayEl.classList.add("today");
            // podświetlenie klikniętego dnia
            if (dateString === this.focused) dayEl.classList.add("focused");

            // dodanie znacznika jeśli są wizyty
            const dayVisits = this.visits?.filter(v => v.visit_date.startsWith(dateString)) || [];
            if (dayVisits.length > 0) {
                const dot = document.createElement("span");
                dot.classList.add("visit-dot");

                // kolor zależny od statusu pierwszej wizyty w dniu
                const status = dayVisits[0].status;
                if (status === 'planowana') dot.style.backgroundColor = 'orange';
                else if (status === 'zrealizowana') dot.style.backgroundColor = 'green';
                else if (status === 'anulowana') dot.style.backgroundColor = 'red';

                dayEl.appendChild(dot);
            }



            // kliknięcie w dzień
            dayEl.addEventListener("click", () => {
                this.focused = dateString;
                this.render(); // odświeżenie stylu
                this.loadVisits(dateString); // pobranie wizyt do listy
            });

            this.calendar.appendChild(dayEl);
        }
    }

    // funkcja pobierająca wizyty w aktualnie wybranym miesiącu
    // w celu wyświetlenia znaczników
    async fetchVisitsForMonth(year, month) {
        const dateFrom = `${year}-${String(month + 1).padStart(2, "0")}-01`;
        const dateTo = `${year}-${String(month + 1).padStart(2, "0")}-${new Date(year, month + 1, 0).getDate()}`;
        const res = await fetch(`/calendar/fetch-month?date_from=${dateFrom}&date_to=${dateTo}`);
        const data = await res.json();
        this.visits = data.visits || [];
    }

    // funkcja pobierająca wizyty w wybranym dniu w celu wyświetlenia ich na liście
    async loadVisits(date) {
        try {
            const res = await fetch(`/calendar/fetch-day?date=${date}`);
            const data = await res.json();

            const container = document.getElementById("incoming-visits");
            container.innerHTML = ""; // czyści starą listę

            // jeśli nie ma wizyt wyświetla informację o ich braku w danym dniu
            if (!data.success || data.visits.length === 0) {
                container.innerHTML = "<p class='empty-visits-info'>Brak wizyt w tym dniu.</p>";
                return;
            }

            // tworzy elementy listy i renderuje je
            data.visits.forEach(v => {
                const article = document.createElement("article");
                article.classList.add("calendar-list-item");
                article.id = `calendar-list-item-${v.id}`;
                article.dataset.id = v.id;

                article.innerHTML = `
                <header class="calendar-list-item-header">
                    <h3 class="item-header" 
                        style="text-decoration: ${v.status === 'zrealizowana' ? 'line-through' : 'none'}">
                        ${v.purpose}
                    </h3>
                    <p>${v.company_name}</p>
                    <p class="item-meta">
                        <time class="item-date" datetime="${v.visit_date}">
                            ${new Date(v.visit_date).toLocaleString('pl-PL', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                })}
                        </time>
                        <span class="item-status" id="calendar-item-status-${v.id}">
                            ${v.status}
                        </span>
                    </p>
                </header>
                <div class="calendar-list-item-actions">
                    <label>
                        <input type="checkbox" class="visit-checkbox" data-id="${v.id}" 
                        ${v.status === 'zrealizowana' ? 'checked' : ''}>
                    </label>
                </div>
            `;
                container.appendChild(article);
            });
            visits_init();

        } catch (err) {
            console.error("Błąd pobierania wizyt:", err);
        }
    }


    // obsługa przycisków miesiąca
    async prevMonth() {
        this.currentMonth--;
        if (this.currentMonth < 0) {
            this.currentMonth = 11;
            this.currentYear--;
        }
        await this.render();
    }

    async nextMonth() {
        this.currentMonth++;
        if (this.currentMonth > 11) {
            this.currentMonth = 0;
            this.currentYear++;
        }
        await this.render();
    }
}
