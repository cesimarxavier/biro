/**
 * Lógica de Temporizador para Eventos Singulares
 */
document.addEventListener('DOMContentLoaded', () => {
    const targetBox = document.querySelector('[data-countdown-target]');
    if (!targetBox) return;

    const targetDateIso = targetBox.getAttribute('data-countdown-target');
    const eventDate = new Date(targetDateIso).getTime();

    const dEl = targetBox.querySelector('.countdown-days');
    const hEl = targetBox.querySelector('.countdown-hours');
    const mEl = targetBox.querySelector('.countdown-minutes');
    const sEl = targetBox.querySelector('.countdown-seconds');

    if (!eventDate || isNaN(eventDate)) return;

    const updateCountdown = () => {
        const now = new Date().getTime();
        const distance = eventDate - now;

        if (distance < 0) {
            if (dEl) dEl.textContent = '00';
            if (hEl) hEl.textContent = '00';
            if (mEl) mEl.textContent = '00';
            if (sEl) sEl.textContent = '00';
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        if (dEl) dEl.textContent = days.toString().padStart(2, '0');
        if (hEl) hEl.textContent = hours.toString().padStart(2, '0');
        if (mEl) mEl.textContent = minutes.toString().padStart(2, '0');
        if (sEl) sEl.textContent = seconds.toString().padStart(2, '0');
    };

    updateCountdown();
    setInterval(updateCountdown, 1000);
});