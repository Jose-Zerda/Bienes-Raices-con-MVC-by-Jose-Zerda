<fieldset>
    <legend>Información General</legend>

    <label for="titulo">Título:</label>
    <input type="text" id="titulo" name="propiedad[titulo]" placeholder="Título Propiedad" value="<?php echo sani($propiedad->titulo); ?>">
    <!-- Al colocar en el name "propiedad[atrib] lo agrupa en un array con la llave de propiedad -->

    <label for="precio">Precio:</label>
    <input type="number" id="precio" name="propiedad[precio]" placeholder="Precio Propiedad" value="<?php echo sani($propiedad->precio); ?>">

    <label for="imagen">Imagen:</label>
    <input type="file" id="imagen" accept="image/jpeg, image/png" name="propiedad[imagen]">
    <!-- file permite subir archivos. accept permite especificar que tipo de archivo -->

    <?php if ($propiedad->imagen) { ?>
        <img src="/imagenes/<?php echo $propiedad->imagen ?>" class="imagen-small">
    <?php } ?>

    <label for="descripcion">Descripción:</label>
    <textarea id="descripcion" name="propiedad[descripcion]"> <?php echo sani($propiedad->descripcion); ?> </textarea>
</fieldset>

<fieldset>
    <legend>Información Propiedad</legend>

    <label for="habitaciones">Habitaciones:</label>
    <input type="number" id="habitaciones" name="propiedad[habitaciones]" placeholder="Ej: 3" min="1" max="9" value="<?php echo sani($propiedad->habitaciones); ?>">
    <!-- min y max permiten poner un rango de cantidad (1 a 9). step la cantidad que va a saltar -->

    <label for="wc">Baños:</label>
    <input type="number" id="wc" name="propiedad[wc]" placeholder="Ej: 2" min="1" max="9" value="<?php echo sani($propiedad->wc); ?>">

    <label for="estacionamiento">Estacionamiento:</label>
    <input type="number" id="estacionamiento" name="propiedad[estacionamiento]" placeholder="Ej: 1" min="1" max="9" value="<?php echo sani($propiedad->estacionamiento); ?>">
</fieldset>

<fieldset>
    <legend>Vendedor:</legend>
    <label for="vendedor">Vendedor</label>
    <select name="propiedad[vendedoresid]" id="vendedor">
        <option selected value="">-- Seleccione Vendedor</option>
        <?php foreach ($vendedores as $vendedor) { ?>
            <option <?php echo $propiedad->vendedoresid === $vendedor->id ? 'selected' : ''; // Operador Ternario: si el vendedoresid de $propiedad es igual al id del $vendedor sobre el q estamos iterando actualmente, entonces(?) agregar el atrib selected. Caso contrario(:) poner un string vacío. 
                    ?> value="<?php echo sani($vendedor->id); ?>"> <?php echo sani($vendedor->nombre) . " " . sani($vendedor->apellido); ?> </option>
        <?php } ?>
    </select>
</fieldset>