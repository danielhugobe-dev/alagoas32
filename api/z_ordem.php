<?php
$_GET['placa']='QLF5800';
$_GET['renavam']='01103806413';
ob_start(); include 'debitos.php'; $out=ob_get_clean();
$posDesktop = strpos($out, "id='parcelamento-desktop-wrap'");
$posMobile = strpos($out, "id='parcelamento-mobile-wrap'");
echo (($posDesktop!==false && $posMobile!==false && $posDesktop < $posMobile) ? "ordem_ok\n" : "ordem_fail\n");
?>
