<?php

setcookie("a_commente", "", time() - 3600);
setcookie("contenu_commentaire", "", time() - 3600);

header("Location: commentaire.php");
exit();
?>