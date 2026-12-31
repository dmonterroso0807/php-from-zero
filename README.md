# 🐘 php-from-zero

Bitácora personal de aprendizaje en PHP enfocada en sintaxis base, flujo de control, manejo de arreglos y tipado de funciones, partiendo de experiencia previa en **C#/.NET** y **Node.js**.

---

## 🎯 Objetivo

Construir una base sólida en PHP desde cero mediante scripts prácticos, comparando conceptos clave (como el tipado estricto y las funciones de retorno) con lenguajes que ya domino.

---

## 📚 Temas cubiertos hasta ahora

- [x] **Configuración del entorno:** Laravel Herd y ajuste de `php.validate.executablePath` en VS Code.
- [x] **Variables y operadores:** Generación de valores aleatorios con `random_int()`.
- [x] **Condicionales:** Estructuras `if / else` y operador ternario (`? :`).
- [x] **Arreglos asociativos:** Pares `clave => valor` (ej. `$notes = ["Ana" => 90]`).
- [x] **Bucles:** Recorrido de arreglos con `foreach ($notes as $alumno => $nota)`.
- [x] **Funciones tipadas:** Parámetros tipados (`int`, `array`) y tipos de retorno (`: string`, `: float`).
- [x] **Funciones nativas:** Uso de `count()`, `array_sum()` y `number_format()`.

---

## 🚀 Cómo ejecutar los scripts localmente

### Opción 1: Laravel Herd (recomendado en Windows)
1. Asegúrate de que el proyecto esté en tu carpeta servida por Herd.
2. Abre tu navegador en:
   ```text
   http://php-from-zero.test/arreglos.php
   ```
   *(Asegúrate de usar `http://` si aún no tienes certificado SSL/HTTPS local configurado).*

### Opción 2: Servidor integrado de PHP
Desde la terminal, ubicado en la raíz del proyecto, ejecuta:

```bash
php -S localhost:8000
```

Luego abre `http://localhost:8000/arreglos.php` en tu navegador.

### Opción 3: Ejecutar por consola (CLI)
```bash
php arreglos.php
```

---

## 🛠️ Requisitos

- **PHP 8.x+** (incluido en Laravel Herd)
- **Visual Studio Code** (con la ruta de `php.exe` configurada en `settings.json`)

---

## 📁 Estructura del repositorio

```text
php-from-zero/
├── .gitignore
├── arreglos.php   # Práctica de arreglos asociativos, foreach y funciones tipadas
├── funciones.php  # Funciones tipadas y cálculo de estado/promedio
├── index.php      # Punto de entrada / pruebas locales en Herd
└── README.md
```

---

## 📝 Notas

Este repositorio está en constante evolución a medida que avanzo desde los fundamentos hacia desarrollo web y frameworks en PHP.
