<?php

class User
{
    public int $id;
    public string $nome;
    public string $email;
    public string $senha;

    public function __construct(int $id, string $nome, string $email, string $senha)
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->email = $email;
        $this->senha = $senha;
    }
}
