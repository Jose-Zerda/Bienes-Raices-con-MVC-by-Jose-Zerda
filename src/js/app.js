document.addEventListener('DOMContentLoaded', function () {

    eventListeners();

    darkMode();

});

function darkMode() {

    // Lee las preferencias de usuario del sistema operativo
    const prefiereDarkMode = window.matchMedia("(prefers-color-scheme: dark)");// Para ver las preferencias del usuario en el sistema operativo (tema oscuro o no).

    if (prefiereDarkMode.matches) {
        document.body.classList.add('dark-mode'); // Si el usuario tiene el modo oscuro como preferencia le aplica al sitio el mismo modo.
    } else {
        document.body.classList.remove('dark-mode'); // Caso contrario la remueve.
    }

    prefiereDarkMode.addEventListener('change', function () { // Si se cambia atomaticamente el modo (modo automatico), ejecuta la función y cambia el modo.
        if (prefiereDarkMode.matches) {
            document.body.classList.add('dark-mode');
        } else {
            document.body.classList.remove('dark-mode');
        }
    });

    const botonDarkMode = document.querySelector('.dark-mode-boton');
    botonDarkMode.addEventListener('click', function () {
        document.body.classList.toggle('dark-mode')
    });
}

function eventListeners() {
    const mobileMenu = document.querySelector('.mobile-menu');

    mobileMenu.addEventListener('click', navegacionResponsive);

    // Muestra campos condicionales (radio-button telefono o mail)
    const metodoContacto = document.querySelectorAll('input[name="contacto[contacto]"]');// Selecciona todos los input que tengan como atrib name contacto[contacto]
    metodoContacto.forEach(input => input.addEventListener('click', mostrarMetodosContacto)) // Itera sobre cada elem aplicandoles el addEventListener, ya que este NO se puede usar con querySelectorAll (éste genera un tipo array (NodeList) con los elem)
}

function navegacionResponsive() {
    const navegacion = document.querySelector('.navegacion');

    navegacion.classList.toggle('mostrar');
}

function mostrarMetodosContacto(e) { // e: evento
    const contactoDiv = document.querySelector('#contacto');
    if (e.target.value === 'telefono') { // Se usa sintaxis de . xq es un objeto
        contactoDiv.innerHTML = `
            <label for="telefono">Teléfono</label>
            <!-- Al colocar type=tel permite que en un dispositivo móvil se muestre solo números -->
            <input type="tel" placeholder="Teléfono" id="telefono" name="contacto[telefono]">
            
            <p>Elija la fecha y la hora para ser contactado:</p>

            <label for="fecha">Fecha:</label>
            <input type="date" id="fecha" name="contacto[fecha]">

            <label for="hora">Hora:</label>
            <!-- min y max permite establecer un rango de horario (9:00 a 18:00 hs) -->
            <input type="time" id="hora" min="09:00" max="18:00" name="contacto[hora]">

        `; // innerHTML inyecta códgo HTML
    } else {
        contactoDiv.innerHTML = `
            <label for="email">E-mail</label>
            <!-- Al colocar type=email permite que en un dispositivo móvil se muestre la @ -->
            <input type="email" placeholder="E-mail" id="email" name="contacto[email]" required>
        
        `;
    }

}