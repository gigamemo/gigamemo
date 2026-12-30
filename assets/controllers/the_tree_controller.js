import { Controller } from '@hotwired/stimulus';
import { Wunderbaum } from 'wunderbaum';

/*
 * This is the tree controller which manage the tree !
 */
export default class extends Controller {

    // deckIds from the php session
    static values = { deckIds: Array }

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

        console.log(this.deckIdsValue);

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
                icon: (event) => {
                    if (event.node.statusNodeType) {
                        return null;
                    }
                    return "bi bi-folder";
                },
                init: (event) => {
                    console.log('the_tree_controller.js Init');
                    event.tree.setFocus();

                    // Check the box from the php session
                    this.deckIdsValue.forEach(deckId => {
                        const node = this.tree.findKey(deckId);
                        node?.setSelected(true);
                        // Expand the parent
                        node?.makeVisible({ scrollIntoView: false });
                    });

                    const nbNodeInTree = event.tree.count();
                    const nbNodeSelected = event.tree.getSelectedNodes().length;

                    document.dispatchEvent(new CustomEvent('nav:update', { detail: { nbNodeInTree: nbNodeInTree, nbNodeSelected: nbNodeSelected } }));

                },
                activate: (event) => {
                    const node = event.node;
                    console.log('the_tree_controller.js activate ', node);
                    node.toggleSelected();
                },
                selectMode: "multi",
                select: function (event) {

                    const tabkey = [];
                    event.tree.getSelectedNodes().forEach(node => tabkey.push(node.key));

                    console.log('the_tree_controller.js select ', tabkey);
                    document.dispatchEvent(new CustomEvent('wundertabkey', { detail: { tabkey: JSON.stringify(tabkey) } }));

                    const nbNodeInTree = event.tree.count();
                    const nbNodeSelected = event.tree.getSelectedNodes().length;

                    document.dispatchEvent(new CustomEvent('nav:update', { detail: { nbNodeInTree: nbNodeInTree, nbNodeSelected: nbNodeSelected } }));

                },
            });

        } catch (error) {
            console.error("the_tree_controller.js => Impossible de charger l'arbre :", error);
        }

        this.manageMessage();

    }

    disconnect() {

        document.removeEventListener('tree:delete', this.deleteHandler);
        document.removeEventListener('tree:rename', this.renameHandler);
        document.removeEventListener('tree:add', this.addHandler);

        // Destroy Wunderbaum instance
        if (this.tree) {
            this.tree.destroy();
            this.tree = null;
        }

    }

    /* Process tree:delete event */
    treeDelete(event) {

        console.log("the_tree_controller.js => receive tree:delete event => " + event.detail.key);

        const node = this.tree.findKey(event.detail.key);

        if (node) {
            node.remove();
        }
        this.manageMessage();

        document.dispatchEvent(new CustomEvent('nav:update', { detail: { nbNodeInTree: this.tree.count(), nbNodeSelected: this.tree.getSelectedNodes().length } }));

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

        document.dispatchEvent(new CustomEvent('nav:update', { detail: { nbNodeInTree: this.tree.count(), nbNodeSelected: this.tree.getSelectedNodes().length } }));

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

        document.dispatchEvent(new CustomEvent('nav:update', { detail: { nbNodeInTree: this.tree.count(), nbNodeSelected: this.tree.getSelectedNodes().length } }));

    }

    manageMessage() {

        if (this.tree.root.children.length === 0) {
            document.querySelector('#the-tree').style.display = 'none';
            document.querySelector('#the-message').style.display = 'block';
        } else {
            document.querySelector('#the-tree').style.display = 'block';
            document.querySelector('#the-message').style.display = 'none';
        }

    }

}
