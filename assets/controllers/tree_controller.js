import { Controller } from '@hotwired/stimulus';
import { Wunderbaum } from 'wunderbaum';

/*
 * This is the tree controller which manage the tree !

 */
export default class extends Controller {

    async connect() {

        // Lesson the "tree:reload" event and trigger reloadHandler
        this.reloadHandler = this.reload.bind(this);

        document.addEventListener(
            'tree:reload',
            this.reloadHandler
        );

        // Lesson the "tree:remove" event and trigger removeHandler
        this.removeHandler = this.remove.bind(this);

        document.addEventListener('tree:remove', this.removeHandler);


        try {

            const response = await fetch('/tree/data');

            if (!response.ok) {
                throw new Error(`Erreur HTTP ${response.status}`);
            }

            const data = await response.json();
            // console.log(data);

            this.tree = new Wunderbaum({
                element: this.element,
                checkbox: true,
                source: data,
                init: (event) => {
                    console.log('Init');
                    event.tree.setFocus();
                    document.querySelector('li.dropdown a').classList.add('disabled');
                },
                activate: (event) => {
                    console.log(event.node.key);
                },
                selectMode: "single",
                select: function (e) {
                    console.log(e.node.key);
                    console.log(e.flag);

                    if (e.flag == true) {
                        console.log('Mettre le menu Sensitive');
                        // Set the menu sensitive
                        document.querySelector('li.dropdown a').classList.remove('disabled');
                        // The Delete menu button.
                        const menuDeleteBtn = document.querySelector('.btn-delete-trigger');
                        console.log(menuDeleteBtn);
                        console.log(menuDeleteBtn.dataset.urlTemplate);
                        // Set the e.node in the Url
                        menuDeleteBtn.dataset.url = menuDeleteBtn.dataset.urlTemplate.replace(/\/0(\/?)$/, `/${encodeURIComponent(e.node.key)}$1`)
                        console.log(menuDeleteBtn.dataset.url);
                        this.last = e.node;
                    } else {
                        // Set the menu insensitive
                        console.log('Mettre le menu Insensitive');
                        document.querySelector('li.dropdown a').classList.add('disabled');
                    }
                },
            });

        } catch (error) {
            console.error("Impossible de charger l'arbre :", error);
        }

    }

    async reload() {
        console.log("Reload the tree");
        const response = await fetch('/tree/data');
        const data = await response.json();

        await this.tree.load(data);
    }

    remove(event) {
        console.log("Remove node => " + event.detail.key);

        const node = this.tree.findKey(event.detail.key);

        if (node) {
            node.remove();
        }
    }


}
