<?php
class Tarefa {
    private $idTarefa;
    private $tituloTarefa;
    private $descricaoTarefa;
    private $idAluno;

    function __construct($idTarefa, $tituloTarefa, $descricaoTarefa, $idAluno) {
        $this->idTarefa = $idTarefa;
        $this->tituloTarefa = $tituloTarefa;
        $this->descricaoTarefa = $descricaoTarefa;
        $this->idAluno = $idAluno;
    }
}
