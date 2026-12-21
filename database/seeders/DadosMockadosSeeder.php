<?php

namespace Database\Seeders;

use App\Enums\EPapel;
use App\Models\Categoria;
use App\Models\Papel;
use App\Models\Produto;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

// Dados fictícios para teste manual dos 4 fluxos principais: categoria, fornecedor,
// cliente e produto — 12 registros em cada um.
//
// Como rodar:
//   php artisan db:seed --class=Database\\Seeders\\DadosMockadosSeeder
//
// Senha de todos os usuários criados aqui: "senha123" (o cast 'hashed' do Usuario
// já faz o hash automaticamente ao salvar).
class DadosMockadosSeeder extends Seeder
{
    public function run(): void
    {
        $papelCliente = Papel::firstOrCreate(['nome' => EPapel::CLIENTE]);
        $papelFornecedor = Papel::firstOrCreate(['nome' => EPapel::FORNECEDOR]);

        $categorias = $this->criarCategorias();
        $this->criarFornecedores($papelFornecedor);
        $this->criarClientes($papelCliente);
        $this->criarProdutos($categorias);
    }

    private function criarCategorias(): array
    {
        $dados = [
            ['nome' => 'Fixação', 'margem_lucro' => 30],
            ['nome' => 'Ferramentas Manuais', 'margem_lucro' => 35],
            ['nome' => 'Ferramentas Elétricas', 'margem_lucro' => 25],
            ['nome' => 'Material Elétrico', 'margem_lucro' => 35],
            ['nome' => 'Equipamentos de Proteção (EPI)', 'margem_lucro' => 40],
            ['nome' => 'Tintas e Vernizes', 'margem_lucro' => 28],
            ['nome' => 'Material Hidráulico', 'margem_lucro' => 32],
            ['nome' => 'Jardinagem', 'margem_lucro' => 38],
            ['nome' => 'Material de Construção', 'margem_lucro' => 20],
            ['nome' => 'Limpeza e Conservação', 'margem_lucro' => 45],
            ['nome' => 'Iluminação', 'margem_lucro' => 33],
            ['nome' => 'Fixadores e Adesivos', 'margem_lucro' => 30],
        ];

        $categorias = [];
        foreach ($dados as $d) {
            $categorias[$d['nome']] = Categoria::firstOrCreate(['nome' => $d['nome']], $d);
        }

        return $categorias;
    }

    private function criarFornecedores(Papel $papel): void
    {
        $dados = [
            ['nome' => 'Parafusos Brasil Ltda', 'documento' => '12.345.678/0001-90', 'email' => 'contato@parafusosbrasil.exemplo', 'telefone' => '(67) 3333-1000', 'endereco' => 'Av. Industrial, 500 - Campo Grande/MS'],
            ['nome' => 'FixaMais Comércio', 'documento' => '23.456.789/0001-01', 'email' => 'vendas@fixamais.exemplo', 'telefone' => '(67) 3333-2000', 'endereco' => 'Rua das Flores, 20 - Dourados/MS'],
            ['nome' => 'Metalúrgica Sul S.A.', 'documento' => '34.567.890/0001-12', 'email' => 'comercial@metsul.exemplo', 'telefone' => '(67) 3333-3000', 'endereco' => 'Rod. BR-163, km 4 - Campo Grande/MS'],
            ['nome' => 'Ferramentas Norte Ltda', 'documento' => '45.678.901/0001-23', 'email' => 'atendimento@fnorte.exemplo', 'telefone' => '(67) 3333-4000', 'endereco' => 'Rua Central, 80 - Três Lagoas/MS'],
            ['nome' => 'Eletro Sul Materiais', 'documento' => '56.789.012/0001-34', 'email' => 'vendas@eletrosul.exemplo', 'telefone' => '(67) 3333-5000', 'endereco' => 'Av. Brasil, 900 - Campo Grande/MS'],
            ['nome' => 'Seguro EPI Distribuidora', 'documento' => '67.890.123/0001-45', 'email' => 'vendas@seguroepi.exemplo', 'telefone' => '(67) 3333-6000', 'endereco' => 'Rua do Comércio, 15 - Corumbá/MS'],
            ['nome' => 'Tintas Pantanal Ltda', 'documento' => '78.901.234/0001-56', 'email' => 'contato@tintaspantanal.exemplo', 'telefone' => '(67) 3333-7000', 'endereco' => 'Av. Mato Grosso, 210 - Campo Grande/MS'],
            ['nome' => 'Hidro Center Distribuição', 'documento' => '89.012.345/0001-67', 'email' => 'comercial@hidrocenter.exemplo', 'telefone' => '(67) 3333-8000', 'endereco' => 'Rua das Garças, 55 - Dourados/MS'],
            ['nome' => 'Jardim Verde Insumos', 'documento' => '90.123.456/0001-78', 'email' => 'vendas@jardimverde.exemplo', 'telefone' => '(67) 3333-9000', 'endereco' => 'Rua das Palmeiras, 300 - Campo Grande/MS'],
            ['nome' => 'Construmax Materiais', 'documento' => '01.234.567/0001-89', 'email' => 'contato@construmax.exemplo', 'telefone' => '(67) 3344-1000', 'endereco' => 'Av. Ernesto Geisel, 1200 - Campo Grande/MS'],
            ['nome' => 'Limpa Tudo Distribuidora', 'documento' => '13.456.789/0001-90', 'email' => 'vendas@limpatudo.exemplo', 'telefone' => '(67) 3344-2000', 'endereco' => 'Rua Bahia, 450 - Campo Grande/MS'],
            ['nome' => 'Luz Forte Iluminação', 'documento' => '24.567.890/0001-01', 'email' => 'comercial@luzforte.exemplo', 'telefone' => '(67) 3344-3000', 'endereco' => 'Av. Costa e Silva, 780 - Campo Grande/MS'],
        ];

        foreach ($dados as $d) {
            Usuario::firstOrCreate(
                ['email' => $d['email']],
                [
                    'nome' => $d['nome'],
                    'documento' => $d['documento'],
                    'senha' => 'senha123',
                    'endereco' => $d['endereco'],
                    'telefone' => $d['telefone'],
                    'papel_id' => $papel->id,
                ]
            );
        }
    }

    private function criarClientes(Papel $papel): void
    {
        $dados = [
            ['nome' => 'Ana Souza', 'documento' => '123.456.789-00', 'email' => 'ana.souza@exemplo.com', 'telefone' => '(67) 99999-0001', 'endereco' => 'Rua das Palmeiras, 100 - Campo Grande/MS'],
            ['nome' => 'Carlos Lima', 'documento' => '234.567.890-11', 'email' => 'carlos.lima@exemplo.com', 'telefone' => '(67) 99999-0002', 'endereco' => 'Rua 7 de Setembro, 45 - Três Lagoas/MS'],
            ['nome' => 'Construtora Pantanal Ltda', 'documento' => '78.901.234/0001-56', 'email' => 'compras@pantanal.exemplo', 'telefone' => '(67) 3321-0000', 'endereco' => 'Av. Afonso Pena, 1500 - Dourados/MS'],
            ['nome' => 'Marina Oliveira', 'documento' => '345.678.901-22', 'email' => 'marina.oliveira@exemplo.com', 'telefone' => '(67) 99999-0003', 'endereco' => 'Rua Pernambuco, 220 - Campo Grande/MS'],
            ['nome' => 'João Pedro Santos', 'documento' => '456.789.012-33', 'email' => 'joao.santos@exemplo.com', 'telefone' => '(67) 99999-0004', 'endereco' => 'Av. Mato Grosso do Sul, 310 - Dourados/MS'],
            ['nome' => 'Beatriz Fernandes', 'documento' => '567.890.123-44', 'email' => 'beatriz.fernandes@exemplo.com', 'telefone' => '(67) 99999-0005', 'endereco' => 'Rua Ceará, 88 - Campo Grande/MS'],
            ['nome' => 'Reforma Fácil Serviços', 'documento' => '12.345.987/0001-11', 'email' => 'contato@reformafacil.exemplo', 'telefone' => '(67) 3322-1111', 'endereco' => 'Rua Rio Branco, 600 - Campo Grande/MS'],
            ['nome' => 'Rafael Almeida', 'documento' => '678.901.234-55', 'email' => 'rafael.almeida@exemplo.com', 'telefone' => '(67) 99999-0006', 'endereco' => 'Rua Piauí, 150 - Corumbá/MS'],
            ['nome' => 'Juliana Costa', 'documento' => '789.012.345-66', 'email' => 'juliana.costa@exemplo.com', 'telefone' => '(67) 99999-0007', 'endereco' => 'Av. Ceará, 920 - Campo Grande/MS'],
            ['nome' => 'Pousada Beira Rio', 'documento' => '98.765.432/0001-22', 'email' => 'contato@beirario.exemplo', 'telefone' => '(67) 3344-5555', 'endereco' => 'Rua das Acácias, 40 - Bonito/MS'],
            ['nome' => 'Eduardo Martins', 'documento' => '890.123.456-77', 'email' => 'eduardo.martins@exemplo.com', 'telefone' => '(67) 99999-0008', 'endereco' => 'Rua Bahia, 75 - Ponta Porã/MS'],
            ['nome' => 'Camila Rodrigues', 'documento' => '901.234.567-88', 'email' => 'camila.rodrigues@exemplo.com', 'telefone' => '(67) 99999-0009', 'endereco' => 'Rua Espírito Santo, 310 - Campo Grande/MS'],
        ];

        foreach ($dados as $d) {
            Usuario::firstOrCreate(
                ['email' => $d['email']],
                [
                    'nome' => $d['nome'],
                    'documento' => $d['documento'],
                    'senha' => 'senha123',
                    'endereco' => $d['endereco'],
                    'telefone' => $d['telefone'],
                    'papel_id' => $papel->id,
                ]
            );
        }
    }

    private function criarProdutos(array $categorias): void
    {
        $dados = [
            ['nome' => 'Parafuso Sextavado M8', 'categoria' => 'Fixação', 'embalagem' => 'Caixa c/ 100 un', 'codigo_barra' => '7891000100011', 'qtde_estoque' => 1240, 'qtde_minima' => 200, 'qtde_maxima' => 3000, 'valor_compra' => 0.70, 'valor_venda' => 0.91],
            ['nome' => 'Arruela Lisa M8', 'categoria' => 'Fixação', 'embalagem' => 'Pacote c/ 200 un', 'codigo_barra' => '7891000100028', 'qtde_estoque' => 150, 'qtde_minima' => 300, 'qtde_maxima' => 4000, 'valor_compra' => 0.15, 'valor_venda' => 0.20],
            ['nome' => 'Martelo Unha 27mm', 'categoria' => 'Ferramentas Manuais', 'embalagem' => 'Unidade', 'codigo_barra' => '7891000100035', 'qtde_estoque' => 60, 'qtde_minima' => 10, 'qtde_maxima' => 150, 'valor_compra' => 18.00, 'valor_venda' => 24.30],
            ['nome' => 'Chave de Fenda 6x100mm', 'categoria' => 'Ferramentas Manuais', 'embalagem' => 'Unidade', 'codigo_barra' => '7891000100042', 'qtde_estoque' => 90, 'qtde_minima' => 20, 'qtde_maxima' => 200, 'valor_compra' => 9.50, 'valor_venda' => 12.83],
            ['nome' => 'Furadeira de Impacto 650W', 'categoria' => 'Ferramentas Elétricas', 'embalagem' => 'Unidade', 'codigo_barra' => '7891000100059', 'qtde_estoque' => 18, 'qtde_minima' => 5, 'qtde_maxima' => 40, 'valor_compra' => 200.00, 'valor_venda' => 250.00],
            ['nome' => 'Esmerilhadeira Angular 4.1/2"', 'categoria' => 'Ferramentas Elétricas', 'embalagem' => 'Unidade', 'codigo_barra' => '7891000100066', 'qtde_estoque' => 25, 'qtde_minima' => 5, 'qtde_maxima' => 60, 'valor_compra' => 145.00, 'valor_venda' => 181.25],
            ['nome' => 'Fita Isolante 20m', 'categoria' => 'Material Elétrico', 'embalagem' => 'Rolo 20 m', 'codigo_barra' => '7891000100073', 'qtde_estoque' => 0, 'qtde_minima' => 20, 'qtde_maxima' => 300, 'valor_compra' => 5.00, 'valor_venda' => 6.75],
            ['nome' => 'Cabo Flexível 2,5mm (100m)', 'categoria' => 'Material Elétrico', 'embalagem' => 'Rolo 100 m', 'codigo_barra' => '7891000100080', 'qtde_estoque' => 40, 'qtde_minima' => 10, 'qtde_maxima' => 100, 'valor_compra' => 180.00, 'valor_venda' => 243.00],
            ['nome' => 'Capacete de Segurança', 'categoria' => 'Equipamentos de Proteção (EPI)', 'embalagem' => 'Unidade', 'codigo_barra' => '7891000100097', 'qtde_estoque' => 75, 'qtde_minima' => 20, 'qtde_maxima' => 150, 'valor_compra' => 30.00, 'valor_venda' => 42.00],
            ['nome' => 'Luva de Raspa de Couro', 'categoria' => 'Equipamentos de Proteção (EPI)', 'embalagem' => 'Par', 'codigo_barra' => '7891000100103', 'qtde_estoque' => 120, 'qtde_minima' => 30, 'qtde_maxima' => 300, 'valor_compra' => 12.00, 'valor_venda' => 16.80],
            ['nome' => 'Tinta Látex Branca 18L', 'categoria' => 'Tintas e Vernizes', 'embalagem' => 'Lata 18 L', 'codigo_barra' => '7891000100110', 'qtde_estoque' => 32, 'qtde_minima' => 5, 'qtde_maxima' => 80, 'valor_compra' => 210.00, 'valor_venda' => 268.80],
            ['nome' => 'Tubo PVC Soldável 25mm (3m)', 'categoria' => 'Material Hidráulico', 'embalagem' => 'Barra 3 m', 'codigo_barra' => '7891000100127', 'qtde_estoque' => 85, 'qtde_minima' => 20, 'qtde_maxima' => 200, 'valor_compra' => 14.00, 'valor_venda' => 18.48],
        ];

        foreach ($dados as $d) {
            $categoria = $categorias[$d['categoria']] ?? null;
            Produto::firstOrCreate(
                ['codigo_barra' => $d['codigo_barra']],
                [
                    'nome' => $d['nome'],
                    'embalagem' => $d['embalagem'],
                    'qtde_estoque' => $d['qtde_estoque'],
                    'codigo_barra' => $d['codigo_barra'],
                    'valor_compra' => $d['valor_compra'],
                    'valor_venda' => $d['valor_venda'],
                    'categoria_id' => $categoria?->id,
                    'qtde_minima' => $d['qtde_minima'],
                    'qtde_maxima' => $d['qtde_maxima'],
                ]
            );
        }
    }
}