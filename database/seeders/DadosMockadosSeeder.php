<?php

namespace Database\Seeders;

use App\Enums\EPapel;
use App\Models\Categoria;
use App\Models\Papel;
use App\Models\Produto;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DadosMockadosSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $papelCliente = Papel::firstOrCreate([
                'nome' => EPapel::CLIENTE,
            ]);

            $papelFornecedor = Papel::firstOrCreate([
                'nome' => EPapel::FORNECEDOR,
            ]);

            $categorias = $this->criarCategorias();

            $this->criarFornecedores($papelFornecedor);
            $this->criarClientes($papelCliente);
            $this->criarProdutos($categorias);
            $this->criarFormasPagamento();
        });
    }

    private function criarCategorias(): array
    {
        $dados = [
            ['nome' => 'Fixação', 'margem_lucro' => 30],
            ['nome' => 'Ferramentas Manuais', 'margem_lucro' => 35],
            ['nome' => 'Ferramentas Elétricas', 'margem_lucro' => 25],
            ['nome' => 'Material Elétrico', 'margem_lucro' => 35],
            ['nome' => 'Material Hidráulico', 'margem_lucro' => 32],
        ];

        $categorias = [];

        foreach ($dados as $d) {
            $categorias[$d['nome']] = Categoria::firstOrCreate(
                ['nome' => $d['nome']],
                $d
            );
        }

        return $categorias;
    }

    private function criarFornecedores(Papel $papel): void
    {
        $dados = [
            [
                'nome' => 'Parafusos Brasil Ltda',
                'documento' => '12.345.678/0001-90',
                'email' => 'contato@parafusosbrasil.com',
                'telefone' => '(67) 3333-1000',
                'endereco' => 'Av. Industrial, 500 - Campo Grande/MS',
            ],
            [
                'nome' => 'Eletro Center Distribuidora',
                'documento' => '23.456.789/0001-01',
                'email' => 'vendas@eletrocenter.com',
                'telefone' => '(67) 3333-2000',
                'endereco' => 'Rua das Indústrias, 250 - Dourados/MS',
            ]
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
            [
                'nome' => 'Ana Souza',
                'documento' => '123.456.789-00',
                'email' => 'ana.souza@exemplo.com',
                'telefone' => '(67) 99999-0001',
                'endereco' => 'Rua das Palmeiras, 100 - Campo Grande/MS',
            ]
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
            [
                'nome' => 'Parafuso Sextavado M8',
                'categoria' => 'Fixação',
                'embalagem' => 'Caixa c/ 100 un',
                'codigo_barra' => '7891000100011',
                'qtde_estoque' => 1240,
                'qtde_minima' => 200,
                'qtde_maxima' => 3000,
                'valor_compra' => 0.70,
                'valor_venda' => 0.91,
            ],
            [
                'nome' => 'Arruela Lisa M8',
                'categoria' => 'Fixação',
                'embalagem' => 'Pacote c/ 200 un',
                'codigo_barra' => '7891000100028',
                'qtde_estoque' => 150,
                'qtde_minima' => 300,
                'qtde_maxima' => 4000,
                'valor_compra' => 0.15,
                'valor_venda' => 0.20,
            ],
            [
                'nome' => 'Martelo Unha 27mm',
                'categoria' => 'Ferramentas Manuais',
                'embalagem' => 'Unidade',
                'codigo_barra' => '7891000100035',
                'qtde_estoque' => 60,
                'qtde_minima' => 10,
                'qtde_maxima' => 150,
                'valor_compra' => 18.00,
                'valor_venda' => 24.30,
            ],
            [
                'nome' => 'Furadeira de Impacto 650W',
                'categoria' => 'Ferramentas Elétricas',
                'embalagem' => 'Unidade',
                'codigo_barra' => '7891000100059',
                'qtde_estoque' => 18,
                'qtde_minima' => 5,
                'qtde_maxima' => 40,
                'valor_compra' => 200.00,
                'valor_venda' => 250.00,
            ],
            [
                'nome' => 'Fita Isolante 20m',
                'categoria' => 'Material Elétrico',
                'embalagem' => 'Rolo 20 m',
                'codigo_barra' => '7891000100073',
                'qtde_estoque' => 0,
                'qtde_minima' => 20,
                'qtde_maxima' => 300,
                'valor_compra' => 5.00,
                'valor_venda' => 6.75,
            ],
            [
                'nome' => 'Tubo PVC Soldável 25mm',
                'categoria' => 'Material Hidráulico',
                'embalagem' => 'Barra 3 m',
                'codigo_barra' => '7891000100127',
                'qtde_estoque' => 85,
                'qtde_minima' => 20,
                'qtde_maxima' => 200,
                'valor_compra' => 14.00,
                'valor_venda' => 18.48,
            ],
        ];

        foreach ($dados as $d) {
            $categoria = $categorias[$d['categoria']] ?? null;

            Produto::firstOrCreate(
                ['codigo_barra' => $d['codigo_barra']],
                [
                    'nome' => $d['nome'],
                    'embalagem' => $d['embalagem'],
                    'qtde_estoque' => $d['qtde_estoque'],
                    'valor_compra' => $d['valor_compra'],
                    'valor_venda' => $d['valor_venda'],
                    'categoria_id' => $categoria?->id,
                    'qtde_minima' => $d['qtde_minima'],
                    'qtde_maxima' => $d['qtde_maxima'],
                ]
            );
        }
    }

    private function criarFormasPagamento(): void
    {
        $formas = [
            [
                'descricao' => 'À vista',
                'numero_parcelas' => 1,
                'itens' => [
                    ['porcentagem' => 100, 'dia' => 0],
                ],
            ],
            [
                'descricao' => 'PIX',
                'numero_parcelas' => 1,
                'itens' => [
                    ['porcentagem' => 100, 'dia' => 0],
                ],
            ],
            [
                'descricao' => 'Cartão de crédito 3x',
                'numero_parcelas' => 3,
                'itens' => [
                    ['porcentagem' => 34, 'dia' => 30],
                    ['porcentagem' => 33, 'dia' => 60],
                    ['porcentagem' => 33, 'dia' => 90],
                ],
            ],
            [
                'descricao' => 'Boleto 30/60 dias',
                'numero_parcelas' => 2,
                'itens' => [
                    ['porcentagem' => 50, 'dia' => 30],
                    ['porcentagem' => 50, 'dia' => 60],
                ],
            ],
            [
                'descricao' => 'Entrada + 30 dias',
                'numero_parcelas' => 2,
                'itens' => [
                    ['porcentagem' => 50, 'dia' => 0],
                    ['porcentagem' => 50, 'dia' => 30],
                ],
            ],
            [
                'descricao' => 'Entrada + 30/60 dias',
                'numero_parcelas' => 3,
                'itens' => [
                    ['porcentagem' => 40, 'dia' => 0],
                    ['porcentagem' => 30, 'dia' => 30],
                    ['porcentagem' => 30, 'dia' => 60],
                ],
            ],
        ];

        foreach ($formas as $dados) {
            $forma = DB::table('formas_pagamento')
                ->where('descricao', $dados['descricao'])
                ->first();

            if (!$forma) {
                $formaId = DB::table('formas_pagamento')->insertGetId([
                    'descricao' => $dados['descricao'],
                    'numero_parcelas' => $dados['numero_parcelas'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($dados['itens'] as $item) {
                    DB::table('itens_forma_pagamento')->insert([
                        'forma_pagamento_id' => $formaId,
                        'porcentagem' => $item['porcentagem'],
                        'dia' => $item['dia'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}
