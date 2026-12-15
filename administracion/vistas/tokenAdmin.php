<?php
require_once __DIR__ . "/../config/sesion.php";
iniciarSesionImpactoGlobal();

// El panel comprueba este valor antes de aceptar el formulario.
$tokenAdmin = "";
if (isset($_SESSION["tokenAdmin"])) {
    $tokenAdmin = $_SESSION["tokenAdmin"];
}
?>

<input type="hidden" name="tokenAdmin" value="<?php echo $tokenAdmin; ?>">
