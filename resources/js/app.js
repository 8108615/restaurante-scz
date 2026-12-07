import Alpine from 'alpinejs';
import '@fortawesome/fontawesome-free/css/all.min.css';
import Swal from 'sweetalert2';

window.Alpine = Alpine;
window.Swal = Swal;

window.Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    background: '#1e293b',
    color: '#f8fafc',
});

Alpine.start();
