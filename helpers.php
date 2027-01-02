<?php

function obtenerEstado(int $nota): string
{
    // Operador ternario: evalúa la condición y devuelve "Aprobó" o "Reprobó"
    // (equivale a un if ($nota >= 61) { return "Aprobó"; } else { return "Reprobó"; })
    return ($nota >= 61) ? "Aprobó" : "Reprobó";
}
