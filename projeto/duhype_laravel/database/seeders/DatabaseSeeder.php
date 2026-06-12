<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@duhype.com'],
            ['nome' => 'Administrador', 'senha_hash' => Hash::make('admin123'), 'is_admin' => true]
        );

        $cliente = User::firstOrCreate(
            ['email' => 'cliente@duhype.com'],
            ['nome' => 'Cliente Teste', 'senha_hash' => Hash::make('cliente123'), 'is_admin' => false]
        );

        $products = [
            ['Tênis LaFrancé Moment Unissex', 'Tênis de basquete com visual marcante, confortável para usar dentro e fora da quadra.', 'basquete', 'PUMA', 'https://raw.githubusercontent.com/Davi1901/Projeto-integrador-faculdade/main/src/assets/tenis/Tenis_LaFrance_moment_Unissex1.jpg', true, [['39',5,750.99], ['40',3,750.99], ['41',2,750.99]]],
            ['Tênis Nike Court Vision Low', 'Clássico inspirado no basquete dos anos 80, com material sintético e colarinho macio.', 'sneakers', 'NIKE', 'https://raw.githubusercontent.com/Davi1901/Projeto-integrador-faculdade/main/src/assets/tenis/TenisNike_CourtVIsion_low1.jpg', true, [['38',10,350.99], ['39',5,350.99]]],
            ['Tênis Adidas Initiation', 'Criado para fluidez na quadra, com entressola confortável e solado de borracha para tração.', 'basquete', 'ADIDAS', 'https://raw.githubusercontent.com/Davi1901/Projeto-integrador-faculdade/main/src/assets/tenis/Tenis_adidas_Initiation_Azul_1.jpg', true, [['40',4,599.99], ['41',4,599.99]]],
            ['Tênis Campus 00s Beta', 'Modelo old-school com suede premium, detalhes perfurados e visual lifestyle.', 'sneakers', 'ADIDAS', 'https://raw.githubusercontent.com/Davi1901/Projeto-integrador-faculdade/main/src/assets/tenis/Tenis_Campus_00s_Beta_Marrom_1.jpg', false, [['37',6,699.99], ['38',6,699.99]]],
            ['Tênis Tekkira Cup', 'Silhueta para skate com estética de corrida dos anos 90 e conforto de cupsole.', 'sneakers', 'ADIDAS', 'https://raw.githubusercontent.com/Davi1901/Projeto-integrador-faculdade/main/src/assets/tenis/Tekkira_Cup_Branco_1.jpg', false, [['39',7,597.90]]],
            ['Tênis Campus 00s Preto', 'Tênis Campus com cabedal têxtil, cupsole de borracha e visual urbano.', 'sneakers', 'ADIDAS', 'https://raw.githubusercontent.com/Davi1901/Projeto-integrador-faculdade/main/src/assets/tenis/Tenis_Campus_00s_Preto_1.jpg', false, [['38',5,650.90], ['39',5,650.90]]],
            ['Air Max 90', 'Modelo confortável e clássico com sola Waffle, sobreposições costuradas e detalhes em TPU.', 'corrida', 'NIKE', 'https://raw.githubusercontent.com/Davi1901/Projeto-integrador-faculdade/main/src/assets/tenis/AirMax90_1.jpg', false, [['39',10,490.99], ['40',10,490.99]]],
            ['Nike Dunk Low', 'Clássico monocromático com materiais premium e estofamento confortável.', 'sneakers', 'NIKE', 'https://raw.githubusercontent.com/Davi1901/Projeto-integrador-faculdade/main/src/assets/tenis/DunkLow_1.jpg', false, [['36',1,799.99], ['37',4,799.99]]],
            ['Tênis Nike Air Force 1', 'Durável e atemporal, com construção clássica dos anos 80 e estilo versátil.', 'sneakers', 'NIKE', 'https://raw.githubusercontent.com/Davi1901/Projeto-integrador-faculdade/main/src/assets/tenis/Tenis_airForce_1.jpg', false, [['40',15,699.99], ['41',10,699.99]]],
            ['Nike P-6000', 'Tênis inspirado na corrida retrô, com design esportivo, leve e moderno.', 'corrida', 'NIKE', 'https://raw.githubusercontent.com/Davi1901/Projeto-integrador-faculdade/main/src/assets/tenis/NikeMetalicHematite1.png', false, [['38',15,699.99], ['39',9,699.99]]],
        ];

        foreach ($products as $p) {
            $product = Product::updateOrCreate(
                ['nome' => $p[0]],
                ['descricao' => $p[1], 'categoria' => $p[2], 'marca' => $p[3], 'imagem' => $p[4], 'destaque' => $p[5]]
            );

            foreach ($p[6] as $stock) {
                $product->stockSizes()->updateOrCreate(
                    ['tamanho' => $stock[0]],
                    ['quantidade' => $stock[1], 'preco' => $stock[2]]
                );
            }
        }

        if (Order::count() === 0) {
            $order = Order::create([
                'usuario_id' => $cliente->id,
                'valor_total' => 1101.98,
                'status_pagamento' => 'Aprovado',
                'metodo_pagamento' => 'Pix',
                'data_pedido' => now()->subDays(3),
            ]);

            $first = Product::where('nome', 'Tênis Nike Court Vision Low')->first();
            $second = Product::where('nome', 'Air Max 90')->first();
            OrderItem::create(['pedido_id' => $order->id, 'produto_id' => $first->id, 'quantidade' => 2, 'tamanho' => '38', 'preco_unitario' => 350.99]);
            OrderItem::create(['pedido_id' => $order->id, 'produto_id' => $second->id, 'quantidade' => 1, 'tamanho' => '39', 'preco_unitario' => 400.00]);
        }
    }
}
