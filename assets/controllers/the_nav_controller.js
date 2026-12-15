import { Controller } from '@hotwired/stimulus';


export default class extends Controller {

    // All top dropdown menu and all items
    static targets = [
        /* Top */ 'dropdownDeck',
        'runDeck',
        'addDeck',
        'renameDeck',
        'deleteDeck',
        /* Top */ 'dropdownCard',
        'addCard',
        'editCard',
        'listCard'
    ];

    connect() {

        // Lesson the "dropdown" event
        this.dropdownHandler = this.dropdown.bind(this);
        document.addEventListener('dropdown', this.dropdownHandler);

        // Lesson the "wunderkey" event
        this.wunderkeyHandler = this.wunderkey.bind(this);
        document.addEventListener('wunderkey', this.wunderkeyHandler);

    }

    clickButtonAdd() {

        const key = this.dropdownDeckTarget.dataset.idDeck;
        console.log('the_nav_controller.js send nav:load:add => key ', key);
        document.dispatchEvent(new CustomEvent('nav:load:add', { detail: { key: key } }));

    }


    clickButtonRename() {

        const key = this.dropdownDeckTarget.dataset.idDeck;
        console.log('the_nav_controller.js send nav:load:rename => key ', key);
        document.dispatchEvent(new CustomEvent('nav:load:rename', { detail: { key: key } }));

    }

    clickButtonDelete() {

        const key = this.dropdownDeckTarget.dataset.idDeck;
        console.log('the_nav_controller.js send nav:load:delete => key ', key);
        document.dispatchEvent(new CustomEvent('nav:load:delete', { detail: { key: key } }));

    }


    /* Process dropdown event */
    dropdown(event) {

        console.log('the_nav_controller.js => receive event dropdown => ', event.detail.menu, ' :: Btn => ', event.detail.btn, ' :: Status => ', event.detail.status);

        const menu = event.detail.menu;
        const btn = event.detail.btn;
        const status = event.detail.status;

        if (menu === 'deck') {
            if (btn === 'all') {
                if (status === 'enable') this.dropdownDeckTarget.classList.remove('disabled');
                if (status === 'disable') this.dropdownDeckTarget.classList.add('disabled');
            }
            if (btn === 'run') {
                if (status === 'enable') this.runDeckTarget.classList.remove('disabled');
                if (status === 'disable') this.runDeckTarget.classList.add('disabled');
            }
            if (btn === 'add') {
                if (status === 'enable') this.addDeckTarget.classList.remove('disabled');
                if (status === 'disable') this.addDeckTarget.classList.add('disabled');
            }
            if (btn === 'rename') {
                if (status === 'enable') this.renameDeckTarget.classList.remove('disabled');
                if (status === 'disable') this.renameDeckTarget.classList.add('disabled');
            }
            if (btn === 'delete') {
                if (status === 'enable') this.deleteDeckTarget.classList.remove('disabled');
                if (status === 'disable') this.deleteDeckTarget.classList.add('disabled');
            }
        }
        if (menu === 'card') {
            if (btn === 'all') {
                if (status === 'enable') this.dropdownCardTarget.classList.remove('disabled');
                if (status === 'disable') this.dropdownCardTarget.classList.add('disabled');
            }
            if (btn === 'add') {
                if (status === 'enable') this.addCardTarget.classList.remove('disabled');
                if (status === 'disable') this.addCardTarget.classList.add('disabled');
            }
            if (btn === 'list') {
                if (status === 'enable') this.listCardTarget.classList.remove('disabled');
                if (status === 'disable') this.listCardTarget.classList.add('disabled');
            }
            if (btn === 'edit') {
                if (status === 'enable') this.editCardTarget.classList.remove('disabled');
                if (status === 'disable') this.editCardTarget.classList.add('disabled');
            }
        }

    }

    /* Process wenderkey event */
    wunderkey(event) {
        const key = event.detail.key;
        console.log('the_nav_controller.js => receive event wunderkey => ', key);
        this.dropdownDeckTarget.dataset.idDeck = key;
        this.runDeckTarget.href = '/deck/run/' + key;
    }


}
