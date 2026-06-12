<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\Admin\ProductAdminController;
use App\Http\Controllers\Admin\StockAdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Tela inicial
|--------------------------------------------------------------------------
| Ao abrir http://127.0.0.1:8000, o usuário cai primeiro no login.
| Depois de logar, ele vai para /inicio.
*/
Route::get('/', function () {
    return session()->has('usuario')
        ? redirect()->route('home')
        : redirect()->route('login');
});

Route::get('/inicio', [HomeController::class, 'index'])->name('home');
Route::get('/produtos/{produto}', [ProductController::class, 'show'])->name('products.show');

Route::get('/marcas', [PageController::class, 'brands'])->name('pages.brands');
Route::get('/novidades', [PageController::class, 'news'])->name('pages.news');
Route::get('/feed', [PageController::class, 'feed'])->name('pages.feed');
Route::get('/libras', [PageController::class, 'libras'])->name('pages.libras');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::get('/cadastro', [AuthController::class, 'showRegister'])->name('register');
Route::post('/cadastro', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('carrinho')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/adicionar', [CartController::class, 'add'])->name('add');
    Route::patch('/atualizar', [CartController::class, 'update'])->name('update');
    Route::delete('/remover/{stockId}', [CartController::class, 'remove'])->name('remove');
    Route::delete('/limpar', [CartController::class, 'clear'])->name('clear');
});

Route::middleware('logged')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/minha-conta/pedidos', [AccountController::class, 'orders'])->name('account.orders');
});

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('products', ProductAdminController::class)->except(['show']);
    Route::get('estoque', [StockAdminController::class, 'index'])->name('stock.index');
    Route::patch('estoque', [StockAdminController::class, 'update'])->name('stock.update');
    Route::get('financeiro', [FinanceController::class, 'index'])->name('finance.index');
    Route::get('pedidos', [OrderAdminController::class, 'index'])->name('orders.index');
    Route::get('pedidos/{order}', [OrderAdminController::class, 'show'])->name('orders.show');
    Route::patch('pedidos/{order}/status', [OrderAdminController::class, 'updateStatus'])->name('orders.status');
});
