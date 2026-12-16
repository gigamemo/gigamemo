import { Controller } from '@hotwired/stimulus';

export default class extends Controller {

    static targets = ['checkBtn', 'actionBtn', 'answer'];

    connect() {

    }

    click() {

        this.answerTarget.classList.toggle('hidden');
        this.actionBtnTarget.classList.remove('hidden');

    }
}
