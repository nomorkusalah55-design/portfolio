document.addEventListener('DOMContentLoaded', () => {
    // Menu hamburger di ponsel
    const tombol = document.getElementById('menu-tombol');
    const menu = document.getElementById('menu-mobile');
    tombol?.addEventListener('click', () => menu?.classList.toggle('hidden'));

    // Stiker yang bisa digeser (mouse maupun sentuhan)
    let urutanZ = 10;

    document.querySelectorAll('[data-drag]').forEach((el) => {
        let awalX = 0;
        let awalY = 0;
        let geserX = 0;
        let geserY = 0;
        let menggeser = false;

        el.addEventListener('pointerdown', (e) => {
            menggeser = true;
            awalX = e.clientX;
            awalY = e.clientY;
            el.setPointerCapture(e.pointerId);
            el.classList.add('is-dragging');
            el.style.zIndex = ++urutanZ;
        });

        el.addEventListener('pointermove', (e) => {
            if (!menggeser) return;
            el.style.translate = `${geserX + e.clientX - awalX}px ${geserY + e.clientY - awalY}px`;
        });

        const selesai = (e) => {
            if (!menggeser) return;
            menggeser = false;
            geserX += e.clientX - awalX;
            geserY += e.clientY - awalY;
            el.classList.remove('is-dragging');
        };

        el.addEventListener('pointerup', selesai);
        el.addEventListener('pointercancel', selesai);
    });
});