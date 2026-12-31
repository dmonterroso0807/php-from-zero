<?php
    // Arreglo asociativo: guarda pares de "clave => valor"
    // Izquierda (clave): nombre del alumno | Derecha (valor): su nota
    $notes = [
        "Ana" => 90,
        "Luis" => 80,
        "Marta" => 70,
    ];

    $suma = 0;

    /*
     * foreach recorre todo el arreglo automáticamente sin usar contador ($i).
     *
     * Anatomía de: ($notes as $alumno => $nota)
     * - $notes: el arreglo original que vamos a leer.
     * - as: indica que en cada vuelta extraeremos el elemento actual en variables temporales.
     * - $alumno => $nota: "desempaqueta" cada par respetando el mismo orden en que se creó el arreglo.
     *   - Izquierda ($alumno): recibe una copia de la clave (ej. "Ana").
     *   - Derecha ($nota): recibe una copia del valor (ej. 90).
     *
     * (Si solo necesitaras la nota, usarías: foreach ($notes as $nota))
     */
    foreach ($notes as $alumno => $nota) {
        $suma += $nota;

        if ($nota >= 61) {
            $estado = "Aprobó";
        } else {
            $estado = "Reprobó";
        }
        // Muestra la clave y el valor de la vuelta actual, con salto de línea HTML
        // Nota: modificar $alumno o $nota aquí no cambia el arreglo $notes original
        echo "$alumno: $nota ($estado)<br>";
    }

    $cantidad = count($notes);

    if ($cantidad > 0) {
        $promedio = $suma / $cantidad;
        echo "<br>Promedio: " . number_format($promedio, 2);
    } else {
        echo "<br>No hay notas para calcular el promedio.";
    }

    