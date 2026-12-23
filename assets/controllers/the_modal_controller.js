import { Controller } from '@hotwired/stimulus';
import { Modal } from 'bootstrap';

export default class extends Controller {

    static targets = ['turbo'];

    connect() {

        this.modal = Modal.getOrCreateInstance(this.element);

        // Lesson the "nav:load:rename" event
        this.renameDeckHandler = this.loadRenameDeck.bind(this);
        document.addEventListener('nav:load:rename', this.renameDeckHandler);

        // Lesson the "nav:load:add" event
        this.addDeckHandler = this.loadAddDeck.bind(this);
        document.addEventListener('nav:load:add', this.addDeckHandler);

        // Lesson the "nav:load:delete" event
        this.deleteDeckHandler = this.loadDeleteDeck.bind(this);
        document.addEventListener('nav:load:delete', this.deleteDeckHandler);

    }

    disconnect() {

        document.removeEventListener('nav:load:rename', this.renameDeckHandler);
        document.removeEventListener('nav:load:add', this.addDeckHandler);
        document.removeEventListener('nav:load:delete', this.deleteDeckHandler);

    }

    loadAddDeck(event) {

        const key = event.detail.key;

        console.log('the_modal_controller.js receive nav:load:add key => ', key);

        document.querySelector('h5#theModalLabel').textContent = 'Add a Deck';

        this.turboTarget.src = '/deck/' + key + '/add';
        console.log(this.turboTarget.src);

        this.modal.show();

    }

    loadRenameDeck(event) {

        const key = event.detail.key;

        console.log('the_modal_controller.js receive nav:load:rename key => ', key);

        document.querySelector('h5#theModalLabel').textContent = 'Rename a Deck';

        this.turboTarget.src = '/deck/' + key + '/rename';
        console.log('the_modal_controller.js load => ', this.turboTarget.src);

        this.modal.show();

    }

    loadDeleteDeck(event) {

        const key = event.detail.key;

        console.log('the_modal_controller.js receive nav:load:delete key => ', key);

        document.querySelector('h5#theModalLabel').textContent = 'Delete a Deck';

        this.turboTarget.src = '/deck/' + key + '/delete';
        console.log('the_modal_controller.js load => ', this.turboTarget.src);

        this.modal.show();

    }

    // On turbo-frame:load
    close(event) {

        console.log('close');

        const renameDeckSuccess = event.target.querySelector('#rename-deck-success');
        const deleteDeckSuccess = event.target.querySelector('#delete-deck-success');
        const addDeckSuccess = event.target.querySelector('#add-deck-success');

        if (renameDeckSuccess) {

            const key = renameDeckSuccess.dataset.key;
            const name = renameDeckSuccess.dataset.name;

            // Send from nav_controller to tree_controller => tree:rename 
            console.log('the_modal_controller.js send tree:rename key => ', key, ' name => ', name);
            document.dispatchEvent(new CustomEvent('tree:rename', { detail: { key: key, name: name } }));

            this.modal.hide();
        }

        if (deleteDeckSuccess) {

            const key = deleteDeckSuccess.dataset.key;

            // Send from nav_controller to tree_controller => tree:delete 
            console.log('the_modal_controller.js send tree:delete key => ', key);
            document.dispatchEvent(new CustomEvent('tree:delete', { detail: { key: key } }));

            this.modal.hide();

        }

        if (addDeckSuccess) {

            const key = addDeckSuccess.dataset.key;
            const parent = addDeckSuccess.dataset.parent;
            const name = addDeckSuccess.dataset.name;

            // Send from nav_controller to tree_controller => tree:add 
            console.log('the_modal_controller.js send tree:add key => ', key, ' parent => ', parent, ' name => ', name);
            document.dispatchEvent(new CustomEvent('tree:add', { detail: { key: key, name: name, parent: parent } }));

            this.modal.hide();

        }

    }

    cancel(event) {
        // Remove the focus and avoid error
        event?.currentTarget?.blur();
        document.activeElement?.blur();

    }

}