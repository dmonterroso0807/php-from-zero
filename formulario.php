<!-- Formulario HTML que envía los datos por POST a este mismo archivo (al no tener atributo action) -->
<form method="POST">
    <!-- Campo de texto; el atributo name="nombre" define la clave que llegará en $_POST["nombre"] -->
    Nombre: <input type="text" name="nombre" required>
    Nota: <input type="number" name="nota" min="0" max="100" required>
    <!-- Botón que dispara el envío del formulario al servidor -->
    <button type="submit">Enviar</button>
</form>

<?php
/*
 * Notas de lo que preguntaste sobre este formulario:
 * - Por qué existe el if: en la primera visita la petición es GET (solo ver), y al pulsar
 *   "Enviar" pasa a ser POST; así evitamos ejecutar el bloque o mostrar errores antes de tiempo.
 * - Por qué "nombre" en $_POST["nombre"]: es un arreglo asociativo cuya llave sale directamente
 *   del atributo name="nombre" del <input>; si cambias el name en HTML, debes cambiar la clave aquí.
 * - Por qué ?? "": operador null coalescing; da un valor por defecto ("") si la clave no existe
 *   o viene vacía/nula para evitar warnings.
 * - Por qué htmlspecialchars(): escapa caracteres especiales (<, >, ", ', &) para mitigar XSS
 *   y que el navegador no ejecute código inyectado.
 */

// Reutiliza la función tipada de tu archivo helpers.php (ajusta la ruta si cambia)
require_once __DIR__ . "/helpers.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Obtiene $_POST["nombre"] (o "" si falta) y limpia caracteres HTML antes de imprimir
    $nombre = htmlspecialchars($_POST["nombre"] ?? "");
    $notaRaw = $_POST["nota"] ?? null;

    if (!is_numeric($notaRaw) || (float) $notaRaw < 0 || (float) $notaRaw > 100) {
        echo "La nota debe ser un número entre 0 y 100.";
    } else {
        $nota = (int) $notaRaw;
        $estado = obtenerEstado($nota);
        echo "Hola, $nombre. Tu nota es $nota y tu estado es: $estado.";
    }
}
