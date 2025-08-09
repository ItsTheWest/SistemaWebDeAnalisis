<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\sucursalecontroller;     
use App\Http\Controllers\ProveedoreController;     
use App\Http\Controllers\EmpleadoController;  
use App\Http\Controllers\ProductoController;  
use App\Http\Controllers\CategoriaController; 
use App\Http\Controllers\ReporteController;  
use App\Http\Controllers\Detalle_ProductoController;  
use App\Http\Controllers\PasswordController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/urlInicioSesion', function () {
    return view('InicioSesion');
})->name('InicioSesion');

Route::get('/urlrecuperar', function () {
    return view('recuperarcontra');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/urlCargar-Regsitro', function () {
        return view('Cargar-Regsitro');
    });

    Route::get('/urlReporte', function () {
        return view('reporte');
    });

    Route::get('/urlinicio', function () {
        return view('inicio');
    });

    Route::get('/urlordencompra', function () {
        return view('ordencompra');
    })->name('ordencompra');

    Route::get('/urlCrudEmpleado', function () {
        return view('Gempleados');
    });

    Route::get('/urlaEmpleado', [EmpleadoController::class, 'create']);
    Route::resource('/urlCrudEmpleado', EmpleadoController::class);

    Route::get('/urledEmpleado', function () {
        return view('edEmpleado');
    });

    Route::get('/urlCrudSucursal', function () {
        return view('Gsucursales');
    });

    Route::view('/urlaSucursal', 'asucursal');
    Route::resource('/urlCrudSucursal', sucursalecontroller::class);

    Route::get('/urledSucursal', function () {
        return view('edSucursales');
    });

    Route::view('/urlaProveedor', 'aProveedor');
    Route::resource('/urlCrudProveedor', ProveedoreController::class);

    Route::resource('/urlFactorial', Detalle_ProductoController::class);

    Route::get('/urledProveedor', function () {
        return view('edProveedor');
    });

    Route::get('/urlReporte', function () {
        return view('reporte');
    });

    Route::get('/urlCrudProducto', function () {
        return view('Gproducto');
    });

    Route::get('/urlaproducto', [ProductoController::class, 'create']);
    Route::resource('/urlCrudProducto', ProductoController::class);

    Route::get('/urledProducto', function () {
        return view('edproducto');
    });

    Route::get('/urlCrudCategoria', function () {
        return view('Gcategoria');
    });

    Route::resource('/urlCrudCategoria', CategoriaController::class);

    Route::get('/urlEstadistica', function () {
        return view('estadisticas');
    });

    Route::resource('/urlEstadistica', ReporteController::class);

    Route::get('/urlHistorial', function () {
        return view('Historial');
    });

    Route::get('/urlRegistro', function () {
        return view('Registroventaunica');
    })->name('Registroventaunica');

    Route::get('/urlProveedor1', function () {
        return view('proveedor1');
    })->name('proveedor1');

    Route::get('/urlProveedor2', function () {
        return view('proveedor2');
    })->name('proveedor2');

    Route::get('/urlProveedor3', function () {
        return view('proveedor3');
    })->name('proveedor3');

    Route::get('/urlProveedor4', function () {
        return view('proveedor4');
    })->name('proveedor4');

    Route::get('/urlProveedor5', function () {
        return view('proveedor5');
    })->name('proveedor5');

    Route::get('/urlProveedor6', function () {
        return view('proveedor6');
    })->name('proveedor6');

    Route::get('/urlestadisticaProducto', function () {
        return view('estadisticaproductos');
    });

    Route::get('/urllistaproductos', function () {
        return redirect()->route('urlCrudProducto.index', ['view' => 'lista']);
    });

    Route::post('/password/update', [PasswordController::class, 'update'])->name('password.update');

    Route::delete('/producto/{id}', [ProductoController::class, 'destroy'])->name('productos.destroy');
    Route::delete('/proveedores/{id}', [ProveedoreController::class, 'destroy'])->name('proveedores.destroy');
    Route::delete('/sucursale/{id}', [sucursalecontroller::class, 'destroy'])->name('sucursale.destroy');
    Route::delete('/Empleado/{id}', [EmpleadoController::class, 'destroy'])->name('empleado.destroy');
    Route::delete('/cateoria/{id}', [CategoriaController::class, 'destroy'])->name('categoria.destroy');

    Route::get('/empleado/{id}/edit', [EmpleadoController::class, 'edit'])->name('empleado.edit');
    Route::put('/empleado/{id}', [EmpleadoController::class, 'update'])->name('empleado.update');

    Route::get('/producto/{id}/edit', [ProductoController::class, 'edit'])->name('producto.edit');
    Route::put('/producto/{id}', [ProductoController::class, 'update'])->name('producto.update');

    Route::get('/proveedor/{id}/edit', [ProveedoreController::class, 'edit'])->name('proveedor.edit');
    Route::put('/proveedor/{id}', [ProveedoreController::class, 'update'])->name('proveedor.update');

    Route::get('/sucursale/{id}/edit', [sucursalecontroller::class, 'edit'])->name('sucursale.edit');
    Route::put('/sucursale/{id}', [sucursalecontroller::class, 'update'])->name('sucursale.update');

    Route::get('/categoria/{id}/edit', [CategoriaController::class, 'edit'])->name('categoria.edit');
    Route::put('/categoria/{id}', [CategoriaController::class, 'update'])->name('categoria.update');

    Route::get('/search-modal', [ProductoController::class, 'searchModal'])->name('searchModal');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');