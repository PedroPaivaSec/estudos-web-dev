<?php

header('Content-Type: application/json');

$cursos = [
    ['id' => 1, 'titulo' => 'Curso bolado do dia'],
    ['id' => 2, 'titulo' => 'Curso de vender curso'],
];

$metodo = $_SERVER['REQUEST_METHOD'];
$caminho = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($metodo === 'GET' && $caminho === '/cursos'){
    echo json_encode($cursos);
    exit;
}

http_response_code(404);
echo json_encode(['erro' => 'Rota não encontrada']);