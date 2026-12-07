import { Controller } from '@hotwired/stimulus';
import { Modal } from 'bootstrap';

export default class extends Controller {

    static targets = ['turbo'];

    connect() {
        this.modal = Modal.getOrCreateInstance(this.element);

        // Lesson the "wunderkey" event
        this.wunderkeyHandler = this.wunderkey.bind(this);
        document.addEventListener('wunderkey', this.wunderkeyHandler);

        this.element.addEventListener('submit', this.submit);
    }

    open() {
        console.log('open');

    }

    close(event) {

        console.log('close');

        const elm = event.target.querySelector('#success');

        if (elm) {

            const key = elm.dataset.key;
            const name = elm.dataset.name;

            console.log(key);
            console.log(name);

            // Send from nav_controller to tree_controller => tree:rename 
            document.dispatchEvent(new CustomEvent('tree:rename', { detail: { key: key, name: name } }));

            this.modal.hide();
        }


    }

    cancel(event) {
        // Remove the focus and avoid error
        event?.currentTarget?.blur();
        document.activeElement?.blur();

    }

    /* Process wenderkey event */
    wunderkey(event) {
        const key = event.detail.key;
        console.log('deck_rename_modal_controller => receive event wunderkey => ', key);
        this.turboTarget.src = '/deck/' + key + '/edit';
        console.log(this.turboTarget.src);
    }


}