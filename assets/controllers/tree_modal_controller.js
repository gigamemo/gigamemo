import { Controller } from '@hotwired/stimulus';
import { Modal } from "bootstrap";

// This controller manage a modal on delete node action
export default class extends Controller {

    static targets = ['modalDeleteUrl', 'modalDeleteToken'];

    // Trigger on "show.bs.modal" Bootstrap event
    open(event) {

        // The menu button which opened the modal
        const menuDeleteBtn = document.querySelector('.btn-delete-trigger');

        if (!menuDeleteBtn) return;

        console.log(menuDeleteBtn.dataset.url);
        console.log(menuDeleteBtn.dataset.token);

        console.log(this.modalDeleteUrlTarget);
        console.log(this.modalDeleteTokenTarget);


        // Url and token values from the button menu to the modal form
        this.modalDeleteUrlTarget.value = menuDeleteBtn.dataset.url;
        this.modalDeleteTokenTarget.value = menuDeleteBtn.dataset.token;

    }

    // Trigger on click the delete button modal 
    delete(event) {

        console.log('delete');

        fetch(
            this.modalDeleteUrlTarget.value, {
            method: "DELETE",
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ "_token": this.modalDeleteTokenTarget.value })

        }).then(response => response.json())
            .then(data => {
                console.log(data);
                // Remove the focus and avoid error
                event?.currentTarget?.blur();
                document.activeElement?.blur();

                // Close the modal
                const modal = Modal.getOrCreateInstance(this.element);
                modal.hide();

                // Dispatch the tree:remove event
                document.dispatchEvent(
                    new CustomEvent('tree:remove', {
                        detail: {
                            key: this.modalDeleteUrlTarget.value.match(/\/(\d+)$/)[1]
                        }
                    })
                );

            })

    }
}