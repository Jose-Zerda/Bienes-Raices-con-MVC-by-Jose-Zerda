<?php
if (!isset($_SESSION)) {
    session_start(); // Si la sessión no está iniciada la inicia
}

$auth = $_SESSION['login'] ?? false;

if (!isset($inicio)) {
    $inicio = false;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienes Raices</title>
    <link rel="stylesheet" href="../build/css/app.css">
</head>

<body>

    <header class="header <?php echo $inicio ? 'inicio' : ''; // Verifica: si la variable $inicio está definida asigna la clase inicio, caso contrario no muestra nada.
                            ?>">
        <div class="contenedor contenido-header">
            <div class="barra">
                <a href="/">
                    <img src="/build/img/logo.svg" alt="Logotipo de Bienes Raices">
                </a>

                <div class="mobile-menu">
                    <img src="/build/img/barras.svg" alt="Icono Menú Responsive">
                </div>

                <div class="derecha">
                    <img class="dark-mode-boton" src="/build/img/dark-mode.svg" alt="Boton Dark Mode">
                    <nav class="navegacion">
                        <a href="/nosotros">Nosotros</a>
                        <a href="/propiedades">Anuncios</a>
                        <a href="/blog">Blog</a>
                        <a href="/contacto">Contacto</a>
                        <a href="/login">Administrador</a>
                        <?php if ($auth): ?>
                            <a href="/logout">Cerrar Sesión</a>
                        <?php endif; ?>
                    </nav>
                </div>
            </div> <!-- Cierre Barra -->
            <?php if ($inicio) { // Verifica si la variable $inicio está definida y no es null muestra el h1 de abajo.
            ?>
                <h1>Venta de Casas y Departamentos Exclusivos de Lujo</h1>
            <?php } ?>
        </div>
    </header>

    <?php echo $contenido; ?>

    <footer class="footer seccion">
        <div class="contenedor contenedor-footer">
            <nav class="navegacion">
                <a href="/nosotros">Nosotros</a>
                <a href="/anuncios">Anuncios</a>
                <a href="/blog">Blog</a>
                <a href="/contacto">Contacto</a>
            </nav>

        </div>
        <p class="copyright">By JAZ. Todos los Derechos Reservados. <?php echo date('M-Y') ?> &copy;</p>
        <!-- El &copy imprime el logo de Derechos Reservados.
     La función date de PHP obtiene del servidor: y(minusc) últimos dos dígitos del año - Y(Mayusc) los 4 dígitos del año
     m(minusc) el mes en número - M(Mayusc) el mes en letras(3)
     d(minusc) el día en números (1 al 31) - D(Mayusc) el día de la semana en letras(3) -->
    </footer>

    <script src="../build/js/bundle.min.js"></script>
</body>

</html>