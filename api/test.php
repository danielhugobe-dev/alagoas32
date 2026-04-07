<?php
$html = file_get_contents("debitos.php");

// Pega o footer original (a partir de <div class="row" style="margin-top: -20px;  margin-right: 0;"> até o fim da div principal)
if (preg_match("/(<div class=\"row\" style=\"margin-top: -20px;\s*margin-right: 0;\">[\s\S]*?<\/div>\s*<\/div>)\s*<form/is", $html, $m_footer)) {
    file_put_contents("footer.html", $m_footer[1]);
    echo "FOOTER EXTRAIDO\n";
} else {
    echo "FALHA AO EXTRAIR FOOTER\n";
}
?>
