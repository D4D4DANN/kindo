-- Ejecutar DESPUES de convertir y verificar las contrasenas con password_hash().
ALTER TABLE usuarios ADD CONSTRAINT chk_usuarios_hash
  CHECK (CHAR_LENGTH(password_hash) >= 60 AND
    (LEFT(password_hash,4) IN ('$2y$','$2a$','$2b$') OR LEFT(password_hash,10) = '$argon2id$' OR LEFT(password_hash,9) = '$argon2i$'));

-- Identidades de las relaciones inmutables: impiden que la normalizacion
-- reasigne silenciosamente el historial al editar un servicio o solicitud.
-- Para transferir un servicio se crea otro registro y se inactiva el anterior.
DELIMITER $$
CREATE TRIGGER tr_servicios_propietario_inmutable BEFORE UPDATE ON servicios
FOR EACH ROW
BEGIN
  IF NEW.id_prestador <> OLD.id_prestador THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El propietario del servicio es inmutable; cree otro servicio';
  END IF;
END$$
CREATE TRIGGER tr_solicitudes_relaciones_inmutables BEFORE UPDATE ON solicitudes
FOR EACH ROW
BEGIN
  IF NEW.id_servicio <> OLD.id_servicio OR NEW.id_cliente <> OLD.id_cliente THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Cliente y servicio de la solicitud son inmutables';
  END IF;
END$$
CREATE TRIGGER tr_cotizaciones_solicitud_inmutable BEFORE UPDATE ON cotizaciones
FOR EACH ROW
BEGIN
  IF NEW.id_solicitud <> OLD.id_solicitud THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La solicitud de una cotizacion es inmutable';
  END IF;
END$$
CREATE TRIGGER tr_prestadores_cuenta_inmutable BEFORE UPDATE ON prestadores
FOR EACH ROW
BEGIN
  IF NEW.id_usuario <> OLD.id_usuario THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La cuenta asociada al prestador es inmutable';
  END IF;
END$$
DELIMITER ;
