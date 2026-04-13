// funkcja renderująca logikę i widok wykresów (charts.js)

export default function init_charts() {

    // wykres słupkowy ze statystykami ilości klientów według branż
    const industryStatsChart = document.getElementById('industry-stats-chart');

    if (industryStatsChart) {
        // zapytanie do serwera w celu zdobycia danych
        fetch('/statistics/get-industry-stats')
            .then(res => res.json())
            .then(data => {
                // utworzenie wykresu
                new Chart(industryStatsChart, {
                    type: 'bar',
                    data: {
                        // nagłówki
                        labels: data.map(row => row.industry),
                        datasets: [
                            {
                                // style i dane
                                label: 'Clients by Industry',
                                data: data.map(row => row.total_clients),
                                borderWidth: 1,
                                borderColor: '#494949ff',
                                borderRadius: 5,
                                barThickness: 30
                            }
                        ]
                    },
                    // dodatkowe opcje
                    options: {
                        responsive: true,
                        indexAxis: 'y',
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            x: { grid: { display: false } },
                            y: {
                                grid: {
                                    color: 'rgba(0,0,0,0.05)',
                                    drawBorder: false
                                }
                            }
                        }
                    }
                });
            })
            .catch(err => console.error('Chart error:', err));
    }

    // wykres przedstawiający ranking klientów według sprzedaży
    const topClientsChart = document.getElementById("top-clients-chart");

    if (topClientsChart) {
        // zapytanie do serwera po dane
        fetch('/statistics/top-clients')
            .then(res => res.json())
            .then(data => {
                // utworzenie wykresu
                new Chart(topClientsChart, {
                    type: 'bar',
                    data: {
                        // nagłówki
                        labels: data.map(c => c.company_name),
                        datasets: [
                            {
                                // dane i style
                                label: 'Wartość zamówień',
                                data: data.map(c => c.total_order_value),
                                borderWidth: 1,
                                borderColor: '#494949ff',
                                barThickness: 45,
                                borderRadius: 5
                            },
                        ]
                    },
                    // dodatkowe opcje
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        indexAxis: 'x',
                        scales: {
                            x: {

                            },
                            y: {
                                ticks: {
                                    autoSkip: false,
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function (value) {
                                            return value + ' zł';
                                        }
                                    }
                                }
                            }
                        },

                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => `Zamówienia: ${ctx.raw} zł`
                                }
                            }
                        }
                    }
                });
            })
    }

    // wykres liniowy z miesięczną aktywnością klientów
    const monthlyActivityChart = document.getElementById('monthly-activity');

    if (monthlyActivityChart) {
        // zapytanie po dane
        fetch('/statistics/monthly-activity')
            .then(res => res.json())
            .then(data => {
                // utworzenie wykresu
                new Chart(monthlyActivityChart, {
                    type: 'line',
                    data: {
                        // nagłówki
                        labels: data.map(row => row.month_label),
                        // dane i style
                        datasets: [
                            {
                                type: 'line',
                                fill: true,
                                label: 'Visits Count',
                                data: data.map(row => row.visits_count),
                                borderColor: '#12a51aff',
                                backgroundColor: '#1ee628a2',
                                tension: 0.1,
                                pointBackgroundColor: '#242424ff',
                                pointRadius: 0
                            },
                            {
                                type: 'line',
                                fill: true,
                                label: 'Orders Count',
                                data: data.map(row => row.orders_count),
                                borderColor: '#d18812ff',
                                backgroundColor: '#fdbc53a2',
                                tension: 0.1,
                                pointBackgroundColor: '#332e25ff',
                                pointRadius: 0
                            }
                        ]
                    },
                    // dodatkowe opcje
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {

                            legend: {
                                position: 'bottom',
                                labels: {
                                    font: {
                                        size: 12,
                                    },
                                    boxWidth: 15,
                                    boxHeight: 2,

                                }
                            },
                            tooltip: {
                                mode: 'index',
                                intersect: false
                            }
                        },

                        scales: {

                            x: {
                                ticks: {
                                    color: '#555'
                                },
                                grid: {
                                    color: '#eee'
                                }
                            },
                            y: {
                                ticks: {
                                    color: '#555'
                                },
                                grid: {
                                    color: '#eee'
                                }
                            }
                        }
                    },

                });
            })
    }


}
