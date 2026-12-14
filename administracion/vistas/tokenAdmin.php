<?php
    require_once __DIR__ . "/../config/sesion.php";
    iniciarSesionImpactoGlobal();
?>

<input type="hidden" name="tokenAdmin" value="<?php echo $_SESSION['tokenAdmin'] ?? ''; ?>">