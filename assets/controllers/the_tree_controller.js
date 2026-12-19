import { Controller } from '@hotwired/stimulus';
import { Wunderbaum } from 'wunderbaum';

/*
 * This is the tree controller which manage the tree !

 */
export default class extends Controller {

    async connect() {

        // Lesson the "tree:delete" event and trigger treeDelete
        this.deleteHandler = this.treeDelete.bind(this);
        document.addEventListener('tree:delete', this.deleteHandler);

        // Lesson the "tree:rename" event and trigger treeRename
        this.renameHandler = this.treeRename.bind(this);
        document.addEventListener('tree:rename', this.renameHandler);

        // Lesson the "tree:add" event and trigger treeAdd
        this.addHandler = this.treeAdd.bind(this);
        document.addEventListener('tree:add', this.addHandler);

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
                rowHeightPx: 40,
                icon: (e) => {
                    if (e.node.statusNodeType) {
                        return null;
                    }
                    return "bi bi-folder";
                },
                init: (event) => {
                    console.log('the_tree_controller.js Init');
                    event.tree.setFocus();
                    this.tree.selectAll();
                },
                activate: (event) => {
                    const node = event.node;
                    // console.log('the_tree_controller.js  Node.key :', node.key);
                    // console.log('the_tree_controller.js  Selected:', node.isSelected());
                    node.toggleSelected();
                },
                selectMode: "multi",
                select: function (e) {

                    if (e.flag == true) {

                        // Send to nav_controller => Set the deck menu sensitive
                        console.log('the_tree_controller.js send dropdown event');
                        document.dispatchEvent(new CustomEvent('dropdown', { detail: { menu: 'deck', btn: 'delete', status: 'enable' } }));
                        document.dispatchEvent(new CustomEvent('dropdown', { detail: { menu: 'deck', btn: 'rename', status: 'enable' } }));
                        document.dispatchEvent(new CustomEvent('dropdown', { detail: { menu: 'card', btn: 'add', status: 'enable' } }));
                        document.dispatchEvent(new CustomEvent('dropdown', { detail: { menu: 'card', btn: 'list', status: 'enable' } }));

                        // Send to nav_controller => Set the deck key
                        console.log('the_tree_controller.js send wunderkey event');
                        document.dispatchEvent(new CustomEvent('wunderkey', { detail: { key: e.node.key } }));

                    } else {

                        // Send to nav_controller => Set the deck menu insensitive
                        document.dispatchEvent(new CustomEvent('dropdown', { detail: { menu: 'deck', btn: 'delete', status: 'disable' } }));
                        document.dispatchEvent(new CustomEvent('dropdown', { detail: { menu: 'deck', btn: 'rename', status: 'disable' } }));
                        document.dispatchEvent(new CustomEvent('dropdown', { detail: { menu: 'card', btn: 'add', status: 'disable' } }));

                        console.log('the_tree_controller.js send wunderkey event');
                        document.dispatchEvent(new CustomEvent('wunderkey', { detail: { key: 0 } }));

                    }
                },
            });

        } catch (error) {
            console.error("the_tree_controller.js => Impossible de charger l'arbre :", error);
        }

        this.manageMessage();
    }

    /* Process tree:delete event */
    treeDelete(event) {

        console.log("the_tree_controller.js => receive tree:delete event => " + event.detail.key);

        const node = this.tree.findKey(event.detail.key);

        if (node) {
            node.remove();
        }

        // Send to nav_controller => Set the deck menu insensitive
        document.dispatchEvent(new CustomEvent('dropdown', { detail: { menu: 'deck', btn: 'delete', status: 'disable' } }));
        document.dispatchEvent(new CustomEvent('dropdown', { detail: { menu: 'deck', btn: 'rename', status: 'disable' } }));

        console.log('the_tree_controller.js send wunderkey event');
        document.dispatchEvent(new CustomEvent('wunderkey', { detail: { key: 0 } }));

        this.manageMessage();

    }


    /* Process tree:rename event */
    treeRename(event) {

        const key = event.detail.key;
        const name = event.detail.name;

        console.log("the_tree_controller.js => receive tree:rename event => key " + key + " :: name => " + name);

        const node = this.tree.findKey(String(key));
        if (node) {
            node.setTitle(name);
        }


    }

    /* Process tree:add event */
    treeAdd(event) {

        const key = event.detail.key;
        const name = event.detail.name;
        const parentKey = event.detail.parent;

        console.log("the_tree_controller.js => receive tree:add event parent => " + parentKey + " => key " + key + " name => " + name);

        console.log(parentKey);
        console.log(typeof parentKey);

        // Looking for parent Node or root
        const parentNode = parentKey === '0' ? this.tree.root : this.tree.findKey(parentKey);

        const newNode = parentNode.addChildren({
            key: key,
            title: name,
            expanded: true,
        });

        // Open the parent node
        if (parentNode !== this.tree.root) {
            parentNode.setExpanded(true);
        }
        // Select the new Node.
        newNode.setActive(true);

        this.manageMessage();

        // Send to nav_controller => Set the card menu sensitive
        document.dispatchEvent(new CustomEvent('dropdown', { detail: { menu: 'card', btn: 'all', status: 'enable' } }));

        // Send to nav_controller => Set the card edit menu sensitive
        document.dispatchEvent(new CustomEvent('dropdown', { detail: { menu: 'card', btn: 'edit', status: 'enable' } }));


    }

    manageMessage() {

        if (this.tree.root.children.length === 0) {
            document.querySelector('#the-tree').style.display = 'none';
            document.querySelector('#the-message').style.display = 'block';
        } else {
            document.querySelector('#the-message').style.display = 'none';
            document.querySelector('#the-tree').style.display = 'block';
        }

    }

}
