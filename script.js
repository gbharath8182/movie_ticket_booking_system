document.addEventListener('DOMContentLoaded', function () {
    const seatBoxes = document.querySelectorAll('.seat-box input');
    const selectedCount = document.getElementById('selectedCount');

    const updateSelectedCount = () => {
        if (!selectedCount) return;
        const count = Array.from(seatBoxes).filter((checkbox) => checkbox.checked).length;
        selectedCount.textContent = count;
    };

    seatBoxes.forEach((checkbox) => {
        checkbox.addEventListener('change', function () {
            const parent = this.closest('.seat-box');
            if (this.checked) {
                parent.classList.add('selected');
            } else {
                parent.classList.remove('selected');
            }
            updateSelectedCount();
        });
        if (checkbox.checked) {
            checkbox.closest('.seat-box')?.classList.add('selected');
        }
    });

    updateSelectedCount();

    // 3D tilt for movie cards
    const cards = document.querySelectorAll('.movie-card');
    cards.forEach((card) => {
        const bounds = () => card.getBoundingClientRect();
        card.addEventListener('mousemove', (e) => {
            const r = bounds();
            const px = (e.clientX - r.left) / r.width;
            const py = (e.clientY - r.top) / r.height;
            const rotateY = (px - 0.5) * 18; // -9..9 deg
            const rotateX = (0.5 - py) * 18; // -9..9 deg
            card.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(0)`;
            const front = card.querySelector('.front');
            const back = card.querySelector('.back');
            if (front) front.style.transform = 'translateZ(28px)';
            if (back) back.style.transform = 'translateZ(12px) rotateY(180deg)';
        });

        card.addEventListener('mouseenter', () => {
            card.style.transition = 'transform 0.05s ease';
        });

        card.addEventListener('mouseleave', () => {
            card.style.transition = 'transform 0.5s cubic-bezier(.2,.9,.2,1)';
            card.style.transform = 'rotateX(0deg) rotateY(0deg)';
            const front = card.querySelector('.front');
            const back = card.querySelector('.back');
            if (front) front.style.transform = '';
            if (back) back.style.transform = '';
        });
    });
});
