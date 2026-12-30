import { Controller } from '@hotwired/stimulus';
import { Modal } from 'bootstrap';

export default class extends Controller {

    static targets = ['turbo'];

    connect() {

        this.modal = Modal.getOrCreateInstance(this.element);

        // Lesson the "show:modal:rename:deck" event
        this.renameDeckHandler = this.showModalRenameDeck.bind(this);
        document.addEventListener('show:modal:rename:deck', this.renameDeckHandler);

        // Lesson the "show:modal:add:deck" event
        this.addDeckHandler = this.showModalAddDeck.bind(this);
        document.addEventListener('show:modal:add:deck', this.addDeckHandler);

        // Lesson the "show:modal:delete:deck" event
        this.deleteDeckHandler = this.showModalDeleteDeck.bind(this);
        document.addEventListener('show:modal:delete:deck', this.deleteDeckHandler);

    }

    disconnect() {

        document.removeEventListener('show:modal:rename:deck', this.renameDeckHandler);
        document.removeEventListener('show:modal:add:deck', this.addDeckHandler);
        document.removeEventListener('show:modal:delete:deck', this.deleteDeckHandler);

    }

    showModalAddDeck(event) {

        const key = event.detail.key;

        console.log('the_modal_controller.js receive show:modal:add:deck key => ', key);

        document.querySelector('h5#theModalLabel').textContent = 'Add a Deck';

        this.turboTarget.src = '/deck/' + key + '/add';
        console.log('the_modal_controller.js showModalRenameDeck => ', this.turboTarget.src);

        this.modal.show();

    }

    showModalRenameDeck(event) {

        const key = event.detail.key;

        console.log('the_modal_controller.js receive show:modal:rename:deck key => ', key);

        document.querySelector('h5#theModalLabel').textContent = 'Rename a Deck';

        this.turboTarget.src = '/deck/' + key + '/rename';
        console.log('the_modal_controller.js showModalRenameDeck => ', this.turboTarget.src);

        this.modal.show();

    }

    showModalDeleteDeck(event) {

        const key = event.detail.key;

        console.log('the_modal_controller.js receive show:modal:delete:deck key => ', key);

        document.querySelector('h5#theModalLabel').textContent = 'Delete a Deck';

        this.turboTarget.src = '/deck/' + key + '/delete';
        console.log('the_modal_controller.js showModalDeleteDeck => ', this.turboTarget.src);

        this.modal.show();

    }

    // On turbo-frame:load
    modalHide(event) {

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