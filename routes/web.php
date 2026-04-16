<?php

use App\Livewire\CadastroProdutos;
use App\Livewire\CadastroProdutosCreate;
use App\Livewire\CadastroProdutosEdit;
use App\Livewire\CadastroProdutosIndex;
use App\Models\Usuario;
use Illuminate\Support\Facades\Route;

Route::get('/produtos', CadastroProdutosCreate::class)->name('CadastroProduto'); 
Route::get('/produtos', CadastroProdutosIndex::class)->name('CadastroProduto'); 
Route::get('/produtos', CadastroProdutosEdit::class)->name('CadastroProduto'); 
Route::get('/usuario', Usuario::class)->name('Usuario');