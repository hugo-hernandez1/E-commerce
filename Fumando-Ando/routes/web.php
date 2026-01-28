<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CigarreteMachineControler;
use App\Http\Controllers\ModelControler;
use App\Http\Controllers\PasarelaControler;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\ProfileOfferController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Auth\EditController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PayPalPaymentController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('layouts.home');
})->name('home');







Route::middleware('admin')->group(function () {
    Route::get('/categories', [CategoryController::class, 'showCategories'])->name('categories');
    Route::post('/categories', [CategoryController::class, 'addCategory']);
    Route::delete('/categories/{id}', [CategoryController::class,'deleteCategory']);
    Route::put('/categories/{id}', [CategoryController::class,'editCategory']);
    Route::get('/addproduct', [ProductController::class, 'muestraFomularioProducto'])->name('addproduct');
    Route::post('/addproduct', [ProductController::class, 'upload']);
    Route::get('/product/{id}/edit', [ProductController::class, 'muestraFormularioEditarProducto'])->name('EditProduct');
    Route::put('/product/{id}/edit', [ProductController::class, 'updateProduct']);
    
    Route::get('/cigarrette_machines_model/{id}/editModel', [ModelControler::class, 'editaModelo'])->name('editMachine');
    Route::put('/cigarrete-machine_model/{id}/editModel', [ModelControler::class, 'update'])->name('CigarreteMachine.Update');
    Route::delete('/cigarrette_machines_model/{id}', [ModelControler::class, 'stop_showing']);
    Route::put('/cigarrette_machines_model/{id}', [ModelControler::class, 'start_showing']);

    Route::get('/cigarrette_machines_model/create', [ModelControler::class, 'ShowCreate'])->name('CigarreteMachine.Create');
    Route::post('/cigarrette_machines_model/create', [ModelControler::class, 'CreateModel']);
    
    Route::get('/offers', [OfferController::class, 'index'])->name('Offers.index');
    Route::delete('/offers/{offer}', [OfferController::class, 'destroy'])->name('offers.destroy');
    Route::get('/offers/create', [OfferController::class, 'create'])->name('Offers.create');
    Route::post('/offers', [OfferController::class, 'store'])->name('Offers.store');
    Route::get('/offers/{offer}/edit', [OfferController::class, 'edit'])->name('Offers.edit');
    Route::put('/offers/{offer}', [OfferController::class, 'update'])->name('Offers.getUsers');
    Route::get('/offers/{offer}', [OfferController::class, 'getUsersOffer'])->name('Offers.update');
    Route::delete('/product/{id}', [ProductController::class, 'deleteProd']);
    Route::get('/products/sold', [ProductController::class, 'showProductsSold'])->name('products.sold');
});


Route::middleware('privCustomer')->group(function () {
    Route::post('/cigarrette_machines_model/{id}', [ModelControler::class, 'pago']);
    Route::get('/cigarrette_machines/{id}/edit_products', [CigarreteMachineControler::class, 'showEditProducts'])->name('CigarreteMachine.EditProducts');
    Route::put('/cigarrette_machines/{id}/edit_products', [CigarreteMachineControler::class, 'EditProducts']);
    Route::delete('/cigarrette_machines/{id}/edit_products', [CigarreteMachineControler::class, 'cancelEdition']);
    Route::get('/cigarrette_machines/{id}/order_products', [CigarreteMachineControler::class, 'ShowAllProducts'])->name('CigarreteMachine.OrderProducts');
    Route::post('/cigarrette_machines/{id}/order_products', [CigarreteMachineControler::class, 'OrderProducts']);

});

Route::group(['middleware' => 'role:PrivateCustomer,Admin'], function () {

    Route::get('/cigarrette_machines', [CigarreteMachineControler::class, 'muestraMaquinas'])->name('CigarreteMachines');
    Route::delete('/cigarrette_machines/{id}', [CigarreteMachineControler::class, 'cancelaSuscripcion']);
    Route::get('/cigarrette_machines/{id}/see_products', [CigarreteMachineControler::class, 'showRelatedProducts']);
});


Route::group(['middleware' => 'role:PrivateCustomer,Admin,Tobaccionist'], function () {
    Route::get('/cigarrette_machines_models', [ModelControler::class, 'muestraModelos'])->name('CigarreteMachinesModels');
    Route::get('/cigarrette_machines_model/{id}', [ModelControler::class, 'muestraModelo'])->name('CigarreteMachinesModel.show');
    Route::get('/orders', [OrdersController::class, 'showOrders'])->name('orders');
    Route::get('/orders/{id}', [OrdersController::class, 'showOrder'])->name('order.show');
    
});


Route::group(['middleware' => 'role:PrivateCustomer,Tobaccionist'], function () {
    Route::post('/product/{id}', [CartController::class, 'addProductToCartForUser']);
    Route::get('/cart', [CartController::class, 'showCart'])->name('cart');
    Route::post('/cart', [CartController::class, 'updateQuantity']);
    Route::delete('/cart/{id}', [CartController::class, 'deleteItem'])->name('cart.remove');
    Route::get('/checkout', [CartController::class, 'reviewOrder'])->name('checkout');
    Route::post('/checkout', [ProductController::class, 'pagar']);
    Route::post('/orders/repeat/{id}', [OrdersController::class, 'repeatOrder'])->name('order.repeat');
    //PAGOS
    Route::get('/paypal/pay', [PayPalPaymentController::class, 'payWithPayPal'])->name('paypal.pay');
    Route::get('/paypal/status', [PayPalPaymentController::class, 'payPalStatus']);
    Route::group(['prefix' => 'user', 'as' => 'user.'], function () {
        Route::get('edit', [EditController::class, 'mostrarFormularioEditar'])->name('edit');
        Route::put('update', [EditController::class, 'actualizarPerfil'])->name('update');
        Route::delete('delete', [EditController::class, 'eliminarPerfil'])->name('delete');
    });

});


Route::get('/products', [ProductController::class, 'muestraProductos'])->name('Products');
Route::get('/product/{id}', [ProductController::class, 'muestraProducto'])->name('Product.show');


Route::get('/register', [RegisterController::class, 'mostrarFormulario'])->name('register');
Route::post('/register', [RegisterController::class, 'procesarFormulario']);

// Ruta para mostrar el formulario de login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Auth::routes();
 
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
 
    return redirect('/');
})->middleware(['auth', 'signed'])->name('verification.verify');


Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');



Route::get('/about', function () {
    return view('aboutUs');
})->name('about');

Route::get('/contact', function () {
    return view('contactUs');
})->name('contact');

Route::post('/contact', [ContactController::class, 'sendContactEmail'])->name('contact');
