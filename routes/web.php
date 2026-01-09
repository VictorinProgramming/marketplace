<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//Chamando Rotas Organizadas
foreach(File::allFiles(__DIR__ .'/web')as $rout_file){
    require $rout_file -> getPathname();
}

require __DIR__.'/auth.php';
