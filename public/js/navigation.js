document.addEventListener('DOMContentLoaded', () => {
    const hamburger = document.querySelector('.hamburger');
    const navigation = document.querySelector('header nav');

    hamburger.addEventListener('click', () => {
        //toggle  - Ak element triedu nemá, pridá ju a vráti true.
        //       - Ak element triedu má, odstráni ju a vráti false.
        const isOpen = navigation.classList.toggle('navigation_open'); // o otvorenie a zatvorenie navigačného menu sa stará CSS

        // Nastavenie aria atributov pre prístupnosť navigačného menu
        hamburger.setAttribute('aria-expanded', isOpen);
        hamburger.setAttribute('aria-label',
            isOpen ? 'Zatvoriť navigáciu' : 'Otvoriť navigáciu');
    });


    const sidebarButton = document.querySelector('.sidebar_button');
    const sidebar = document.querySelector('.page_main aside');

    if (sidebar === null) {
        sidebarButton.style.display = 'none';
    } else {
        sidebarButton.addEventListener('click', () => {
            const isOpen = sidebar.classList.toggle('sidebar_open'); // o otvorenie a zatvorenie bocneho panela sa stará CSS

            // Nastavenie aria atributov pre prístupnosť bočného panela
            sidebarButton.setAttribute('aria-expanded', isOpen);
            sidebarButton.setAttribute('aria-label',
                isOpen ? 'Zatvoriť bočný panel' : 'Otvoriť bočný panel');
        });
    }
});