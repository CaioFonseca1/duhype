<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('duhype:resumo', function () {
    $this->info('DU.HYPE Laravel: catálogo, carrinho, checkout, pedidos, estoque, financeiro e admin.');
})->purpose('Mostra o resumo do projeto');
