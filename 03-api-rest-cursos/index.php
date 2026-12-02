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

if ($metodo === 'GET' && count($caminhoDiv) === 2 && $caminhoDiv[0] === 'cursos') {
    $id = filter_var($caminhoDiv[1], FILTER_VALIDATE_INT);
    if ($id === false) {
        http_response_code(400);
        echo json_encode(['erro' => 'ID inválido']);
        exit;
    }
    foreach ($cursos as $curso) {
        if ($curso['id'] === $id) {
            http_response_code(200);
            echo json_encode($curso);
            exit;
        }
    }
}


if ($metodo === 'POST' && $caminho === '/cursos') {
    $json = file_get_contents('php://input');
    $content = json_decode($json, true);
    if (!is_array($content) || empty(trim($content['titulo'] ?? ''))) {
        http_response_code(422);
        echo json_encode(['erro' => 'O campo titulo e obrigatorio']);
        exit;
    }
    $newcurso = ['id' => 3, 'titulo' => trim($content['titulo'])];
    http_response_code(201);
    header("Location: /cursos/" . $newcurso['id']);
    echo json_encode($newcurso);
    exit;
}

if ($metodo === 'PATCH' && count($caminhoDiv) === 2 && $caminhoDiv[0] === 'cursos') {
    $id = filter_var($caminhoDiv[1], FILTER_VALIDATE_INT);
    if ($id === false) {
        http_response_code(400);
        echo json_encode(['erro' => 'ID inválido']);
        exit;
    }
    foreach ($cursos as $curso) {
        if ($curso['id'] === $id) {
            if (array_key_exists('titulo', $curso)) {
                $json = file_get_contents('php://input');
                $content = json_decode($json, true);
                if (!is_array($content) || empty(trim($content['titulo'] ?? ''))) {
                    http_response_code(422);
                    echo json_encode(['erro' => 'O campo titulo e obrigatorio']);
                    exit;
                }
                $curso['titulo'] = $content['titulo'];
                echo json_encode($curso);
                exit;
            }
        }
    }
}

http_response_code(404);
echo json_encode(['erro' => 'Rota não encontrada']);
