document.addEventListener('DOMContentLoaded', function () {
    const track = document.getElementById('topCatTrack');
    const prevBtn = document.getElementById('topCatPrev');
    const nextBtn = document.getElementById('topCatNext');

    if (!track) return;

    // ১. অ্যারো বাটনে ক্লিক করলে স্ক্রল হবে
    if (prevBtn && nextBtn) {
        prevBtn.addEventListener('click', () => {
            track.scrollBy({ left: 220, behavior: 'smooth' }); 
        });

        nextBtn.addEventListener('click', () => {
            track.scrollBy({ left: -220, behavior: 'smooth' });
        });
    }

    let isDown = false;
    let startX;
    let scrollLeft;
    let isDragged = false;

    track.addEventListener('mousedown', (e) => {
        isDown = true;
        isDragged = false;
        track.classList.add('dragging');
        startX = e.pageX - track.offsetLeft;
        scrollLeft = track.scrollLeft;
    });

    track.addEventListener('mouseleave', () => {
        isDown = false;
        track.classList.remove('dragging');
    });

    track.addEventListener('mouseup', () => {
        isDown = false;
        track.classList.remove('dragging');
    });

    track.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - track.offsetLeft;
        const walk = (x - startX) * 1.5;
        if (Math.abs(walk) > 5) {
            isDragged = true;
        }
        track.scrollLeft = scrollLeft - walk;
    });

    track.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', (e) => {
            if (isDragged) {
                e.preventDefault();
            }
        });
    });
});