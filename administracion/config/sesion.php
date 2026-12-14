<?php

function iniciarSesionImpactoGlobal(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        // La copia tiene su propia sesión cuando ambas versiones se usan desde localhost.
        session_name("ImpactoGlobalReorganizado");
        session_start();
    }
}
