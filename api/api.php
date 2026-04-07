<?php
error_reporting(0);
ini_set('display_errors', 0);
date_default_timezone_set('America/Sao_Paulo');
header('Content-Type: application/json; charset=UTF-8');
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");

// 1. Tenta ler o JSON do corpo da requisição (POST)
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// 2. Se não for JSON, tenta ler da URL (GET)
if (!$data) {
    $data = [
        'placa' => $_GET['placa'] ?? null,
        'renavam' => $_GET['renavam'] ?? null
    ];
}

// 3. Validação final
if (empty($data['placa']) || empty($data['renavam'])) {
    echo json_encode(['success' => false, 'message' => 'Dados inválidos. Envie placa e renavam via POST JSON ou URL GET.']);
    exit;
}

$placa = strtoupper(trim($data['placa']));
$renavam = trim($data['renavam']);


$url = "https://ipvaonline.sefaz.al.gov.br/consultas.php";

// Dados reais
$renavam1 = $renavam;
$placa1   = $placa;
$token   = ""; // pode tentar vazio, mas o site pode exigir captcha

// 🔥 Geração EXATA igual ao JavaScript
$json = '{ "renavam" : "' . $renavam1 . '", "placa" : "' . $placa1 . '", "token" : "' . $token . '" }';
$parametros = base64_encode($json);

// POST fields
$postFields = [
    "sltAno"     => "AT",
    "txtRenavam" => $renavam,
    "txtPlaca"   => $placa,
    "token"      => $token,
    "action"     => "submit",
    "parametros" => $parametros
];

$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_CUSTOMREQUEST => "POST",
    CURLOPT_POSTFIELDS => http_build_query($postFields),

    // 🔥 IMPORTANTE: manter sessão (alguns sites exigem)
    CURLOPT_COOKIEJAR => __DIR__ . '/cookies.txt',
    CURLOPT_COOKIEFILE => __DIR__ . '/cookies.txt',

    CURLOPT_HTTPHEADER => [
        "Content-Type: application/x-www-form-urlencoded",
        "Origin: https://ipvaonline.sefaz.al.gov.br",
        "Referer: https://ipvaonline.sefaz.al.gov.br/",
        "User-Agent: Mozilla/5.0 (Linux; Android 6.0; Nexus 5) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Mobile Safari/537.36",
        "Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8",
        "Accept-Language: pt-BR,pt;q=0.9,en-US;q=0.8,en;q=0.7"
    ],
]);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo 'Erro: ' . curl_error($ch);
} else {
    echo $response;
}

curl_close($ch);
?>
