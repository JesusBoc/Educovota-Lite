# EducoVota Lite

**EducoVota Lite** es una versión *lightweight* (ligera) y optimizada del sistema de votaciones estudiantiles original. Ha sido reescrita desde cero para ofrecer las funcionalidades esenciales en un paquete extremadamente eficiente y fácil de desplegar.

> **Aviso de Origen:** Este proyecto no es la versión "oficial" de EducoVota. Es un derivado independiente creado con el objetivo de reducir la complejidad y los requisitos de hardware.

## ¿Por qué existe EducoVota Lite? (La Comparativa)

El proyecto **EducoVota original**, creado por **Reinaldo Duque Serna**, es una herramienta potente y completa. Sin embargo, su arquitectura y *stack* tecnológico (basado en Laravel y Filament) están diseñados para entornos que pueden manejar una carga significativa, lo que resulta en un peso considerable.

Decidimos crear **EducoVota Lite** para solucionar un problema específico: **la eficiencia en entornos de bajos recursos.**

Aquí está la diferencia principal:

| Característica | EducoVota (Original) | **EducoVota Lite** (Este Proyecto) |
| :--- | :---: | :---: |
| **Enfoque** | Robusto, con panel administrativo avanzado (Filament). | Esencial, minimalista y rápido. |
| **Peso Total (Aprox.)** | **~1.5 GB** (incluyendo dependencias de backend/frontend). | **~** |
| **Stack** | Laravel + Filament + Robustas dependencias. | PHP Puro + JS Vanila. |
| **Complejidad de Uso** | Requiere conocimientos de configuración de servidores modernos / Portable pesado. | Despliegue sencillo, casi "plug-and-play". |

**EducoVota Lite** toma la **idea, estructura y lógica de negocio** del original, pero reescribe el código para que sea accesible incluso en servidores muy modestos o conexiones a internet lentas.

## Funcionalidades Incluidas

Esta versión se centra en el núcleo de la votación estudiantil:

* Creación de votaciones y listas de candidatos.
* Generación de códigos únicos de votación para estudiantes.
* Interfaz de votación simplificada y rápida.
* Conteo y visualización básica de resultados.
* *(Nota: Se han eliminado características avanzadas del panel administrativo original para mantener la ligereza).*

## Instalación y Despliegue


## Licencia y Créditos

Este software es un derivado del proyecto **EducoVota**, Copyright (C) 2025 **Reinaldo Duque Serna**.

Al igual que el original, **EducoVota Lite** se distribuye bajo la **Licencia Pública General de GNU (GPL v3)**. Esto significa que puedes usarlo, modificarlo y compartirlo libremente, siempre que mantengas esta misma licencia.

Consulta el archivo `LICENSE` para ver el texto completo de la licencia.

---
*Si necesitas la versión completa y robusta con todas las funcionalidades de administración avanzada, te recomendamos visitar el [repositorio original de EducoVota](https://github.com/reinaldodu/educovota).*