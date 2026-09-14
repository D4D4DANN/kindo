-- MariaDB 10.4.32. Ejecutar exclusivamente sobre una copia verificada.
-- No incluye USE: el ejecutor selecciona la base destino.
-- DDL con commit implicito: un ROLLBACK NO revierte estos ALTER.
-- Precondiciones, copia y conversion de contrasenas: ejecutar_fase2.php.
SET SESSION sql_mode = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_ZERO_DATE,NO_ZERO_IN_DATE,NO_ENGINE_SUBSTITUTION';

ALTER TABLE usuarios
  CHANGE COLUMN password password_hash VARCHAR(255) NOT NULL,
  ADD CONSTRAINT chk_usuarios_rol CHECK (bandera IN (1,2,3)),
  ADD CONSTRAINT chk_usuarios_estado CHECK (estado IN ('activo','inactivo'));

ALTER TABLE categorias
  ADD CONSTRAINT chk_categorias_estado CHECK (estado IN ('activo','inactivo')),
  ADD INDEX ix_categorias_estado_nombre (estado,nombre_categoria);

ALTER TABLE prestadores
  MODIFY COLUMN radio_cobertura SMALLINT UNSIGNED NOT NULL DEFAULT 15,
  DROP FOREIGN KEY fk_prestadores_usuario,
  ADD CONSTRAINT fk_prestadores_usuario FOREIGN KEY (id_usuario)
    REFERENCES usuarios(id_usuario) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT chk_prestadores_estado CHECK (estado IN ('activo','inactivo')),
  ADD CONSTRAINT chk_prestadores_verificacion CHECK (estado_verificacion IN ('pendiente','verificado','rechazado')),
  ADD INDEX ix_prestadores_publico (estado,estado_verificacion,nombre_comercial);

ALTER TABLE servicios
  ADD CONSTRAINT chk_servicios_precio CHECK (precio_base >= 0),
  ADD CONSTRAINT chk_servicios_estado CHECK (estado IN ('activo','inactivo')),
  ADD CONSTRAINT chk_servicios_modalidad CHECK (modalidad IN ('por_servicio','por_hora','por_proyecto','cotizacion')),
  ADD INDEX ix_servicios_estado_id (estado,id_servicio);

ALTER TABLE solicitudes
  ADD CONSTRAINT chk_solicitudes_presupuesto CHECK (presupuesto IS NULL OR presupuesto >= 0),
  ADD CONSTRAINT chk_solicitudes_estado CHECK (estado IN ('pendiente','en_revision','cotizada','aceptada','cancelada','completada'));

-- Prestador derivado por cotizaciones -> solicitudes -> servicios.
-- La migracion rechaza discrepancias y multiples cotizaciones por solicitud.
ALTER TABLE cotizaciones
  DROP FOREIGN KEY fk_cotizaciones_prestador,
  DROP FOREIGN KEY fk_cotizaciones_solicitud,
  DROP INDEX uq_cotizacion_solicitud_prestador,
  DROP INDEX fk_cotizaciones_prestador,
  DROP COLUMN id_prestador,
  ADD UNIQUE KEY uq_cotizaciones_solicitud (id_solicitud),
  ADD CONSTRAINT fk_cotizaciones_solicitud FOREIGN KEY (id_solicitud)
    REFERENCES solicitudes(id_solicitud) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT chk_cotizaciones_monto CHECK (monto >= 0),
  ADD CONSTRAINT chk_cotizaciones_estado CHECK (estado IN ('enviada','aceptada','rechazada'));

ALTER TABLE ordenes
  ADD CONSTRAINT chk_ordenes_total CHECK (total >= 0),
  ADD CONSTRAINT chk_ordenes_fechas CHECK (fecha_finalizacion IS NULL OR (fecha_inicio IS NOT NULL AND fecha_finalizacion >= fecha_inicio)),
  ADD CONSTRAINT chk_ordenes_estado CHECK (estado IN ('pendiente','en_proceso','completada','cancelada'));

ALTER TABLE resenas
  DROP FOREIGN KEY fk_resenas_servicio,
  ADD INDEX ix_resenas_servicio_estado_calificacion (id_servicio,estado,calificacion),
  DROP INDEX fk_resenas_servicio,
  ADD CONSTRAINT fk_resenas_servicio FOREIGN KEY (id_servicio)
    REFERENCES servicios(id_servicio) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT chk_resenas_estado CHECK (estado IN ('visible','oculta'));

ALTER TABLE comentarios
  ADD INDEX ix_comentarios_servicio_estado_fecha (id_servicio,estado,fecha_registro),
  DROP INDEX fk_comentarios_servicio,
  ADD CONSTRAINT chk_comentarios_estado CHECK (estado IN ('visible','oculto'));

-- favoritos: sin cambios. Su UNIQUE(cliente,servicio) ya cubre su FK cliente.
-- La conversion password_hash a hashes reales se realiza en PHP antes del paso 02.
