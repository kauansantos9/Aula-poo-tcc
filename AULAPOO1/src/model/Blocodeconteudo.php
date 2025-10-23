<?php
class Blocodeconteudo {
    private $idBloco;
    private $tipoBloco;
    private $conteudoBloco;
    private $idPagina;

    function __construct($idBloco, $tipoBloco, $conteudoBloco, $idPagina) {
        $this->idBloco = $idBloco;
        $this->tipoBloco = $tipoBloco;
        $this->conteudoBloco = $conteudoBloco;
        $this->idPagina = $idPagina;
    }
}
