<?php
/**
 * Funções auxiliares para carregar conteúdos editáveis
 */

require_once "conexao.php";

/**
 * Carrega todos os conteúdos de uma página
 */
function carregarConteudos($pagina) {
    global $conn;
    $conteudos = [];
    
    $stmt = $conn->prepare("SELECT secao, campo, conteudo FROM conteudos_paginas WHERE pagina = ?");
    $stmt->bind_param("s", $pagina);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $conteudos[$row["secao"] . "_" . $row["campo"]] = $row["conteudo"];
    }
    
    return $conteudos;
}

/**
 * Obtém um conteúdo específico
 */
function obterConteudo($conteudos, $secao, $campo, $padrao = "") {
    $chave = $secao . "_" . $campo;
    return isset($conteudos[$chave]) ? $conteudos[$chave] : $padrao;
}

