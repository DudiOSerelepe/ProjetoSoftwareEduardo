# Projeto SOLID - Banco

Este projeto demonstra a aplicação dos princípios SOLID em PHP, usando um exemplo de sistema bancário com clientes, contas e transações.

---

## Cliente

### a) Classe Original
Na versão original, os clientes eram armazenados como arrays dentro da classe `BancoVasco`:

```php
$this->clientes[$cpf] = [
    "nome" => $nome,
    "cpf" => $cpf,
    "endereco" => $endereco,
    "telefone" => $telefone
];
b) Princípio SOLID Aplicado

SRP (Responsabilidade Única)
A classe Cliente agora armazena apenas os dados do cliente, separando a lógica de contas e transações.

c) Classe Refatorada
class Cliente {
    public function __construct(
        public string $nome,
        public string $cpf,
        public string $endereco,
        public string $telefone
    ) {}
}
Conta
a) Classe Original

As operações de saldo, depósitos, saques e transferências estavam todas misturadas dentro da classe BancoVasco.

b) Princípio SOLID Aplicado

SRP e OCP
A classe Conta gerencia apenas operações de saldo e transações, permitindo futuras extensões sem alterar a classe Banco.

c) Classe Refatorada

class Conta {
    private array $transacoes = [];

    public function __construct(
        public string $numero,
        public Cliente $cliente,
        public string $tipo,
        private float $saldo = 0
    ) {}

    public function depositar(float $valor): void { ... }
    public function sacar(float $valor): bool { ... }
    public function transferir(Conta $destino, float $valor): bool { ... }
    public function consultarSaldo(): float { ... }
    public function extrato(): array { ... }
}
Banco
a) Classe Original

Gerenciava clientes, contas e todas as operações bancárias.

b) Princípio SOLID Aplicado

SRP, LSP
Agora a classe Banco gerencia apenas cadastro e consulta de clientes e contas, respeitando o Princípio da Substituição de Liskov (LSP) ao tratar contas de forma genérica.

c) Classe Refatorada
class Banco {
    private array $clientes = [];
    private array $contas = [];

    public function __construct(public string $nome) {}

    public function adicionarCliente(Cliente $cliente): void { ... }
    public function buscarCliente(string $cpf): ?Cliente { ... }
    public function abrirConta(string $cpf, string $tipo, float $saldoInicial = 0): ?Conta { ... }
    public function buscarConta(string $numero): ?Conta { ... }
    public function listarClientes(): array { ... }
    public function listarContas(): array { ... }
}
Observações

A refatoração visa separar responsabilidades e facilitar manutenção.

É possível estender o sistema para novos tipos de contas ou regras bancárias sem modificar as classes existentes, respeitando o Princípio Aberto/Fechado (OCP).

Cada classe agora possui uma única responsabilidade, seguindo o SRP.