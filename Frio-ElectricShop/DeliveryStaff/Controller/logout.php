<?php

session_start();

unset(
    $_SESSION["delivery_id"],
    $_SESSION["delivery_name"]
);

session_destroy();

header("Location: ../index.php");
exit();

?>
