<?php
include_once 'ConexaoBD.php';

$conexao = new ConexaoBD();
$conn = $conexao->conectar();

if($conn) {
    echo "Conexão com MySQL bem-sucedida!";
} else {
    echo "Falha na conexão.";
}
?>
