<?php
declare(strict_types=1);
 
// 1. SIMULAÇÃO DA ENTRADA DE DADOS (Substitua pelo payload real da sua API)
$jsonEntrada = '{
    "cliente": "Duda Pizetta",
    "email": "duda@email.com",
    "website": "https://meusite.com",
    "idade": "16",
    "data_nascimento": "2026-01-28",
    "data_cadastro": "2026-08-21"
}';
 
// 2. DECODIFICAÇÃO E VALIDAÇÃO DO JSON
$dados = json_decode($jsonEntrada, true);
 
if (json_last_error() !== JSON_ERROR_NONE) {
    header('Content-Type: application/json');
    echo json_encode([
        "status" => "erro",
        "mensagem" => "Falha ao decodificar JSON",
        "detalhe" => json_last_error_msg()
    ]);
    exit;
}
 
// 3. FUNÇÃO AUXILIAR PARA VALIDAÇÃO DE DATAS
function formatDataValida(string $data, string $formato = 'Y-m-d'): bool {
    $dateTime = DateTime::createFromFormat($formato, $data);
    return $dateTime && $dateTime->format($formato) === $data;
}
 
// 4. PROCESSAMENTO E VALIDAÇÃO DOS CAMPOS
$emailValido   = filter_var($dados['email'] ?? '', FILTER_VALIDATE_EMAIL);
$urlValida     = filter_var($dados['website'] ?? '', FILTER_VALIDATE_URL);
$idadeValida   = filter_var($dados['idade'] ?? '', FILTER_VALIDATE_INT, [
    "options" => ["min_range" => 1, "max_range" => 120]
]);
 
$nascimentoValido = formatDataValida($dados['data_nascimento'] ?? '');
$cadastroValido   = formatDataValida($dados['data_cadastro'] ?? '');
 
// 5. MONTAGEM DO RETORNO ESTRUTURADO
$resultado = [
    "status" => "sucesso",
    "cliente" => $dados['cliente'] ?? 'Não informado',
    "validacoes" => [
        "email"           => $emailValido !== false ? $emailValido : "Inválido",
        "website"         => $urlValida !== false ? $urlValida : "Inválido",
        "idade"           => $idadeValida !== false ? "{$idadeValida} anos" : "Inválida",
        "data_nascimento" => $nascimentoValido ? $dados['data_nascimento'] : "Data Inválida",
        "data_cadastro"   => $cadastroValido ? $dados['data_cadastro'] : "Data Inválida"
    ]
];
 
// 6. SAÍDA DA API
header('Content-Type: application/json; charset=utf-8');
echo json_encode($resultado, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);