const tombolMenu = document.querySelector('.tombol-menu');
const menuUtama = document.querySelector('.menu-utama');

tombolMenu.addEventListener('click', function() {
    menuUtama.classList.toggle('buka');
});

document.querySelectorAll('.menu-utama a').forEach(tautan => {
    tautan.addEventListener('click', function() {
        menuUtama.classList.remove('buka');
    });
});

document.querySelectorAll('a[href^="#"]').forEach(tautan => {
    tautan.addEventListener('click', function(e) {
        e.preventDefault();
        const tujuan = document.querySelector(this.getAttribute('href'));
        if (tujuan) {
            window.scrollTo({
                top: tujuan.offsetTop - 70,
                behavior: 'smooth'
            });
        }
    });
});