# Diagrama relacional de MovilTrack

```mermaid
erDiagram
    aplicaciones {
        INT id_aplicacion PK
        VARCHAR nombre
        VARCHAR descripcion
        ENUM categoria
        TIMESTAMP fecha_registro
    }

    encuestados {
        INT id_encuestado PK
        INT edad
        TIMESTAMP fecha_registro
    }

    respuestas_encuesta {
        INT id_respuesta PK
        INT id_encuestado FK
        INT id_aplicacion FK
        DECIMAL horas_uso
        DATE fecha_encuesta
    }

    aplicaciones ||--o{ respuestas_encuesta : tiene
    encuestados ||--o{ respuestas_encuesta : registra
```