# 🐘 php-from-zero

Bitácora personal de aprendizaje en PHP enfocada en sintaxis base, flujo de control, manejo de arreglos, formularios HTTP, validación y POO, partiendo de experiencia previa en **C#/.NET** y **Node.js**.

---

## 🎯 Objetivo

Construir una base sólida en PHP desde cero mediante scripts prácticos, comparando conceptos clave (como el tipado estricto, las funciones de retorno, el manejo de peticiones y el modelado con clases) con lenguajes que ya domino.

---

## 📚 Temas cubiertos hasta ahora

- [x] **Configuración del entorno:** Laravel Herd y ajuste de `php.validate.executablePath` en VS Code.
- [x] **Variables y operadores:** Generación de valores aleatorios con `random_int()`, coerción explícita (`(float)`, `(int)`) y variables _raw_ vs. saneadas.
- [x] **Condicionales:** Estructuras `if / else`, cortocircuito lógico y operador ternario (`? :`).
- [x] **Arreglos asociativos:** Pares `clave => valor` (ej. `$notes = ["Ana" => 90]`).
- [x] **Bucles:** Recorrido de arreglos y colecciones de objetos con `foreach`.
- [x] **Funciones tipadas:** Parámetros tipados (`int`, `array`) y tipos de retorno (`: string`, `: float`).
- [x] **Funciones nativas:** Uso de `count()`, `array_sum()` y `number_format()`.
- [x] **Formularios y seguridad básica:** Flujo `$_SERVER["REQUEST_METHOD"] === "POST"`, claves de `$_POST`, _null coalescing_ (`??`) y escape de salida con `htmlspecialchars()`.
- [x] **Reutilización de código:** Carga de funciones con `require_once` y separación entre definiciones y ejecución.
- [x] **POO en PHP 8+:** Clases, _constructor property promotion_, métodos tipados y arreglos de instancias (`Alumno`).

---

## 🚀 Cómo ejecutar los scripts localmente

### Opción 1: Laravel Herd (recomendado en Windows)

1. Asegúrate de que el proyecto esté en tu carpeta servida por Herd.
2. Abre tu navegador en:
   ```text
   [http://php-from-zero.test/arreglos.php](http://php-from-zero.test/arreglos.php)
   ```
