<?php
class Pagina {
    private $idPagina;
    private $tituloPagina;
    private $conteudoPagina;
    private $idUsuario;

    function __construct($idPagina, $tituloPagina, $conteudoPagina, $idUsuario) {
        $this->idPagina = $idPagina;
        $this->tituloPagina = $tituloPagina;
        $this->conteudoPagina = $conteudoPagina;
        $this->idUsuario = $idUsuario;
    }
}
