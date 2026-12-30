class PatientSearch {
    constructor(searchInput, patientList) {
        this.searchInput = searchInput; //vyhladavacie pole do ktoreho asistent zadava meno pacienta
        this.patientList = patientList; //kontajner obsahujuci zoznam pacientov
        this.requestId = 0; //premenna na sledovanie ID poziadavky, aby sa zabezpecilo, ze sa zobrazi len vysledok poslednej poziadavky
    }

    init() {
        //pridanie event listenera na vyhladavacie pole, ktory reaguje na zmenu hodnoty pola
        //teda ked asistent zacne pisat do pola, spusti sa tato funkcia
        this.searchInput.addEventListener('input', () => {
            this.search();
        });
    }

    //AJAX - vyhladavanie pacientov
    async search() {

        //ziskanie hodnoty z vyhladavacieho pola
        const search = this.searchInput.value;
        const requestId = ++this.requestId;//inkrementacia requestId, aby sa zabezpecilo, ze sa zobrazi len vysledok poslednej poziadavky

        try {
            //poslanie HTTP poziadavky na server s vyhladavacim retazcom
            const response = await fetch(
                '?c=patient&a=search&search=' + encodeURIComponent(search),//encodeURIComponent zabezpeci, ze specialne znaky v retazci budu spravne zakodovane pre URL
                {
                    method: 'GET',
                    headers: {'Accept': 'application/json'}
                }
            );

            //kontrola, ci server vratil uspesnu odpoved
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            //ziskanie JSON dat z odpovede servera, ktore obsahuje zoznam pacientov
            const patients = await response.json();

            //kontrola, ci requestId sa zhoduje s aktualnym requestId, aby sa zabezpecilo, ze sa zobrazi len vysledok poslednej poziadavky
            if (requestId === this.requestId) {
                this.update(patients);
            }

        } catch (error) {
            console.error(error);

            if (requestId === this.requestId) {
                this.patientList.textContent = 'Nepodarilo sa načítať pacientov. Skúste znova.';
            }
        }
    }

    update(patients) {
        //vymazanie predosleho zoznamu pacientov z kontajnera
        this.patientList.textContent = '';

        //ak sa nenasli ziadni pacienti, zobraz sa sprava o tom, ze sa nenasli ziadni pacienti
        if (patients.length === 0) {
            const message = document.createElement('p');
            message.textContent = 'Nenašli sa žiadni pacienti.';
            this.patientList.append(message);
            return;
        }

        //ak sa nasli nejaki pacienti
        patients.forEach(patient => {
            const article = document.createElement('article');
            article.className = 'patient';

            const header = document.createElement('div');
            header.className = 'patient_header';

            const name = document.createElement('h2');
            name.textContent = patient.first_name + ' ' + patient.last_name;

            const actions = document.createElement('div');
            actions.className = 'patient_actions';

            const edit = document.createElement('a');
            edit.className = 'manage_button';
            edit.href = '?c=patient&a=edit&id=' + patient.id;
            edit.textContent = 'Upraviť';

            const deleteForm = document.createElement('form');
            deleteForm.method = 'post';
            deleteForm.action = '?c=patient&a=delete';

            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'id';
            idInput.value = patient.id;

            const deleteButton = document.createElement('button');
            deleteButton.type = 'submit';
            deleteButton.className = 'manage_button';
            deleteButton.textContent = 'Vymazať';

            deleteForm.append(idInput, deleteButton);
            actions.append(edit, deleteForm);
            header.append(name, actions);

            const contact = document.createElement('p');

            contact.append(
                'Tel.č.: ' + patient.phone,
                document.createElement('br'),
                'Email: ' + patient.email,
                document.createElement('br'),
                'Adresa: ' + patient.address
            );

            article.append(header, contact);

            this.patientList.append(article);
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.querySelector('#patient-search');
    const patientList = document.querySelector('#patient-list');

    //ak sa najde vyhladavacie pole a kontajner zoznamu pacientov, vytvori sa instancia triedy PatientSearch a inicializuje sa
    if (searchInput && patientList) {
        const patientSearch = new PatientSearch(searchInput, patientList);
        patientSearch.init();
    }
});