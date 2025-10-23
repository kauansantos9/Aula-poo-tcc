<?php
class Aluno {
    private $idAluno;
    private $nomeAluno;
    private $emailAluno;
    private $matriculaAluno;

    function __construct($idAluno, $nomeAluno, $emailAluno, $matriculaAluno) {
        $this->idAluno = $idAluno;
        $this->nomeAluno = $nomeAluno;
        $this->emailAluno = $emailAluno;
        $this->matriculaAluno = $matriculaAluno;
    }
}
