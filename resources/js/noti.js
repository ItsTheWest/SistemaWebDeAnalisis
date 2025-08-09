// Funcionalidad de notificaciones: Mostrar u ocultar
const iconoNotificaciones = document.querySelector('#icono-notificaciones');
const notificaciones = document.querySelector('#notificaciones');
iconoNotificaciones.addEventListener('click', function() {
    // Mostrar u ocultar las notificaciones al hacer clic en el ícono
    if (notificaciones.style.display === 'none' || notificaciones.style.display === '') {
        notificaciones.style.display = 'block'; // Mostrar notificaciones
    } else {
        notificaciones.style.display = 'none'; // Ocultar notificaciones
    }
});