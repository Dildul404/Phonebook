// detail btn's tabel kontak
const btn = document.querySelectorAll('.btn_detail_kontak');
const popup = document.querySelector('.popup');
const form_popup = document.querySelector('.form-popup');
const confirmationPopup = document.querySelector('.confirmation-popup');
const kontakFotoInput = document.getElementById('foto');
const contactImagePreview = document.getElementById('contactImagePreview');
const kontakDefaultPreview = 'assets/gambar/kontak/guest.png';
let kontakPreviewUrl = null;

if (kontakFotoInput && contactImagePreview) {
    contactImagePreview.src = kontakDefaultPreview;
    contactImagePreview.classList.remove('hidden');

    kontakFotoInput.addEventListener('change', () => {
        const file = kontakFotoInput.files[0];
        if (kontakPreviewUrl) {
            URL.revokeObjectURL(kontakPreviewUrl);
            kontakPreviewUrl = null;
        }

        if (file) {
            kontakPreviewUrl = URL.createObjectURL(file);
            contactImagePreview.src = kontakPreviewUrl;
        } else {
            contactImagePreview.src = kontakDefaultPreview;
        }
    });
}

btn.forEach(e => {
    e.addEventListener('click', () => {
        const nama = e.getAttribute('nama');
        const nomor = e.getAttribute('nomor');
        const alamat = e.getAttribute('data-alamat') || '';
        const foto = e.getAttribute('src-img') || 'assets/gambar/kontak/guest.png';
        const card = popup.children[0];
        const header = card.children[0];
        const content = card.children[1];
        const img = document.createElement('img');
        img.src = foto;
        img.alt = 'Foto kontak';
        img.classList.add('contact-detail-avatar');
        const p = document.createElement('p'); p.textContent = `Nama: ${nama}`;
        const p2 = document.createElement('p'); p2.textContent = `Nomor: ${nomor}`;
        const p3 = document.createElement('p'); p3.textContent = `Alamat: ${alamat}`;

        header.textContent = 'Detail kontak';
        content.textContent = '';
        content.appendChild(img);
        content.appendChild(p);
        content.appendChild(p2);
        content.appendChild(p3);
        content.classList.add('informasi-kontak');
        popup.style.display = 'flex';
    })
});

// login to view detail kontak
try {
    const loginToViewBtn = document.getElementById('login_to_view');
    if (loginToViewBtn) {
        loginToViewBtn.addEventListener('click', () => {
            const content = confirmationPopup.children[0];
            content.children[0].textContent = 'Akses Ditolak!';
            content.children[1].textContent = 'Silakan login terlebih dahulu untuk melihat detail kontak.';
            const loginBtn = content.children[2];
            const cancelBtn = content.children[3];
            loginBtn.textContent = 'Login';
            cancelBtn.textContent = 'Batal';

            // tambah event listener untuk tombol login dan batal
            loginBtn.addEventListener('click', () => {
                window.location.href = 'login.php'; // arahkan ke halaman login
            });

            cancelBtn.addEventListener('click', () => {
                confirmationPopup.style.display = 'none';
            });

            // tampilkan popup
            openConfirmationPopup();
        });
    }
} catch (error) {
    console.error('Error initializing confirmation popup:', error);
}

// open confirmation popup
function openConfirmationPopup() {
    confirmationPopup.style.display = 'flex';
}

// close confirmation popup
function closeConfirmationPopup() {
    confirmationPopup.style.display = 'none';
}

// open regular popup
function openPopup() {
    popup.style.display = 'flex';
}

// close regular popup
function closePopup() {
    popup.style.display = 'none';
    if (form_popup) {
        form_popup.style.display = 'none';
    }
}

// display halaman admin
try {
    // links
    const dashboardLink = document.querySelector('.sidebar a[href="#dashboard"]');
    const kelolaKontakLink = document.querySelector('.sidebar a[href="#kelola-kontak"]');
    const manajemenUsersLink = document.querySelector('.sidebar a[href="#manajemen-users"]');
    // pages
    const dashboardPage = document.querySelector('.dashboard');
    const kelolaKontakPage = document.querySelector('.kelola-kontak');
    const manajemenUsersPage = document.querySelector('.manajemen-users');

    if (dashboardPage.classList.contains('hidden') && kelolaKontakPage.classList.contains('hidden') && manajemenUsersPage.classList.contains('hidden')) {
        // saat pertama kali halaman dimuat, tampilkan dashboard
        dashboardPage.classList.remove('hidden');
        dashboardLink.classList.add('active');
    }

    // event listenner untuk setiap link
    dashboardLink.addEventListener('click', (e) => {
        e.preventDefault();
        // page
        dashboardPage.classList.remove('hidden');
        kelolaKontakPage.classList.add('hidden');
        manajemenUsersPage.classList.add('hidden');
        // link
        dashboardLink.classList.add('active');
        kelolaKontakLink.classList.remove('active');
        manajemenUsersLink.classList.remove('active');
    });

    kelolaKontakLink.addEventListener('click', (e) => {
        e.preventDefault();
        // page
        kelolaKontakPage.classList.remove('hidden');
        dashboardPage.classList.add('hidden');
        manajemenUsersPage.classList.add('hidden');
        // link
        kelolaKontakLink.classList.add('active');
        dashboardLink.classList.remove('active');
        manajemenUsersLink.classList.remove('active');
    });

    manajemenUsersLink.addEventListener('click', (e) => {
        e.preventDefault();
        // page
        manajemenUsersPage.classList.remove('hidden');
        dashboardPage.classList.add('hidden');
        kelolaKontakPage.classList.add('hidden');
        // link
        manajemenUsersLink.classList.add('active');
        dashboardLink.classList.remove('active');
        kelolaKontakLink.classList.remove('active');
    });

    // function untuk mengarahkan ke halaman tertentu berdasarkan cache link

    // kelola kontak
    function kelolaKontak() {
        // link
        kelolaKontakLink.classList.add('active');
        dashboardLink.classList.remove('active');
        manajemenUsersLink.classList.remove('active');
        // page
        kelolaKontakPage.classList.remove('hidden');
        dashboardPage.classList.add('hidden');
        manajemenUsersPage.classList.add('hidden');
    }

    // manajemen users
    function manajemenUsers() {
        // link
        kelolaKontakLink.classList.remove('active');
        dashboardLink.classList.remove('active');
        manajemenUsersLink.classList.add('active');
        // page
        kelolaKontakPage.classList.add('hidden');
        dashboardPage.classList.add('hidden');
        manajemenUsersPage.classList.remove('hidden');
    }

} catch (error) {
    console.log('Error selecting elements:', error);
}

// tambah kontak
try {
    const tambah_kontak = document.getElementById('tambah_kontak_toggle');
    const confirm_form_btn = document.getElementById('confirm_form_btn');
    const existingFotoInput = document.getElementById('existing_foto');

    tambah_kontak.addEventListener('click', () => {
        form_popup.style.display = 'flex';
        if (kontakFotoInput) {
            kontakFotoInput.value = '';
            kontakFotoInput.setAttribute('required', 'required');
        }
        if (existingFotoInput) {
            existingFotoInput.value = '';
        }
        const existingIdInput = form_popup.querySelector('input[name="id"]');
        if (existingIdInput) {
            existingIdInput.remove();
        }
        if (contactImagePreview) {
            contactImagePreview.src = kontakDefaultPreview;
            contactImagePreview.classList.remove('hidden');
        }
    });
} catch (err) {
    console.log(err);
}

// edit kontak
try {
    const edit_toggle = document.querySelectorAll('.kontak-edit-toggle');


    edit_toggle.forEach(element => {
        element.addEventListener('click', () => {
            const nama = element.getAttribute('nama');
            const nomor = element.getAttribute('nomor');
            const alamat = element.getAttribute('data-alamat') || '';
            const foto = element.getAttribute('foto') || kontakDefaultPreview;
            const header = form_popup.children[0].children[0];
            const form = form_popup.children[0].children[1];
            const namaInput = form.querySelector('input[name="nama"]');
            const nomorInput = form.querySelector('input[name="nomor_telepon"]');
            const alamatInput = form.querySelector('[name="alamat"]');
            const tipeInput = form.querySelector('input[name="tipe"]');
            const existingFotoInput = form.querySelector('input[name="existing_foto"]');
            let idInput = form.querySelector('input[name="id"]');
            if (!idInput) {
                idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'id';
                form.appendChild(idInput);
            }
            idInput.value = element.getAttribute('kontak_id');

            header.textContent = 'Edit Kontak';
            namaInput.value = nama;
            nomorInput.value = nomor;
            if (alamatInput) {
                alamatInput.value = alamat;
            }
            tipeInput.value = 'edit';
            if (kontakFotoInput) {
                kontakFotoInput.value = '';
                kontakFotoInput.removeAttribute('required');
            }
            if (existingFotoInput) {
                existingFotoInput.value = foto;
            }
            if (contactImagePreview) {
                contactImagePreview.src = foto;
                contactImagePreview.classList.remove('hidden');
            }
            form_popup.style.display = 'flex';
        })
    });
} catch (err) {
    console.log(err);
}

// delete kontak
try {
    const delete_toggle = document.querySelectorAll('.kontak-delete-toggle');

    delete_toggle.forEach(element => {
        element.addEventListener('click', () => {
            const content = confirmationPopup.children[0];
            content.children[0].textContent = 'Hapus Kontak';
            content.children[1].textContent = 'Apakah Anda yakin ingin menghapus kontak ini?';
            const deleteBtn = content.children[2];
            const cancelBtn = content.children[3];
            deleteBtn.textContent = 'Hapus';
            cancelBtn.textContent = 'Batal';
            deleteBtn.classList.remove('confirm-toggle', 'cancel-toggle');
            deleteBtn.classList.add('cancel-toggle');
            cancelBtn.classList.remove('confirm-toggle', 'cancel-toggle');
            cancelBtn.classList.add('confirm-toggle');

            // tambah event listener untuk tombol hapus dan batal
            deleteBtn.addEventListener('click', () => {
                const kontakId = element.getAttribute('kontak_id');
                // buat form untuk mengirim data ke backend
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'proses.php';
                // tambah tipe input
                const tipeInput = document.createElement('input');
                tipeInput.type = 'hidden';
                tipeInput.name = 'tipe';
                tipeInput.value = 'delete';
                form.appendChild(tipeInput);
                // tambah tabel input
                const tabelInput = document.createElement('input');
                tabelInput.type = 'hidden';
                tabelInput.name = 'tabel';
                tabelInput.value = 'kontak';
                form.appendChild(tabelInput);
                // tambah id kontak input
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'id';
                idInput.value = kontakId;
                form.appendChild(idInput);
                document.body.appendChild(form);
                // kirim form
                form.submit();
            });
            cancelBtn.addEventListener('click', () => {
                confirmationPopup.style.display = 'none';
            });
            openConfirmationPopup();
        })
    });
} catch (err) {
    console.log(err);
}

// delete user

try {
    const delete_toggle = document.querySelectorAll('.user-delete-toggle');

    delete_toggle.forEach(element => {
        element.addEventListener('click', () => {
            const content = confirmationPopup.children[0];
            content.children[0].textContent = 'Hapus User';
            content.children[1].textContent = 'Apakah Anda yakin ingin menghapus user ini?';
            const deleteBtn = content.children[2];
            const cancelBtn = content.children[3];
            deleteBtn.textContent = 'Hapus';
            cancelBtn.textContent = 'Batal';
            deleteBtn.classList.remove('confirm-toggle', 'cancel-toggle');
            deleteBtn.classList.add('cancel-toggle');
            cancelBtn.classList.remove('confirm-toggle', 'cancel-toggle');
            cancelBtn.classList.add('confirm-toggle');

            // tambah event listener untuk tombol hapus dan batal
            deleteBtn.addEventListener('click', () => {
                const userId = element.getAttribute('user_id');
                // buat form untuk mengirim data ke backend
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'proses.php';
                // tambah tipe input
                const tipeInput = document.createElement('input');
                tipeInput.type = 'hidden';
                tipeInput.name = 'tipe';
                tipeInput.value = 'delete';
                form.appendChild(tipeInput);
                // tambah tabel input
                const tabelInput = document.createElement('input');
                tabelInput.type = 'hidden';
                tabelInput.name = 'tabel';
                tabelInput.value = 'users';
                form.appendChild(tabelInput);
                // tambah id kontak input
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'id';
                idInput.value = userId;
                form.appendChild(idInput);
                document.body.appendChild(form);
                // kirim form
                form.submit();
            });
            cancelBtn.addEventListener('click', () => {
                confirmationPopup.style.display = 'none';
            });
            openConfirmationPopup();
        })
    });
} catch (err) {
    console.log(err);
}

// logout confirmation
try {
    const logoutButtons = document.querySelectorAll('.logout-toggle, .admin-logout-toggle');

    if (logoutButtons.length && confirmationPopup) {
        logoutButtons.forEach(button => {
            button.addEventListener('click', (event) => {
                event.preventDefault();
                const targetUrl = button.getAttribute('href');
                const content = confirmationPopup.children[0];
                const confirmBtn = content.children[2];
                const cancelBtn = content.children[3];

                content.children[0].textContent = 'Logout';
                content.children[1].textContent = 'Apakah Anda yakin ingin logout dari akun Anda?';
                confirmBtn.textContent = 'Ya, Logout';
                cancelBtn.textContent = 'Batal';

                confirmBtn.classList.remove('confirm-toggle');
                confirmBtn.classList.add('cancel-toggle');
                cancelBtn.classList.remove('cancel-toggle');
                cancelBtn.classList.add('confirm-toggle');

                confirmBtn.onclick = () => {
                    window.location.href = targetUrl;
                };
                cancelBtn.onclick = () => {
                    confirmationPopup.style.display = 'none';
                };

                openConfirmationPopup();
            });
        });
    }
} catch (error) {
    console.error('Error initializing logout confirmation:', error);
}

// image preview for register page
try {
    const gambarInput = document.getElementById('gambar');
    const imagePreview = document.getElementById('imagePreview');
    const defaultPreview = 'assets/gambar/akun/guest.png';
    let previewUrl = null;

    if (gambarInput && imagePreview) {
        imagePreview.src = defaultPreview;
        imagePreview.classList.remove('hidden');

        gambarInput.addEventListener('change', () => {
            const file = gambarInput.files[0];

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            if (file) {
                previewUrl = URL.createObjectURL(file);
                imagePreview.src = previewUrl;
            } else {
                imagePreview.src = defaultPreview;
            }
        });
    }
} catch (error) {
    console.error('Error initializing image preview:', error);
}