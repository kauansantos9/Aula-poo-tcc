<?php
class Materia {
    private $idMateria;
    private $nomeMateria;
    private $descricaoMateria;

    function __construct($idMateria, $nomeMateria, $descricaoMateria) {
        $this->idMateria = $idMateria;
        $this->nomeMateria = $nomeMateria;
        $this->descricaoMateria = $descricaoMateria;
    }
}
