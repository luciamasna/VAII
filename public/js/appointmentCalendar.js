//vytvorenie triedy kalendara
class AppointmentCalendar {
    //konstruktor prijima ako parameter HTML element, do ktoreho sa kalendar vykresli
    constructor(calendarElement, timesElement, detailElement, appointments) {
        this.calendarElement = calendarElement; //ulozenie referencie na HTML element
        this.timesElement = timesElement; //ulozenie referencie na HTML element pre časy
        this.detailElement = detailElement; //ulozenie referencie na HTML element pre detaily
        this.appointments = appointments; //ulozenie referencie na zoznam terminov
        this.calendar = null;//inicializacia premennej pre kalendar

    }

    //metoda na vytvorenie a vykreslenie kalendara
    init() {
        //vytvorenie novej instancie FullCalendar a nastavenie počiatočného zobrazenia a udalostí
        this.calendar = new FullCalendar.Calendar(this.calendarElement, {
            initialView: 'dayGridMonth', //nastavenie počiatočného zobrazenia na mesiac
            locale: 'sk', //nastavenie jazyka na slovenčinu
            firstDay: 1, // pondelok bude prvym dnom v tyzdni
            headerToolbar: { //nastavenie hornej listy kalendara
                left: 'prev',
                center: 'title',
                right: 'next'
            },
            height: 'auto',
            events: this.createDayMarkers(),//events su vo fullcalendar polozky ktore sa maju zobrazit v bloku dna
            //dataClick je event listener v kniznici , ktory sa spusti po kliknuti na den v kalendari
            dateClick: (clickedDay) => {
                //po kliknuti na den sa spusti metoda showAppointments, ktora zobrazi volne terminy v dany den
                this.showAppointments(clickedDay.dateStr);
            },
            //eventClick je event listener v kniznici , ktory sa spusti po kliknuti na udalost(to co je v nutri dna) v kalendari
            eventClick: (info) => {
                this.showAppointments(info.event.startStr)
            }
        });

        this.calendar.render();//vykreslenie kalendara do HTML elementu
    }


    //metoda na oznacenie dni s volnymi terminamiv kalendari
    createDayMarkers() {
        const events = [];
        //prejde vsetky terminy a ak je termin volny tak do events sa prida event s nazvom "Voľné termíny" a farbou "green"
        //to je oznacenie ze v dany den su volne terminy
        this.appointments.forEach((appointment) => {
            if (appointment.patient_name === null) {
                const date = appointment.appointment_date.substring(0, 10);

                //kontrola, ci uz v poli events nie je event s rovnakym datumom, ak nie je tak sa prida novy event
                if (!events.some((event) => event.start === date)) {
                    events.push({
                        title: 'Voľné',
                        start: date,
                        allDay: true,
                        color: 'green'
                    });
                }
            }
        });

        return events;
    }


    //metoda na zobrazenie casov terminov v dany den
    showAppointments(date) {
        this.highlightDay(date);//zvyrazni vybrany den v kalendari
        //filtruje vsetky terminy a vyberie len tie, ktore sa zhoduju s danym datumom
        const dayAppointments = this.appointments.filter((appointment) =>
            appointment.appointment_date.substring(0, 10) === date
        );
        //vycistenie obsahu elementu pre casy pred zobrazenim novych casov
        this.timesElement.textContent = '';
        this.detailElement.textContent = '';

        //pridanie nadpisu s datumom pred tlacidla s casmi
        const heading = document.createElement('h2');
        heading.textContent = 'Termíny – ' + date.split('-').reverse().join('.');
        this.timesElement.append(heading);

        //ak v dany den nie su ziadne terminy, tak sa zobrazi sprava a metoda sa ukonci
        if (dayAppointments.length === 0) {
            const message = document.createElement('p');
            message.textContent = 'Na tento deň nie sú vytvorené žiadne termíny.';
            this.timesElement.append(message);
            return;
        }

        //pre kazdy termin sa vytvori button s casom a prida sa do elementu pre casy
        dayAppointments.forEach((appointment) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = appointment.appointment_date.substring(11, 16);//chcem cas

            button.classList.add('appointment_time');//pridam danemu elementu triedu

            if (appointment.patient_name === null) {
                button.classList.add('appointment_free');
            } else {
                button.classList.add('appointment_occupied');
            }

            //pridanie tlacidla do elementu pre casy
            this.timesElement.append(button);
            //prida event listener na tlacidlo, ktory po kliknuti spusti metodu showAppointmentDetail s danym terminom
            button.addEventListener('click', () => this.showAppointmentDetail(appointment));


        });
    }

    //metoda na zobrazenie detailov vybraneho terminu
    showAppointmentDetail(appointment) {
        //vycistenie obsahu elementu pre detaily pred zobrazenim novych detailov
        this.detailElement.textContent = '';

        const heading = document.createElement('h2');
        heading.textContent = 'Detail termínu';

        const date = document.createElement('p');
        date.textContent = 'Dátum: ' + appointment.appointment_date.substring(0, 10).split('-').reverse().join('.');

        const time = document.createElement('p');
        time.textContent = 'Čas: ' + appointment.appointment_date.substring(11, 16);

        const status = document.createElement('p');

        if (appointment.patient_name === null) {
            status.textContent = 'Stav: Voľný';
        } else {
            status.textContent = 'Stav: Obsadený';
        }

        this.detailElement.append(heading, date, time, status);

        //od tadeto to vidi iba asistentka
        if (appointment.patient_name !== null) {
            const patient = document.createElement('p');
            patient.textContent = 'Pacient: ' + appointment.patient_name;

            const reason = document.createElement('p');
            reason.textContent = 'Typ: ' + (appointment.reason ?? 'Neuvedený');

            this.detailElement.append(patient, reason);
        }

        if (appointment.edit_url !== null) {
            const editButton = document.createElement('a');
            editButton.href = appointment.edit_url;
            editButton.textContent = 'Upraviť';
            editButton.classList.add('manage_button');

            this.detailElement.append(editButton);
        }

        if (appointment.delete_form !== null) {
            const deleteButton = document.createElement('button');
            deleteButton.type = 'button';
            deleteButton.textContent = 'Vymazať';
            deleteButton.classList.add('manage_button');

            deleteButton.addEventListener('click', () => {
                appointment.delete_form.requestSubmit();
            });

            this.detailElement.append(deleteButton);
        }

        //toto vidi iba pacient lebo on nema moznost editovat ani vymazat termin, ale moze si ho rezervovat
        if (appointment.id !== null && appointment.delete_form === null
            && appointment.patient_name === null) {
            this.createBookingForm(appointment);
        }

    }

    createBookingForm(appointment) {
        //vytvorim formuar na rezervaciu terminu
        const form = document.createElement('form');
        form.classList.add('booking_form');
        form.method = 'post';
        form.action = '?c=patientDashboard&a=book';

        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = 'id';
        idInput.value = appointment.id;

        const label = document.createElement('label');
        label.textContent = 'Dôvod návštevy:';
        label.htmlFor = 'booking-reason';

        const reasonInput = document.createElement('input');
        reasonInput.type = 'text';
        reasonInput.id = 'booking-reason';
        reasonInput.name = 'reason';
        reasonInput.required = true;
        reasonInput.maxLength = 255;

        const button = document.createElement('button');
        button.type = 'submit';
        button.className = 'manage_button';
        button.textContent = 'Rezervovať termín';


        form.addEventListener('submit', (event) => {
            event.preventDefault();//zabrani sa odoslaniu formulara a spusti sa metoda bookAppointment
            this.bookAppointment(form, button);
        });

        form.append(idInput, label, reasonInput, button);
        this.detailElement.append(form);
    }

    //AJAX - rezervacia terminu
    async bookAppointment(form, button) {
        button.disabled = true;//docasne zakaze tlacidlo, aby sa zabránilo viacnásobnému odoslaniu formulára

        try {
            //odosleme asynchronny POST request na server s datami z formulara a caka sa na odpoved
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json'
                },
                body: new FormData(form)
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const data = await response.json();

            //ak sa rezervacia podarila, tak sa odstrani rezervovany termin z kalendara a zobrazi sa sprava o uspesnej rezervacii
            if (data.success) {
                this.removeBookedAppointment(data.appointment_id);
                alert('Termín bol úspešne rezervovaný.');
            }
        } catch (error) {
            //ak sa rezervacia nepodarila, tak sa zobrazi sprava o neuspesnej rezervacii
            alert('Termín sa nepodarilo rezervovať.');
        } finally {
            //po spracovani rezervacie sa tlacidlo znovu povoli, aby sa dalo pouzit na dalsiu rezervaciu
            button.disabled = false;
        }
    }

    removeBookedAppointment(id) {
        //najdenie rezervovaneho terminu v zozname terminov podla jeho id
        const appointment = this.appointments.find(
            appointment => Number(appointment.id) === Number(id)
        );

        //ak sa rezervovany termin nenasiel, metoda sa ukonci
        if (!appointment) {
            return;
        }
        //ziskanie datumu rezervovaneho terminu, aby sa po jeho odstraneni zobrazili volne terminy v dany den
        const date = appointment.appointment_date.substring(0, 10);

        //vytvorim si nove pole terminov, ktore bude obsahovat vsetky terminy okrem toho rezervovaneho
        this.appointments = this.appointments.filter(
            appointment => Number(appointment.id) !== Number(id)
        );

        //odstrani existujuce events z kalendara
        this.calendar.removeAllEvents();
        //prida nove events do kalendara, ktore budu obsahovat oznacenie dni s volnymi terminami lebo aktualizovala som this.appointments
        this.calendar.addEventSource(this.createDayMarkers());
        //zobrazi volne terminy v dany den po rezervacii
        this.showAppointments(date);
    }

    //metoda na oznacenie vybraneho dna v kalendari - vygenerovane pomocou Chatgpt
    highlightDay(date) {
        const days = this.calendarElement.querySelectorAll('.fc-daygrid-day');

        days.forEach((day) => {
            //odstrani triedu selected_day zo vsetkych dni, aby sa zrusilo oznacenie predosleho dna
            day.classList.remove('selected_day');

            //ak sa datum dna zhoduje s vybranym datumom, tak sa dnu prida trieda selected_day, ktora oznaci dany den
            if (day.getAttribute('data-date') === date) {
                day.classList.add('selected_day');
            }
        });
    }
}


//pridanie event listenera, ktory spusti inicializaciu kalendara po nacitani DOM
document.addEventListener('DOMContentLoaded', () => {

    //najdenie HTML elementov, do ktorych sa kalendar, casy a detaily vykreslia
    const calendarElement = document.querySelector('#appointment-calendar');
    const timesElement = document.querySelector('#appointment-times');
    const detailElement = document.querySelector('#appointment-detail');

    //kontrola, ci sa nasiel element s id appointment-calendar, ak nie, metoda sa ukonci
    if (calendarElement === null || timesElement === null || detailElement === null) {
        return;
    }
    const appointments = Array.from(document.querySelectorAll('.appointment'))
        .map((appointment) => {
            //spracuje html elementy do danych premennych

            const date = appointment.querySelector('.appointment_date');
            const patient = appointment.querySelector('.appointment_patient');
            const reason = appointment.querySelector('.appointment_reason');
            const editLink = appointment.querySelector('.appointment_edit');
            const deleteForm = appointment.querySelector('.appointment_delete');
            //vrati objekt s datami o termine
            return {
                id: appointment.querySelector('input[name="id"]')?.value ?? null,
                appointment_date: date.dateTime,
                patient_name: patient !== null ? patient.textContent.trim() : null,
                reason: reason !== null ? reason.textContent.trim() : null,
                edit_url: editLink !== null ? editLink.href : null,
                delete_form: deleteForm
            };
        });

//vytvorenie instancie triedy AppointmentCalendar a inicializacia kalendara
    const appointmentCalendar = new AppointmentCalendar(calendarElement, timesElement, detailElement, appointments);
    appointmentCalendar.init();
});