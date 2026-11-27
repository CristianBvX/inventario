# Documentación Oficial — SIE JDRH (Residencia Profesional y Titulación)

Este directorio contiene la totalidad del **Informe Técnico de Residencia Profesional con Opción a Titulación Integral**, estructurado en estricto apego a los lineamientos del **Tecnológico Nacional de México (TecNM)** y a los **Criterios 2025 de la Academia de Ingeniería en Sistemas Computacionales del ITSVA**.

---

## 📁 Estructura de Documentos Generados

| Archivo | Contenido Oficial |
|---|---|
| [ESTRUCTURA_INFORME_TECNICO.md](file:///c:/laragon/www/normall/docs/ESTRUCTURA_INFORME_TECNICO.md) | Esquema general del informe técnico de residencia profesional, con los apartados preliminares, desarrollo, cierre y anexos. |
| [00_PRELIMINARES.md](file:///c:/laragon/www/normall/docs/00_PRELIMINARES.md) | Portada institucional oficial, Portadilla, Hoja de firmas / Dictamen de aprobación, Agradecimientos, Resumen estructurado (Español), Abstract (Inglés), Índice general, Índice de tablas e Índice de figuras. |
| [01_GENERALIDADES_DEL_PROYECTO.md](file:///c:/laragon/www/normall/docs/01_GENERALIDADES_DEL_PROYECTO.md) | Introducción, Descripción formal de la Escuela Normal Juan de Dios Rodríguez Heredia (Misión, visión, organigrama, área de cómputo), Diagnóstico y problemas a resolver, Objetivo general, 8 Objetivos específicos, Justificación multidimensional (Técnica, operativa, social) y Delimitación del alcance. |
| [02_MARCO_TEORICO.md](file:///c:/laragon/www/normall/docs/02_MARCO_TEORICO.md) | Metodología Cascada Iterativa, Patrón arquitectónico MVC, Framework Yii 2.0 (Plantilla avanzada `common`/`backend`/`frontend`, Active Record, Migraciones), Seguridad web y RBAC, Bases de datos relacionales MySQL en 3FN, Motor mPDF, Principios UX/UI y Control de versiones Git. |
| [03_PROCEDIMIENTO_Y_ACTIVIDADES.md](file:///c:/laragon/www/normall/docs/03_PROCEDIMIENTO_Y_ACTIVIDADES.md) | Metodología paso a paso, Cronograma de 10 actividades ejecutadas al 100%, Matrices completas de requerimientos funcionales y no funcionales, Diagramas arquitectónicos y relacionales, Construcción de módulos (Equipos, Asignaciones, Préstamos, Devolución, Bajas, Bitácora central), Capa de reportes y Estrategia de pruebas. |
| [04_RESULTADOS.md](file:///c:/laragon/www/normall/docs/04_RESULTADOS.md) | Pantallas finales operativas del sistema, Catálogo y validación de los 7 reportes dinámicos con salida PDF, Diccionario de datos exhaustivo de las tablas (`equipos`, `prestamos`, `asignacion`, `movimientos_inventario`, `baja_equipo`), Manual de instalación técnica y Manual de usuario operativo. |
| [05_CIERRE_Y_ANEXOS.md](file:///c:/laragon/www/normall/docs/05_CIERRE_Y_ANEXOS.md) | Conclusiones y logro de metas, Recomendaciones y trabajo futuro, Matriz de competencias de ISC desarrolladas (mapeo con 8 asignaturas del plan de estudios), Fuentes bibliográficas en formato APA 7ma edición y Anexos (Migraciones, bitácora de pruebas en navegador y accesos). |
| [RESPUESTAS_INTEGRACION.md](file:///c:/laragon/www/normall/docs/RESPUESTAS_INTEGRACION.md) | Respuestas técnicas para integrar este módulo con otro apartado del mismo sistema: dependencias, PDF, API, migraciones y relaciones de datos. |
| [INFORME_AJUSTES_SEGURIDAD.md](file:///c:/laragon/www/normall/docs/INFORME_AJUSTES_SEGURIDAD.md) | Informe de los controles de acceso y correcciones de integridad aplicados a equipos, bajas y reportes. |

---

## 💡 Cómo trasladar esta documentación a Microsoft Word / PDF

1. **Copiar contenido:** Puedes abrir cada archivo `.md` en cualquier editor (como este IDE, VS Code o el Bloc de Notas) y copiar el texto directamente a tu plantilla oficial de Word del ITSVA.
2. **Tablas e índices:** Todas las tablas y títulos están formateados en Markdown estándar, por lo que Word mantendrá el formato de las tablas automáticamente al pegarlas.
3. **Capturas de pantalla:** Para las figuras mencionadas en el índice (Figura 4.1 a 4.7), puedes capturar las pantallas del sistema en tu navegador ingresando a `http://localhost/normall/backend/web/index.php`.
4. **Firma:** Imprime la hoja de firmas incluida en `00_PRELIMINARES.md` para recabar la rúbrica de tu asesor externo (C. Edgar Manuel Poot Ku) y de tus asesores/revisores del ITSVA.

## Revisión antes de entregar

- Insertar las capturas reales de las interfaces y de los siete PDF en los capítulos de resultados y anexos.
- Confirmar con el formato institucional el logotipo, el texto del encabezado, el tamaño de papel y el orden de columnas del perfil SIGE.
- Ejecutar nuevamente las pruebas desde el entorno final y conservar evidencias fechadas.
- Revisar con el asesor que nombres, fechas, periodos y criterios de evaluación coincidan con el formato oficial del ITSVA.
- La carpeta contiene el informe en Markdown; para entregar un PDF o Word todavía es necesario convertirlo y aplicar la plantilla institucional.
