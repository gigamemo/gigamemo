import { Controller } from '@hotwired/stimulus';
import { Wunderbaum } from 'wunderbaum';

/*
 * This is the tree controller which manage the tree !

 */
export default class extends Controller {

    async connect() {

        // Lesson the "tree:remove" event and trigger removeHandler
        this.removeHandler = this.remove.bind(this);
        document.addEventListener('tree:remove', this.removeHandler);

        // Lesson the "tree:rename" event and trigger renameHandler
        this.renameHandler = this.rename.bind(this);
        document.addEventListener('tree:rename', this.renameHandler);

        try {

            const response = await fetch('/tree/data');

            if (!response.ok) {
                throw new Error(`Erreur HTTP ${response.status}`);
            }

            const data = await response.json();
            console.log(data);

            this.tree = new Wunderbaum({
                element: this.element,
                checkbox: true,
                source: data,
                init: (event) => {
                    console.log('Init');
                    event.tree.setFocus();
                },
                activate: (event) => {
                    console.log(event.node.key);
                },
                selectMode: "single",
                select: function (e) {

                    if (e.flag == true) {

                        // Send to nav_controller => Set the deck menu sensitive
                        document.dispatchEvent(new CustomEvent('dropdown', { detail: { menu: 'deck', btn: 'all', status: 'enable' } }));

                        // Send to nav_controller => Set the deck key
                        document.dispatchEvent(new CustomEvent('wunderkey', { detail: { key: e.node.key } }));

                    } else {
                        // Send to nav_controller => Set the deck menu insensitive
                        document.dispatchEvent(new CustomEvent('dropdown', { detail: { menu: 'deck', btn: 'all', status: 'disable' } }));
                    }
                },
            });

        } catch (error) {
            console.error("Impossible de charger l'arbre :", error);
        }

    }

    /* Process tree:remove event */
    remove(event) {

        console.log("tree_controller => receive tree:remove event => " + event.detail.key);

        const node = this.tree.findKey(event.detail.key);

        if (node) {
            node.remove();
        }
    }


    rename(event) {

        const key = event.detail.key;
        const name = event.detail.name;

        console.log("tree_controller => receive tree:rename event => key " + key + " :: name => " + name);

        const node = this.tree.findKey(String(key));
        if (node) {
            node.setTitle(name);
        }


    }


}
