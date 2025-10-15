<?php
// @ShaaNewEra
$botToken = "8382250242:AAGxxeUSEKzwrNTRKcB_MdKsyklR9kQpAWQ.";
 $chatId = $_REQUEST["6560017238"];

$link = "https://htrteambd.top/tnl/freemb.php?botToken=$botToken&id=$chatId";

header("Location: $link");
exit();
?>
