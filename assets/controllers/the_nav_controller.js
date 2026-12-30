import { Controller } from '@hotwired/stimulus';


export default class extends Controller {

    // All top dropdown menu and all items
    static targets = [
        'run',
        /* Top */ 'dropdownDeck',
        'runForm',
        'deckIds',
        'addDeck',
        'renameDeck',
        'deleteDeck',
        /* Top */ 'dropdownCard',
        'addCard',
        'editCard',
        'listCard'
    ];

    connect() {

        // Lesson the "wundertabkey" event
        this.wundertabkeyHandler = this.wundertabkey.bind(this);
        document.addEventListener('wundertabkey', this.wundertabkeyHandler);

        // Lesson the "nav:update" event
        this.navupdateHandler = this.navupdate.bind(this);
        document.addEventListener('nav:update', this.navupdateHandler);

    }

    disconnect() {
        document.removeEventListener('wundertabkey', this.wundertabkeyHandler);
        document.removeEventListener('nav:update', this.navupdateHandler);
    }

    clickDeckAdd() {

        const input = this.deckIdsTarget.querySelector('input');
        const key = input !== null ? input.value : 0;

        console.log('the_nav_controller.js send show:modal:add:deck => key ', key);
        document.dispatchEvent(new CustomEvent('show:modal:add:deck', { detail: { key: key } }));

    }

    clickDeckRename() {

        const input = this.deckIdsTarget.querySelector('input');
        const key = input !== null ? input.value : 0;

        console.log('the_nav_controller.js send show:modal:rename:deck => key ', key);
        document.dispatchEvent(new CustomEvent('show:modal:rename:deck', { detail: { key: key } }));

    }

    clickDeckDelete() {

        const input = this.deckIdsTarget.querySelector('input');
        const key = input !== null ? input.value : 0;

        console.log('the_nav_controller.js send show:modal:delete:deck => key ', key);
        document.dispatchEvent(new CustomEvent('show:modal:delete:deck', { detail: { key: key } }));

    }


    /* Process wendertabkey event */
    wundertabkey(event) {

        const tabkey = event.detail.tabkey;
        console.log('the_nav_controller.js => receive event wundertabkey => ', tabkey);

        const tabList = JSON.parse(tabkey);

        this.deckIdsTarget.innerHTML = '';

        tabList.forEach(id => {
            const input = document.createElement('input');

            input.type = 'hidden';
            input.name = 'deck_ids[]';
            input.value = id;

            this.deckIdsTarget.appendChild(input);
        });

        // Also update Card menu url with only one deck id.
        if (tabList[0] !== undefined) this.addCardTarget.href = '/card/add/' + tabList[0];

        if (tabList[0] !== undefined) this.listCardTarget.href = '/card/list/' + tabList[0];

    }


    /* Process nav:update event */
    navupdate(event) {

        const nbNodeInTree = event.detail.nbNodeInTree;
        const nbNodeSelected = event.detail.nbNodeSelected;

        console.log('the_nav_controller.js => receive event nav:update => nbNodeInTree = ' + nbNodeInTree + ' nbNodeSelected =' + nbNodeSelected);

        // If no node exist only Deck/Add is avalaible
        if (nbNodeInTree === 0) {

            this.dropdownDeckTarget.classList.remove('disabled');
            this.addDeckTarget.classList.remove('disabled');
            this.renameDeckTarget.classList.add('disabled');
            this.deleteDeckTarget.classList.add('disabled');
            this.dropdownCardTarget.classList.add('disabled');

        } else {

            // If no node selected => no menu available
            if (nbNodeSelected === 0) {

                this.runTarget.classList.add('disabled');
                this.dropdownDeckTarget.classList.remove('disabled');
                this.dropdownCardTarget.classList.add('disabled');
                this.renameDeckTarget.classList.add('disabled');
                this.deleteDeckTarget.classList.add('disabled');

            } else if (nbNodeSelected === 1) {

                this.runTarget.classList.remove('disabled');
                this.dropdownDeckTarget.classList.remove('disabled');
                this.addDeckTarget.classList.remove('disabled');
                this.renameDeckTarget.classList.remove('disabled');
                this.deleteDeckTarget.classList.remove('disabled');
                this.dropdownCardTarget.classList.remove('disabled');
                this.addCardTarget.classList.remove('disabled');
                this.listCardTarget.classList.remove('disabled');

            } else if (nbNodeSelected > 1) {

                this.runTarget.classList.remove('disabled');
                this.dropdownDeckTarget.classList.add('disabled');
                this.addDeckTarget.classList.add('disabled');
                this.renameDeckTarget.classList.add('disabled');
                this.deleteDeckTarget.classList.add('disabled');
                this.dropdownCardTarget.classList.add('disabled');
            }

        }

    }

    run() {
        console.log('Run');
        console.log(this.deckIdsTarget);
        console.log(this.runFormTarget);
        this.runFormTarget.submit();
    }
}
