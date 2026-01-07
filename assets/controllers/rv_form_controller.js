import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['typeRv', 'prestation', 'specialite'];

    connect() {
        // find the select/input inside the typeRv target if needed
        this.typeRvInput = this.typeRvTarget.querySelector('select, input');
        if (this.typeRvInput) {
            this.typeRvInput.addEventListener('change', () => this.updateVisibility());
        }
        this.updateVisibility();
    }

    updateVisibility() {
        const type = this.typeRvInput ? this.typeRvInput.value : null;
        if (type === 'prestation') {
            this.prestationTarget.style.display = '';
            this.specialiteTarget.style.display = 'none';
        } else if (type === 'consultation') {
            this.prestationTarget.style.display = 'none';
            this.specialiteTarget.style.display = '';
        } else {
            this.prestationTarget.style.display = 'none';
            this.specialiteTarget.style.display = 'none';
        }
    }

    toggleOptions(e) {
        const targetSelector = e.currentTarget.dataset.targetSelector;
        const target = this.element.querySelector(targetSelector);
        if (target) {
            target.style.display = target.style.display === 'none' ? '' : 'none';
        }
    }
}
