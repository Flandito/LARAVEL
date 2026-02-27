<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

route::get('/', [PageController::class, 'index'])->name('index');
route::get('/login', [PageController::class, 'login'])->name('login');
route::get('/data', [PageController::class, 'data'])->name('data');
route::get('/adminlogin', [PageController::class, 'adminlogin'])->name('adminlogin');
route::get('/portofolio/{slug}', [PageController::class, 'project_show'])->name('project_show');
