import { Controller } from '@hotwired/stimulus';
import { Modal } from "bootstrap";

// This controller manage a modal on delete node action
export default class extends Controller {

    static targets = ['modalDeleteUrl', 'modalDeleteToken'];

    // Trigger on click the delete button modal 
    delete(event) {

        console.log('delete');

        const nav = document.querySelector('[data-controller="nav"]')
        const token = nav?.dataset.token;
        //console.log(token);

        const deckLink = document.querySelector('[data-nav-target="dropdownDeck"]');
        const key = deckLink?.dataset.idDeck;
        //console.log(key);

        const url = '/tree/node/remove/' + key;
        //console.log(url);

        fetch(
            url, {
            method: "DELETE",
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ "_token": token })

        }).then(response => response.json())
            .then(data => {

                console.log(data);

                // Remove the focus and avoid error
                event?.currentTarget?.blur();
                document.activeElement?.blur();

                // Close the modal
                const modal = Modal.getOrCreateInstance(this.element);
                modal.hide();

                // Send to tree_controller : tree:remove event
                document.dispatchEvent(new CustomEvent('tree:remove', { detail: { key: key } }));

            })

    }

    cancel(event) {

        // Remove the focus and avoid error
        event?.currentTarget?.blur();
        document.activeElement?.blur();

    }


}