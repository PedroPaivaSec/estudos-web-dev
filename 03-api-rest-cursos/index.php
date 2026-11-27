<?php

header('Content-Type: application/json');


$cursos = [
    ['id' => 1, 'titulo' => 'Curso bolado do dia'],
    ['id' => 2, 'titulo' => 'Curso de vender curso'],
];

$metodo = $_SERVER['REQUEST_METHOD'];
$caminho = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$caminhoDiv = explode('/', trim($caminho, '/'));

if ($metodo === 'GET' && $caminho === '/cursos') {
    echo json_encode($cursos);
    exit;
}
if (count($caminhoDiv) === 2 && $metodo === 'GET' && $caminhoDiv[0] === 'cursos') {
    $id = filter_var($caminhoDiv[1], FILTER_VALIDATE_INT);
    if ($id === false) {
        http_response_code(400);
        echo json_encode(['erro' => 'ID inválido']);
        exit;
    }
    foreach($cursos as $curso){
        if($curso['id'] === $id){
            http_response_code(200);
            echo json_encode($curso);
            exit;
        }
    }
}

http_response_code(404);
echo json_encode(['erro' => 'Rota não encontrada']);
