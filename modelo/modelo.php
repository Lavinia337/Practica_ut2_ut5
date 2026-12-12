<?php

class Modelo {

    protected string $archivo;

    public function __construct(string $archivo) {

        $this->archivo = $archivo;

    }

    public function leer(): array {

        return [];

    }

}

?>
