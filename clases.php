<?php

class Alumno
{
    public function __construct(
        public string $nombre,
        public int $nota,
    ) {}

    public function estado(): string
    {
        return $this->nota >= 61 ? "Aprobó" : "Reprobó";
    }
}

$alumnos = [
    new Alumno("Ana", 50),
    new Alumno("Luis", 80),
    new Alumno("Marta", 70),
];

foreach ($alumnos as $alumno) {
    echo "{$alumno->nombre} ({$alumno->nota}): " . $alumno->estado() . "<br>";
}
