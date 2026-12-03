<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminOEmlpeadoAutenticado;
use Inertia\Inertia;
use App\Http\Controllers\AuthenticatedSessionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ExtraController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\InventoryMovementController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\UserController;

use App\Http\Controllers\viewDataHomeCtrl;
use App\Http\Controllers\viewDataProductCtrl;
use App\Http\Controllers\viewDataInventoryCtrl;
use App\Http\Controllers\viewDataUsersCtrl;
use App\Http\Controllers\viewDataNuevoCtrl;
use App\Http\Controllers\viewDataVentasCtrl;
use App\Http\Controllers\viewDataPedidosCtrl;
use App\Http\Controllers\viewDataReportesCtrl;

Route::get('/', [AuthenticatedSessionController::class, 'index'])->name('login');
Route::post('/login/session', [AuthenticatedSessionController::class, 'login'])->name('login.session');

Route::middleware(['auth', AdminOEmlpeadoAutenticado::class])->group(function () {
        
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    
    Route::get('/home', [viewDataHomeCtrl::class, 'index'])->name('home.index');

    Route::get('/nuevo', [viewDataNuevoCtrl::class, 'index'])->name('nuevo.index');
    Route::post('/nuevo/order', [OrderController::class, 'store'])->name('nuevo.order');

    Route::get('/pedidos', [viewDataPedidosCtrl::class, 'index'])->name('pedidos.index');
    Route::post('/pedidos/cancelar', [OrderController::class, 'edit'])->name('pedidos.cancelar');
    Route::post('/pedidos/cobrar', [SaleController::class, 'store'])->name('pedidos.cobrar');

    Route::get('/ventas', [viewDataVentasCtrl::class, 'index'])->name('ventas.index');

    Route::get('/productos', [viewDataProductCtrl::class, 'index'])->name('productos.index');
    Route::post('/productos/add', [ProductController::class, 'store'])->name('producto.nuevo');
    Route::patch('/productos/{product}/status', [ProductController::class, 'edit'])->name('producto.status');
    Route::patch('/productos/{product}', [ProductController::class, 'update'])->name('producto.update');
    Route::delete('/productos/{product}', [ProductController::class, 'destroy'])->name('producto.delete');
    Route::post('/extra/add', [ExtraController::class, 'store'])->name('extra.nuevo');
    Route::patch('/extra/{extra}', [ExtraController::class, 'update'])->name('extra.update');
    Route::delete('/extra/{extra}', [ExtraController::class, 'destroy'])->name('extra.delete');

    Route::get('/inventario', [viewDataInventoryCtrl::class, 'index'])->name('inventario.index');
    Route::post('/inventario/ingredientes/add', [IngredientController::class, 'store'])->name('inventario.add');
    Route::post('/inventario/movimientos/add', [InventoryMovementController::class, 'store'])->name('inventarioM.add');
    Route::post('/inventario/recetas/add', [IngredientController::class, 'storeReceta'])->name('inventario.receta');

    Route::get('/reportes', [viewDataReportesCtrl::class, 'index'])->name('reportes.index');

    Route::get('/usuarios', [viewDataUsersCtrl::class, 'index'])->name('users.index');
    Route::post('/usuarios/add', [UserController::class, 'store'])->name('users.nuevo');
    Route::patch('/usuarios/{user}', [UserController::class, 'update'])->name('users.status');
});