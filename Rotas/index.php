<?php



$metodo = $_SERVER['REQUEST_METHOD'];
$rotas = $_SERVER['REQUEST_URI'];




$eventos = [
    [
        "Identificador" => "01",
        "Nome do evento" => "Velozes e Curiosos 7",
        "Data do evento" => "25/12/2024",
        "Inicio do evento" => "19:00",
        "Fim do evento" => "21:30",
        "Término do evento" => "25/12/2024",
        "Local do evento" => "Santa cruz do Sul - RS",
        "Assento" => "A11",
        "Classificação" => "16 anos",
        "Ingressos" => [
            "Precos" => [
                "Inteiro" => 50.00,
                "Meio" => 25.00
            ],
            "Quantidades" => [
                "Inteiro" => 10,
                "Meio" => 20
            ],
            "Vendidos" => [
                "Inteiro" => 5,
                "Meio" => 8
            ]
        ]
    ],
    [
        "Identificador" => "02",
        "Nome do evento" => "Demon Slayer - Castelo Infinito",
        "Data do evento" => "16/10/2025",
        "Inicio do evento" => "19:30",
        "Fim do evento" => "22:00",
        "Término do evento" => "16/11/2025",
        "Local do evento" => "Vera Cruz - RS",
        "Assento" => "A15",
        "Classificação" => "16 anos",
        "Ingressos" => [
            "Precos" => [
                "Inteiro" => 50.00,
                "Meio" => 25.00
            ],
            "Quantidades" => [
                "Inteiro" => 10,
                "Meio" => 20
            ],
            "Vendidos" => [
                "Inteiro" => 7,
                "Meio" => 12
            ]
        ]
    ],
    [
        "Identificador" => "03",
        "Nome do evento" => "Oppenheimer",
        "Data do evento" => "05/11/2025",
        "Inicio do evento" => "20:00",
        "Fim do evento" => "23:00",
        "Término do evento" => "05/11/2025",
        "Local do evento" => "Santa cruz do Sul - RS",
        "Assento" => "B10",
        "Classificação" => "18 anos",
        "Ingressos" => [
            "Precos" => [
                "Inteiro" => 60.00,
                "Meio" => 30.00
            ],
            "Quantidades" => [
                "Inteiro" => 15,
                "Meio" => 25
            ],
            "Vendidos" => [
                "Inteiro" => 9,
                "Meio" => 14
            ]
        ]
    ]
];


if (
    isset($_GET['comprar']) &&
    isset($_GET['evento']) &&
    isset($_GET['tipo']) &&
    isset($_GET['quantidade'])
) {
    $idEvento = $_GET['evento'];
    $tipoIngresso = $_GET['tipo'];
    $quantidade = intval($_GET['quantidade']);
    $eventoEncontrado = false;

    foreach ($eventos as &$evento) {
        if ($evento['Identificador'] === $idEvento) {
            $eventoEncontrado = true;

          
            if (!isset($evento['Ingressos']['Quantidades'][$tipoIngresso])) {
                http_response_code(400);
                header('Content-Type: application/json');
                echo json_encode(["erro" => "Tipo de ingresso inválido."]);
                exit;
            }

         
            $disponivel = $evento['Ingressos']['Quantidades'][$tipoIngresso] - $evento['Ingressos']['Vendidos'][$tipoIngresso];
            if ($quantidade <= 0) {
                http_response_code(400);
                header('Content-Type: application/json');
                echo json_encode(["erro" => "Quantidade inválida."]);
                exit;
            }
            if ($quantidade > $disponivel) {
                http_response_code(400);
                header('Content-Type: application/json');
                echo json_encode(["erro" => "Quantidade solicitada maior que a disponível."]);
                exit;
            }

          
            $evento['Ingressos']['Vendidos'][$tipoIngresso] += $quantidade;

            
            header('Content-Type: application/json');
            echo json_encode($evento, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            exit;
        }
    }

    if (!$eventoEncontrado) {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(["erro" => "Evento não encontrado."]);
        exit;
    }
}


foreach ($eventos as $index => $evento) {
    echo "<h1>Informações do Filme " . ($index + 1) . "</h1>";
    echo "<ul>";
    foreach ($evento as $chave => $valor) {
        if ($chave !== "Ingressos") {
            echo "<li><strong>$chave:</strong> $valor</li>";
        }
    }
    echo "</ul>";

    echo "<h2>Preços dos Ingressos</h2>";
    echo "<ul>";
    foreach ($evento["Ingressos"]["Precos"] as $tipo => $preco) {
        echo "<li><strong>$tipo:</strong> R$ " . number_format($preco, 2, ',', '.') . "</li>";
    }
    echo "</ul>";

    echo "<h2>Quantidade de Ingressos Disponíveis</h2>";
    echo "<ul>";
    foreach ($evento["Ingressos"]["Quantidades"] as $tipo => $quantidade) {
        $disponivel = $quantidade - $evento["Ingressos"]["Vendidos"][$tipo];
        echo "<li><strong>$tipo:</strong> $disponivel</li>";
    }
    echo "</ul>";

    echo "<h2>Quantidade de Ingressos Vendidos</h2>";
    echo "<ul>";
    foreach ($evento["Ingressos"]["Vendidos"] as $tipo => $vendidos) {
        echo "<li><strong>$tipo:</strong> $vendidos</li>";
    }
    echo "</ul>";
}
?>

