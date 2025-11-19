const modal = {
    el: null,
    init() {
        this.el = document.getElementById('appointment-modal');
        if (!this.el) return;

        document.querySelectorAll('[data-open-modal]').forEach((trigger) => {
            trigger.addEventListener('click', () => this.open());
        });

        this.el.querySelectorAll('[data-close-modal]').forEach((btn) =>
            btn.addEventListener('click', () => this.close())
        );

        this.el.addEventListener('click', (event) => {
            if (event.target === this.el) {
                this.close();
            }
        });
    },
    open() {
        this.el?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        const startInput = document.getElementById('start_at');
        if (startInput && !startInput.value) {
            const start = new Date();
            start.setMinutes(start.getMinutes() - start.getTimezoneOffset());
            startInput.value = start.toISOString().slice(0, 16);
            const endInput = document.getElementById('end_at');
            if (endInput) {
                const end = new Date(start.getTime() + 60 * 60 * 1000);
                end.setMinutes(end.getMinutes() - end.getTimezoneOffset());
                endInput.value = end.toISOString().slice(0, 16);
            }
        }
    },
    close() {
        this.el?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    },
};

function initCalendar() {
    const calendarEl = document.getElementById('calendar');
    if (!calendarEl) return;

    const dataset = calendarEl.dataset;
    const initialEvents = dataset.appointments ? JSON.parse(dataset.appointments) : [];

    const hydrate = () => {
        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            height: 650,
            themeSystem: 'standard',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay',
            },
            events: function (fetchInfo, successCallback, failureCallback) {
                const url = dataset.feed;
                if (!url) {
                    successCallback(initialEvents);
                    return;
                }

                const params = new URLSearchParams({
                    feed: '1',
                    start: fetchInfo.startStr,
                    end: fetchInfo.endStr,
                });

                fetch(`${url}&${params.toString()}`)
                    .then((response) => response.json())
                    .then((data) => successCallback(formatEvents(data)))
                    .catch((error) => {
                        console.error('Unable to load events', error);
                        failureCallback(error);
                    });
            },
            eventClick(info) {
                const note = info.event.extendedProps.notes;
                if (note) {
                    alert(`${info.event.title}\n\nNotes: ${note}`);
                }
            },
        });

        calendar.addEventSource(formatEvents(initialEvents));
        calendar.render();
    };

    waitForFullCalendar(hydrate);
}

function waitForFullCalendar(callback, attempts = 0) {
    if (window.FullCalendar && typeof window.FullCalendar.Calendar === 'function') {
        callback();
        return;
    }

    if (attempts > 30) {
        console.error('FullCalendar failed to load.');
        return;
    }

    setTimeout(() => waitForFullCalendar(callback, attempts + 1), 200);
}

function formatEvents(records) {
    return records.map((record) => ({
        id: record.id,
        title: record.title,
        start: record.start_at,
        end: record.end_at,
        extendedProps: {
            client: record.client_name,
            location: record.location,
            notes: record.notes,
        },
    }));
}

window.addEventListener('DOMContentLoaded', () => {
    modal.init();
    initCalendar();
});
