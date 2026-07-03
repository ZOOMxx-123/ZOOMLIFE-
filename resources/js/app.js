import './bootstrap';

// Alpine est fourni par Livewire - ne pas l'importer separement
// Juste ajouter les stores et data apres que Livewire l'ait initialise

document.addEventListener('alpine:init', () => {

    Alpine.store('toast', {
        items: [],
        add(message, type = 'success', duration = 4000) {
            const id = Date.now();
            this.items.push({ id, message, type });
            setTimeout(() => this.remove(id), duration);
        },
        remove(id) {
            this.items = this.items.filter(t => t.id !== id);
        },
    });

    Alpine.data('pomodoro', (taskId = null, duration = 25) => ({
        taskId,
        duration:      duration * 60,
        remaining:     duration * 60,
        running:       false,
        interval:      null,
        get minutes()  { return String(Math.floor(this.remaining / 60)).padStart(2, '0'); },
        get seconds()  { return String(this.remaining % 60).padStart(2, '0'); },
        get progress() { return ((this.duration - this.remaining) / this.duration) * 100; },
        start() {
            if (this.running) return;
            this.running  = true;
            this.interval = setInterval(() => {
                if (this.remaining <= 0) { this.complete(); return; }
                this.remaining--;
            }, 1000);
        },
        pause() { this.running = false; clearInterval(this.interval); },
        stop()  { this.running = false; clearInterval(this.interval); this.remaining = this.duration; },
        complete() {
            this.pause();
            this.remaining = this.duration;
        },
    }));

});