# Auditoría de interfaces secundarias de Kindo

## Alcance

Revisión combinada de claridad visual, flujo y riesgos de accesibilidad en las pantallas restantes del cliente y del prestador. Se usaron cuentas de prueba y datos reales del proyecto. No se modificó la interfaz durante esta auditoría.

## Objetivo del usuario

- Cliente: entender una cotización, decidir qué hacer, consultar órdenes y favoritos y editar sus datos.
- Prestador: entender solicitudes entrantes, seguir cotizaciones y órdenes, leer reseñas y editar el perfil público.

## Fortalezas

- La navegación lateral es consistente y deja claro el rol y la sección activa.
- Los formularios de perfil tienen etiquetas visibles, valores actuales y acciones comprensibles.
- Los estados usan texto además de color.
- Las acciones críticas tienen nombres directos como “Aceptar”, “Rechazar” y “Guardar perfil”.

## Hallazgos prioritarios

### [P1] Las falsas tarjetas perdieron las etiquetas de la tabla

Ubicación: cotizaciones del cliente; solicitudes, cotizaciones y reseñas del prestador.

Evidencia: la implementación oculta el encabezado de la tabla y coloca cada fila dentro de una superficie blanca. El resultado muestra valores sueltos como `#1`, un nombre, un precio y `2 horas`, pero no explica qué representa cada valor.

Impacto: el usuario necesita reconstruir mentalmente la información y puede confundir precio, presupuesto, tiempo o estado.

Recomendación: reemplazar el HTML de tabla por tarjetas semánticas reales. Cada tarjeta debe tener título, subtítulo, bloque de metadatos con etiquetas visibles y una zona de acciones.

### [P1] El contenido se sale de la pantalla del prestador

Ubicación: solicitudes, cotizaciones y reseñas del prestador.

Evidencia: las tarjetas continúan usando el ancho mínimo de las antiguas columnas. Aparece desplazamiento horizontal en toda la página y se cortan estados, acciones, comentarios y fechas.

Impacto: hay información y controles que no se ven sin desplazarse lateralmente; en móvil el problema será mayor.

Recomendación: crear layouts internos con CSS Grid responsivo, usar `minmax(0, 1fr)`, permitir el ajuste de texto y mantener las acciones dentro del ancho del contenedor.

### [P1] Los estados vacíos parecen pantallas incompletas

Ubicación: órdenes del cliente, favoritos del cliente y órdenes del prestador.

Evidencia: después del encabezado queda un área grande totalmente vacía.

Impacto: el usuario no sabe si no existen registros, si hubo un error o si todavía está cargando.

Recomendación: mostrar un estado vacío con icono, explicación y siguiente acción. Ejemplos: “Aún no tienes órdenes”, “Explorar servicios” o “Las órdenes aparecerán cuando una cotización sea aceptada”.

### [P2] Falta una jerarquía clara para decidir sobre una cotización

Ubicación: cotizaciones del cliente.

Evidencia: el monto, la explicación del prestador, el tiempo y el estado tienen un peso visual parecido; Aceptar y Rechazar aparecen al final de una fila muy densa.

Impacto: dificulta comparar y tomar una decisión con confianza.

Recomendación: destacar servicio, prestador y monto; agrupar alcance y tiempo en un bloque secundario; mantener “Aceptar cotización” como acción principal y “Rechazar” como secundaria/destructiva.

### [P2] “Procesada” no explica el siguiente paso

Ubicación: solicitudes del prestador.

Evidencia: una solicitud cotizada termina con el texto “Procesada”, aunque el estado visible es “Cotizada”.

Impacto: el prestador no sabe si puede revisar la propuesta, esperar respuesta o realizar otra acción.

Recomendación: sustituirlo por una acción contextual, por ejemplo “Ver cotización”, y añadir una frase de estado: “Esperando respuesta del cliente”.

### [P2] Los encabezados se repiten y consumen espacio

Ubicación: todas las pantallas revisadas.

Evidencia: la barra superior dice “Mis Cotizaciones” y el contenido repite “Mis cotizaciones” inmediatamente debajo.

Impacto: añade altura sin mejorar la orientación y hace que las pantallas con pocos datos parezcan todavía más vacías.

Recomendación: dejar el título principal dentro del contenido y usar la barra superior para el menú, notificaciones y usuario; o mantener el título superior y convertir el encabezado interior en una descripción breve.

## Riesgos de accesibilidad

- Al ocultar los encabezados de tabla, la relación entre etiqueta y valor deja de ser clara también en el árbol de accesibilidad.
- El desplazamiento horizontal de la página dificulta el uso con teclado, zoom y pantallas pequeñas.
- Los estados vacíos no comunican semánticamente que el resultado es cero.
- Los formularios inspeccionados conservan etiquetas visibles y controles con nombres accesibles; esto es una fortaleza confirmada.
- Las capturas no permiten confirmar por sí solas el orden completo de tabulación, contraste exacto, navegación con lector de pantalla ni comportamiento a 200% de zoom.

## Orden recomendado de corrección

1. Rehacer solicitudes, cotizaciones, órdenes y reseñas como componentes de tarjeta reales.
2. Eliminar el desbordamiento horizontal y verificar escritorio, tableta y móvil.
3. Diseñar estados vacíos con explicación y CTA contextual.
4. Mejorar la jerarquía de cotizaciones y los estados de seguimiento.
5. Simplificar los encabezados duplicados.

## Pasos auditados

1. Cotizaciones del cliente — deficiente: la acción se entiende, pero los datos carecen de etiquetas y están comprimidos.
2. Órdenes del cliente — deficiente: no existe estado vacío.
3. Favoritos del cliente — deficiente: no existe estado vacío.
4. Perfil del cliente — saludable: formulario claro y acción principal visible.
5. Solicitudes del prestador — crítico: contenido cortado, desplazamiento horizontal y contexto insuficiente.
6. Cotizaciones del prestador — deficiente: datos sin etiquetas y estado fuera del área visible.
7. Órdenes del prestador — deficiente: no existe estado vacío.
8. Reseñas del prestador — crítico: comentario y fecha quedan cortados.
9. Perfil del prestador — saludable: contenido comprensible, estado verificado visible y acceso al perfil público.

## Evidencia

Las capturas aceptadas se encuentran en esta misma carpeta, numeradas del `01` al `09`.
