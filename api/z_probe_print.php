<?php
$res = file_get_contents('http://localhost/AL/api.php?placa=KMB6937&renavam=940961539');
echo (strpos($res,'chamarImpressaoParcela(')!==false ? "tem_print\n" : "sem_print\n");
if (preg_match('/chamarImpressaoParcela\("([^"]+)"\)/', $res, $m)) {
  echo "param=" . substr($m[1],0,40) . "...\n";
}
if (preg_match('/"token"\s*:\s*"([a-f0-9]+)"/i', $res, $t)) {
  echo "token=" . substr($t[1],0,20) . "...\n";
} else {
  echo "sem_token_json\n";
}
?>
