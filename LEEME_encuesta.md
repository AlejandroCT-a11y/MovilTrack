# Encuesta de MovilTrack — rama antonio

## 1. Colocar los archivos

Copia el contenido del paquete dentro de `C:/xampp/htdocs/MovilTrack`.

| Archivo | Qué hace |
|---|---|
| `encuesta.php` | Muestra la edad, las aplicaciones de la base de datos y sus horas de uso. |
| `guardar_encuesta.php` | Revisa los datos y guarda la encuesta. |
| `js/encuesta.js` | Valida el formulario y abre el menú en pantallas pequeñas. |
| `css/encuesta.css` | Da colores y acomoda el formulario. |

`encuesta.php` y `guardar_encuesta.php` deben quedar junto a `conexion.php` y `seguridad.php`.
Los archivos PHP existentes del equipo ya vienen en tu rama; este paquete los utiliza.

## 2. Preparar XAMPP

1. Enciende Apache y MySQL en el panel de XAMPP.
2. Abre `http://localhost/phpmyadmin/`.
3. Revisa que exista la base `moviltrack` y las tablas `aplicaciones`, `encuestados` y `respuestas_encuesta`.
4. Si todavía no están creadas, importa el archivo del equipo `base_datos/moviltrack.sql`.

## 3. Abrir y probar la encuesta

Abre esta dirección en el navegador:

`http://localhost/MovilTrack/encuesta.php`

La encuesta es pública. Puedes abrirla directamente sin iniciar sesión.

Prueba con estos datos:

- Edad: 17.
- WhatsApp: 2 horas al día.
- YouTube: 1.5 horas al día.

Presiona **Guardar encuesta**. Debe aparecer **Encuesta guardada. ¡Gracias por participar!**

Después, en phpMyAdmin, abre **Examinar** en `encuestados` y en `respuestas_encuesta`.
Para ese envío debe existir una persona nueva y dos respuestas que compartan su `id_encuestado`.

Prueba también una edad vacía, ninguna aplicación seleccionada y más de 24 horas en una aplicación.
El formulario debe mostrar un mensaje de error.

## 4. Cómo funciona el código

1. `encuesta.php` usa la conexión del equipo para leer las aplicaciones.
2. JavaScript revisa los datos antes de enviar el formulario.
3. `guardar_encuesta.php` vuelve a revisar los datos con PHP.
4. Guarda una fila en `encuestados` y una en `respuestas_encuesta` por cada aplicación seleccionada.
5. Regresa al formulario y muestra el resultado.

Se usa `if` para revisar condiciones y `foreach` para recorrer aplicaciones.
`prepare` y `execute` envían los datos a MySQL usando consultas preparadas, como en el CRUD del equipo.

Las tres instrucciones `beginTransaction`, `commit` y `rollBack` hacen que la persona y sus respuestas se guarden juntas. Si falla una inserción, se cancela ese guardado.

El campo oculto `csrf` utiliza la protección que ya está en `seguridad.php`.

Los límites vienen del SQL del equipo: edad de 1 a 120 y horas de 0 a 24 con hasta dos decimales.
Para que las respuestas sean comparables, este formulario pregunta por un día habitual.

## 5. Subir tu trabajo después de probarlo

Dentro de la carpeta del proyecto, confirma con `git branch --show-current` que estás en `antonio`.
Después ejecuta, uno por uno:

```bash
git add encuesta.php guardar_encuesta.php css/encuesta.css js/encuesta.js LEEME_encuesta.md
git commit -m "Agrego formulario y guardado de encuesta"
git push
```

## Comprobaciones realizadas

Se revisaron la sintaxis de PHP y JavaScript, las validaciones del servidor y la generación del formulario con un catálogo de prueba. También se comprobó que el SQL existente se puede importar en MariaDB.

El guardado completo desde el formulario hacia MySQL todavía debe probarse en tu XAMPP con los pasos anteriores.
