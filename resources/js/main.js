// Hamburger Nav
document.addEventListener('DOMContentLoaded', () => {
    const hamburger = document.getElementById('hamburger');
    const menuIcon = document.getElementById('menu-icon');
    const mobileMenu = document.getElementById('mobile-menu');

    let isOpen = false;

    hamburger.addEventListener('click', (e) => {
        e.stopPropagation(); // Biar gak langsung ketutup pas diklik
        isOpen = !isOpen;

        if (isOpen) {
            // Munculkan menu gaya popup
            mobileMenu.classList.remove('opacity-0', 'scale-90', 'pointer-events-none');
            mobileMenu.classList.add('opacity-100', 'scale-100');

            // Ganti ikon ke close
            menuIcon.classList.replace('ri-menu-4-line', 'ri-close-line');
        } else {
            // Sembunyikan
            mobileMenu.classList.add('opacity-0', 'scale-90', 'pointer-events-none');
            mobileMenu.classList.remove('opacity-100', 'scale-100');

            // Balik ke ikon menu
            menuIcon.classList.replace('ri-close-line', 'ri-menu-4-line');
        }
    });

    document.addEventListener('click', (e) => {
        if (isOpen && !mobileMenu.contains(e.target) && e.target !== hamburger) {
            isOpen = false;
            mobileMenu.classList.add('opacity-0', 'scale-90', 'pointer-events-none');
            menuIcon.classList.replace('ri-close-line', 'ri-menu-4-line');
        }
    });

    const links = mobileMenu.querySelectorAll('a');
    links.forEach(link => {
        link.addEventListener('click', () => {
            isOpen = false;
            mobileMenu.classList.add('opacity-0', 'scale-90', 'pointer-events-none');
            menuIcon.classList.replace('ri-close-line', 'ri-menu-4-line');
        });
    });
});

// Animation on scroll
document.addEventListener('DOMContentLoaded', () => {
  const observerOptions = {
    threshold: 0.15,
    rootMargin: '0px 0px -50px 0px'
  };

  const observer = new IntersectionObserver((entries) => {
    // Kita filter hanya yang sedang masuk ke layar
    const intersectingEntries = entries.filter(entry => entry.isIntersecting);

    intersectingEntries.forEach((entry, index) => {
      // Kasih delay staggered hanya untuk grup yang muncul barengan
      // Ini mencegah elemen di bawah nunggu kelamaan
      setTimeout(() => {
        entry.target.classList.add('active');
        observer.unobserve(entry.target);
      }, index * 100); // 100ms jeda antar kartu
    });
  }, observerOptions);

  const bentoItems = document.querySelectorAll('.bento-reveal');
  bentoItems.forEach((el) => observer.observe(el));
});

// Allert
function showStellarModal() {
    const inputNama = document.getElementById('input-nama').value;
    const inputDurasi = document.getElementById('input-durasi').value;

    const judulBuku = document.getElementById('detail-title').innerText;

    if (!inputNama) {
        alert("Harap masukkan nama lengkap Anda!");
        return;
    }

    const hariIni = new Date();
    const durasiHari = parseInt(inputDurasi);
    const tglKembali = new Date(hariIni);
    tglKembali.setDate(hariIni.getDate() + durasiHari);

    const options = { day: '2-digit', month: 'long', year: 'numeric' };
    const formattedDate = tglKembali.toLocaleDateString('id-ID', options);

    const randomID = "STL-" + Math.random().toString(36).substr(2, 7).toUpperCase();

    document.getElementById('modal-pioneer').innerText = inputNama;
    document.getElementById('modal-buku').innerText = judulBuku;
    document.getElementById('modal-durasi').innerText = inputDurasi + " Hari";
    document.getElementById('modal-kembali').innerText = formattedDate;
    document.getElementById('modal-kode').innerText = randomID;

    const modal = document.getElementById('success-modal-container');
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden'; // Kunci scroll
}

function closeStellarModal() {
    const modal = document.getElementById('success-modal-container');
    modal.classList.add('hidden');
    document.body.style.overflow = 'auto'; // Aktifkan scroll kembali
}
