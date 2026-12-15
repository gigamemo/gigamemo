import { Controller } from '@hotwired/stimulus';
import { Modal } from 'bootstrap';

export default class extends Controller {

    static targets = ['turbo'];

    connect() {

        this.modal = Modal.getOrCreateInstance(this.element);

        // Lesson the "nav:load:rename" event
        this.renameHandler = this.loadRename.bind(this);
        document.addEventListener('nav:load:rename', this.renameHandler);

        // Lesson the "nav:load:add" event
        this.addHandler = this.loadAdd.bind(this);
        document.addEventListener('nav:load:add', this.addHandler);

        // Lesson the "nav:load:delete" event
        this.deleteHandler = this.loadDelete.bind(this);
        document.addEventListener('nav:load:delete', this.deleteHandler);

    }

    loadAdd(event) {

        const key = event.detail.key;

        console.log('the_modal_controller.js receive nav:load:add key => ', key);

        document.querySelector('h5#theModalLabel').textContent = 'Add a Deck';

        this.turboTarget.src = '/deck/' + key + '/add';
        console.log(this.turboTarget.src);

        this.modal.show();

    }

    loadRename(event) {

        const key = event.detail.key;

        console.log('the_modal_controller.js receive nav:load:rename key => ', key);

        document.querySelector('h5#theModalLabel').textContent = 'Rename a Deck';

        this.turboTarget.src = '/deck/' + key + '/rename';
        console.log('the_modal_controller.js load => ', this.turboTarget.src);

        this.modal.show();

    }

    loadDelete(event) {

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

        const renameSuccess = event.target.querySelector('#rename-success');
        const deleteSuccess = event.target.querySelector('#delete-success');
        const addSuccess = event.target.querySelector('#add-success');

        if (renameSuccess) {

            const key = renameSuccess.dataset.key;
            const name = renameSuccess.dataset.name;

            // Send from nav_controller to tree_controller => tree:rename 
            console.log('the_modal_controller.js send tree:rename key => ', key, ' name => ', name);
            document.dispatchEvent(new CustomEvent('tree:rename', { detail: { key: key, name: name } }));

            this.modal.hide();
        }

        if (deleteSuccess) {

            const key = deleteSuccess.dataset.key;

            // Send from nav_controller to tree_controller => tree:delete 
            console.log('the_modal_controller.js send tree:delete key => ', key);
            document.dispatchEvent(new CustomEvent('tree:delete', { detail: { key: key } }));

            this.modal.hide();

        }

        if (addSuccess) {

            const key = addSuccess.dataset.key;
            const parent = addSuccess.dataset.parent;
            const name = addSuccess.dataset.name;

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