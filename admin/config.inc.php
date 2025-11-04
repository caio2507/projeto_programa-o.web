<?php
// ARQUIVO DE CONEXÃO: admin/config.inc.php

// 1. Configurações do Banco de Dados
$servidor = "localhost";
$usuario = "root";       // Usuário padrão do MySQL no XAMPP
$senha = "";             // Senha padrão vazia no XAMPP (ajuste se você tiver uma)
$banco = "projeto1";   // Nome do banco de dados que você criou

// 2. Conexão em uma Única Etapa (Recomendado pelo MySQLi)
$conexao = mysqli_connect($servidor, $usuario, $senha, $banco);

// 3. Verificação Robusta de Erros
if (mysqli_connect_errno()) {
    // Se a conexão falhar, exibe o erro e para o script
    die("Falha na conexão com o banco de dados: " . mysqli_connect_error());
}

// 4. Definição do Charset (Crucial para acentos e caracteres especiais)
mysqli_set_charset($conexao, "utf8mb4");
?>