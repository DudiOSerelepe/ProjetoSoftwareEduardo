<?php


// CODIGO VELHO //

class BancoVasco {
    private $nome;
    private $clientes = [];
    private $contas = [];
    private $transacoes = [];

    public function __construct(string $nome) {
        $this->nome = $nome;
    }

    // ======================
    // CLIENTES
    // ======================
    public function adicionarCliente(string $nome, string $cpf, string $endereco, string $telefone): void {
        $this->clientes[$cpf] = [
            "nome" => $nome,
            "cpf" => $cpf,
            "endereco" => $endereco,
            "telefone" => $telefone
        ];
    }

    public function buscarCliente(string $cpf): ?array {
        return $this->clientes[$cpf] ?? null;
    }

    public function listarClientes(): array {
        return $this->clientes;
    }

    // ======================
    // CONTAS
    // ======================
    public function abrirConta(string $cpf, string $tipo, float $saldoInicial = 0): ?string {
        if (!isset($this->clientes[$cpf])) {
            return null; // cliente não existe
        }

        $numeroConta = uniqid("conta_");
        $this->contas[$numeroConta] = [
            "numero" => $numeroConta,
            "cpf" => $cpf,
            "tipo" => $tipo, // corrente ou poupanca
            "saldo" => $saldoInicial
        ];
        return $numeroConta;
    }

    public function buscarConta(string $numero): ?array {
        return $this->contas[$numero] ?? null;
    }

    public function listarContas(): array {
        return $this->contas;
    }

    // ======================
    // OPERAÇÕES BANCÁRIAS
    // ======================
    public function depositar(string $numeroConta, float $valor): bool {
        if (!isset($this->contas[$numeroConta])) return false;

        $this->contas[$numeroConta]["saldo"] += $valor;
        $this->registrarTransacao($numeroConta, "Depósito", $valor);
        return true;
    }

    public function sacar(string $numeroConta, float $valor): bool {
        if (!isset($this->contas[$numeroConta])) return false;
        if ($this->contas[$numeroConta]["saldo"] < $valor) return false;

        $this->contas[$numeroConta]["saldo"] -= $valor;
        $this->registrarTransacao($numeroConta, "Saque", $valor);
        return true;
    }

    public function transferir(string $origem, string $destino, float $valor): bool {
        if (!isset($this->contas[$origem]) || !isset($this->contas[$destino])) return false;
        if ($this->contas[$origem]["saldo"] < $valor) return false;

        $this->contas[$origem]["saldo"] -= $valor;
        $this->contas[$destino]["saldo"] += $valor;

        $this->registrarTransacao($origem, "Transferência enviada", $valor);
        $this->registrarTransacao($destino, "Transferência recebida", $valor);

        return true;
    }

    public function consultarSaldo(string $numeroConta): ?float {
        return $this->contas[$numeroConta]["saldo"] ?? null;
    }

    // ======================
    // TRANSAÇÕES
    // ======================
    private function registrarTransacao(string $conta, string $tipo, float $valor): void {
        $this->transacoes[] = [
            "conta" => $conta,
            "tipo" => $tipo,
            "valor" => $valor,
            "data" => date("Y-m-d H:i:s")
        ];
    }

    public function extrato(string $numeroConta): array {
        return array_filter($this->transacoes, fn($t) => $t["conta"] === $numeroConta);
    }
}


// CODIGO NOVO //

<?php

// ======================
// ENTIDADES
// ======================

class Cliente {
    public function __construct(
        public string $nome,
        public string $cpf,
        public string $endereco,
        public string $telefone
    ) {}
}

class Transacao {
    public string $data;

    public function __construct(
        public string $tipo,
        public float $valor
    ) {
        $this->data = date("Y-m-d H:i:s");
    }
}

class Conta {
    private array $transacoes = [];

    public function __construct(
        public string $numero,
        public Cliente $cliente,
        public string $tipo, // corrente ou poupanca
        private float $saldo = 0
    ) {}

    public function depositar(float $valor): void {
        $this->saldo += $valor;
        $this->registrarTransacao("Depósito", $valor);
    }

    public function sacar(float $valor): bool {
        if ($valor > $this->saldo) return false;
        $this->saldo -= $valor;
        $this->registrarTransacao("Saque", $valor);
        return true;
    }

    public function transferir(Conta $destino, float $valor): bool {
        if (!$this->sacar($valor)) return false;
        $destino->depositar($valor);
        $this->registrarTransacao("Transferência enviada", $valor);
        $destino->registrarTransacao("Transferência recebida", $valor);
        return true;
    }

    public function consultarSaldo(): float {
        return $this->saldo;
    }

    public function extrato(): array {
        return $this->transacoes;
    }

    private function registrarTransacao(string $tipo, float $valor): void {
        $this->transacoes[] = new Transacao($tipo, $valor);
    }
}

// ======================
// BANCO
// ======================

class Banco {
    private array $clientes = [];
    private array $contas = [];

    public function __construct(public string $nome) {}

    public function adicionarCliente(Cliente $cliente): void {
        $this->clientes[$cliente->cpf] = $cliente;
    }

    public function buscarCliente(string $cpf): ?Cliente {
        return $this->clientes[$cpf] ?? null;
    }

    public function abrirConta(string $cpf, string $tipo, float $saldoInicial = 0): ?Conta {
        $cliente = $this->buscarCliente($cpf);
        if (!$cliente) return null;

        $numeroConta = uniqid("conta_");
        $conta = new Conta($numeroConta, $cliente, $tipo, $saldoInicial);
        $this->contas[$numeroConta] = $conta;
        return $conta;
    }

    public function buscarConta(string $numero): ?Conta {
        return $this->contas[$numero] ?? null;
    }

    public function listarClientes(): array {
        return array_values($this->clientes);
    }

    public function listarContas(): array {
        return array_values($this->contas);
    }
}
