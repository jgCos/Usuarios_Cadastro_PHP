<?php

require_once 'User.php';
require_once 'Validator.php';

class UserManager
{
    private array $usuarios = [];
    private int $nextId = 1;

    public function __construct()
    {
        
        $this->usuarios[] = new User(
            $this->nextId++,
            'Carlos',
            'carlos00011@gmail.com',
            password_hash('Senha123', PASSWORD_DEFAULT)
        );
        $this->usuarios[] = new User(
            $this->nextId++,
            'Ana',
            'ana4448123@gmail.com',
            password_hash('Senha456', PASSWORD_DEFAULT)
        );
    }

    public function cadastrar(string $nome, string $email, string $senha): string
    {
        if (!Validator::validarEmail($email)) {
            return "E-mail inválido.";
        }

        if (!$this->emailDisponivel($email)) {
            return "E-mail já está em uso.";
        }

        if (!Validator::validarSenhaForte($senha)) {
            return "Senha fraca. Use ao menos 8 caracteres, 1 número e 1 maiúscula.";
        }

        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $this->usuarios[] = new User($this->nextId++, $nome, $email, $hash);

        return "Usuário cadastrado com sucesso!";
    }

    public function login(string $email, string $senha): string
    {
        foreach ($this->usuarios as $usuario) {
            if ($usuario->email === $email && password_verify($senha, $usuario->senha)) {
                return "Login bem-sucedido! Bem-vindo, {$usuario->nome}.";
            }
        }
        return "Credenciais inválidas.";
    }

    public function resetSenha(int $id, string $novaSenha): string
    {
        foreach ($this->usuarios as $usuario) {
            if ($usuario->id === $id) {
                if (!Validator::validarSenhaForte($novaSenha)) {
                    return "Senha inválida. Use ao menos 8 caracteres, 1 número e 1 maiúscula.";
                }
                $usuario->senha = password_hash($novaSenha, PASSWORD_DEFAULT);
                return "Senha alterada com sucesso!";
            }
        }
        return "Usuário não encontrado.";
    }

    private function emailDisponivel(string $email): bool
    {
        foreach ($this->usuarios as $usuario) {
            if ($usuario->email === $email) {
                return false;
            }
        }
        return true;
    }

    public function listarUsuarios(): void
    {
        foreach ($this->usuarios as $usuario) {
            echo "ID: {$usuario->id} | Nome: {$usuario->nome} | Email: {$usuario->email}<br>";
        }
    }
}
