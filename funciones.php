<?php
    $notas = [
        "Ana" => 90,
        "Luis" => 80,
        "Marta" => 70,
    ];

    // Declaración de función con tipado opcional:
    // - int $nota: espera un número entero como parámetro.
    // - : string: indica el tipo de retorno (promete devolver texto; se puede omitir si prefieres).
    function obtenerEstado(int $nota): string {
        // Operador ternario: evalúa la condición y devuelve "Aprobó" o "Reprobó"
        // (equivale a un if ($nota >= 61) { return "Aprobó"; } else { return "Reprobó"; })
        return ($nota >= 61) ? "Aprobó" : "Reprobó";
    }

    // Llama a la función con 90 e imprime el resultado ("Aprobó")
    echo obtenerEstado(90), "<br>";

    // Llama a la función con 45 e imprime el resultado ("Reprobó")
    // Tip: en el navegador saldrán pegados; agrega "<br>" si quieres salto de línea
    echo obtenerEstado(45), "<br>";

    function calcularPromedio(array $notas): float {
        if (count($notas) === 0) {
            return 0.0; // Evita división por cero si el arreglo está vacío
        }

        // array_sum suma todos los valores del arreglo (funciona igual en asociativos)
        return array_sum($notas) / count($notas);
    }

    foreach ($notas as $alumno => $nota) {
        $estado = obtenerEstado($nota);
        echo "$alumno: $nota ($estado) <br>";
    }

    $promedio = calcularPromedio($notas);
    echo "<br>Promedio: " . number_format($promedio, 2);

    