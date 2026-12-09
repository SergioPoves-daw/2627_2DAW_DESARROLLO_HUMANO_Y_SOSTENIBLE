-- Ejecutar una vez en una base existente. Una instalación nueva ya incluye el campo.
USE impacto_global;
ALTER TABLE USUARIOS ADD COLUMN IF NOT EXISTS es_admin BOOLEAN NOT NULL DEFAULT FALSE;

-- Después de crear una cuenta, sustituir el nombre y ejecutar esta línea:
-- UPDATE USUARIOS SET es_admin = TRUE WHERE nombre_usuario = 'mi_usuario';
