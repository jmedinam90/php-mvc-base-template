document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendarUai');

    if (!calendarEl) return;

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        height: 'auto',

        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },

        buttonText: {
            today: 'Hoy',
            month: 'Mes',
            week: 'Semana',
            day: 'Día'
        },

        events: [
            {
                title: 'Audiencia',
                start: '2026-05-05',
                backgroundColor: '#0b3b75'
            },
            {
                title: 'Revisión',
                start: '2026-05-10',
                backgroundColor: '#168a73'
            },
            {
                title: 'Vencimiento',
                start: '2026-05-15',
                backgroundColor: '#dc3545'
            }
        ]
    });

    calendar.render();
});
