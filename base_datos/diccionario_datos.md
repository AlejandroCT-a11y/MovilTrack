# Diccionario de datos de MovilTrack

## Base de datos: moviltrack

La base de datos permite almacenar aplicaciones,
encuestados y respuestas sobre el uso del telefono celular.

## Tabla: aplicaciones

Almacena las aplicaciones y su clasificacion.

| Campo | Tipo de dato | Restriccion | Descripcion |
|---|---|---|---|
| id_aplicacion | INT | PK, AUTO_INCREMENT | Identificador de la aplicacion |
| nombre | VARCHAR(100) | NOT NULL, UNIQUE | Nombre de la aplicacion |
| descripcion | VARCHAR(255) | Opcional | Descripcion de la aplicacion |
| categoria | ENUM | NOT NULL | Productiva o No productiva |
| fecha_registro | TIMESTAMP | CURRENT_TIMESTAMP | Fecha de registro |

## Tabla: encuestados

Almacena la informacion de las personas encuestadas.

| Campo | Tipo de dato | Restriccion | Descripcion |
|---|---|---|---|
| id_encuestado | INT | PK, AUTO_INCREMENT | Identificador del encuestado |
| edad | INT | NOT NULL, CHECK 1-120 | Edad del encuestado |
| fecha_registro | TIMESTAMP | CURRENT_TIMESTAMP | Fecha de registro |

## Tabla: respuestas_encuesta

Almacena las respuestas sobre el uso de aplicaciones.

| Campo | Tipo de dato | Restriccion | Descripcion |
|---|---|---|---|
| id_respuesta | INT | PK, AUTO_INCREMENT | Identificador de la respuesta |
| id_encuestado | INT | FK, NOT NULL | Identificador del encuestado |
| id_aplicacion | INT | FK, NOT NULL | Identificador de la aplicacion |
| horas_uso | DECIMAL(4,2) | NOT NULL, CHECK 0-24 | Horas de uso de la aplicacion |
| fecha_encuesta | DATE | NOT NULL | Fecha de la encuesta |

## Relaciones

- aplicaciones y respuestas_encuesta: uno a muchos.
- encuestados y respuestas_encuesta: uno a muchos.

## Simbologia

- PK: Llave primaria.
- FK: Llave foranea.
- NOT NULL: Campo obligatorio.
- UNIQUE: Valor que no puede repetirse.
- AUTO_INCREMENT: Incremento automatico.
- CHECK: Validacion de valores.
- CURRENT_TIMESTAMP: Fecha y hora actual.