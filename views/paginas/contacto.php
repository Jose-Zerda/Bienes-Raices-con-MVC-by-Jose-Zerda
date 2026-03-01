<main class="contenedor seccion">
    <h1>Contacto</h1>

    <?php if ($mensaje) { ?>
        <p class="alerta exito"> <?php echo $mensaje; ?></p>
    <?php } ?>


    <picture>
        <source srcset="build/img/destacada3.webp" type="image/webp">
        <source srcset="build/img/destacada3.jpg" type="image/jpeg">
        <img loading="lazy" src="build/img/destacada3.jpg" alt="Imagen de Contacto">
    </picture>

    <h2>Complete el formulario de Contacto</h2>

    <form class="formulario" action="/contacto" method="POST">
        <fieldset>
            <legend>Información Personal</legend>

            <!-- Para hacer accesible el sitio usar el for con id para que al hacer click en el label se active el input. El required es para hacer el campo obligatorio -->
            <label for="nombre">Nombre</label>
            <input type="text" placeholder="Nombre" id="nombre" name="contacto[nombre]" required>

            <label for="mensaje">Mensaje:</label>
            <textarea id="mensaje" name="contacto[mensaje]" required></textarea>
        </fieldset>

        <fieldset>
            <legend>Información sobre la Propiedad</legend>

            <label for="opciones">Venta o Compra:</label>
            <select id="opciones" name="contacto[tipo]" required>
                <option value="" disabled selected>-- Seleccionar una opción --</option>
                <!-- disabled y selected permite que sea la primera opción que se vea pero no se va a poder seleccionar -->
                <option value="Compra">Compra</option>
                <!-- El value es lo que se envía al servidor -->
                <option value="Venta">Venta</option>
            </select>

            <label for="presupuesto">Precio o Presupuesto</label>
            <input type="number" placeholder="Precio o Presupuesto" id="presupuesto" name="contacto[precio]" required>
        </fieldset>

        <fieldset>
            <legend>Contacto:</legend>

            <p>Cómo desea ser contactado:</p>

            <div class="forma-contacto">
                <label for="contactar-telefono">Teléfono</label>
                <input type="radio" value="telefono" id="contactar-telefono" name="contacto[contacto]" required>
                <!-- type=radio (radio button) permite seleccionar solo 1 opción. Las opciones deben tener el mismo name. Lo que define q se envía al formulario es el value. Lo mismo es para select -->

                <label for="contactar-email">E-Mail</label>
                <input type="radio" value="email" id="contactar-email" name="contacto[contacto]" required>
            </div>

            <div id="contacto"></div>


        </fieldset>

        <input type="submit" value="Enviar" class="boton-verde">

    </form>

</main>