export class Typewriter {
    constructor(el, options = {}) {
        this.el = el;
        this.text = el.innerText;
        this.el.innerText = '';
        this.speed = options.speed || 50;
        this.cursor = options.cursor || true;
        this.delay = options.delay || 0;

        if (this.cursor) {
            this.el.classList.add('typing-cursor');
        }

        setTimeout(() => this.type(), this.delay);
    }

    type() {
        let i = 0;
        const interval = setInterval(() => {
            if (i < this.text.length) {
                this.el.innerHTML += this.text.charAt(i);
                i++;
            } else {
                clearInterval(interval);
                // Keep cursor blinking for a bit then remove if needed, or keep it.
                // this.el.classList.remove('typing-cursor'); 
            }
        }, this.speed);
    }
}

export function initTypewriters() {
    const elements = document.querySelectorAll('[data-typewriter]');
    elements.forEach((el, index) => {
        new Typewriter(el, {
            speed: 30, // Fast terminal speed
            delay: index * 500 // Staggered start
        });
    });
}
