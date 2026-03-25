<?php
$titulo = $_POST["titulo"] ?? "Sem titulo";
$data = $_POST["data"] ?? "Sem data";
$local= $_POST["local"] ?? "Sem local";

echo "status: sucesso";
echo "metodo: POST";
echo "tema: Agenda de Eventos dda ETEC";
echo "mensagem: Evento cadastrado com sucesso";

echo json_encode([
    "Titulo recebido" => $titulo,
    "Data recebida" => $data,
    "Local recebido" => $local
]);