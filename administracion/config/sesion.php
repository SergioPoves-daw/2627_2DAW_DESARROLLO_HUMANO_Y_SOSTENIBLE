<?php

// El juego y el panel comparten la sesión y los permisos del usuario.
function iniciarSesionImpactoGlobal()
{
    if (session_status() === PHP_SESSION_NONE) {
        // Evitamos mezclarla con otras aplicaciones instaladas en localhost.
        session_name("ImpactoGlobalReorganizado");
        session_start();
    }
}
