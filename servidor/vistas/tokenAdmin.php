<?php
    if (session_status() === PHP_SESSION_NONE) session_start();
?>

<input type="hidden" name="tokenAdmin" value="<?php echo $_SESSION['tokenAdmin']; ?>">