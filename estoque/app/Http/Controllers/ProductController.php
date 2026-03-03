<?php

namespace App\Http\Controllers;

use App\Models\Product; // <-- 1. VERIFICA SE IMPORTOU O MODEL
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Mostra a lista de produtos.
     */
    public function index()
    {
        // <-- 2. VERIFICA SE O MÉTODO 'index' ESTÁ PREENCHIDO
        $products = Product::all();
        
        // Carrega a view da lista e envia os produtos
        return view('products.index', compact('products'));
    }

    /**
     * Mostra o formulário para criar um novo produto.
     */
    public function create()
    {
        // <-- 3. VERIFICA SE O MÉTODO 'create' ESTÁ PREENCHIDO
        
        // Apenas carrega a view do formulário de criação
        return view('products.create');
    }

    /**
     * Guarda o novo produto no banco de dados.
     */
    public function store(Request $request)
    {
        // (Ainda não fizemos este)
    }

    /**
     * Mostra um produto específico (não vamos usar por agora).
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Mostra o formulário para editar um produto.
     */
    public function edit(Product $product)
    {
        // (Ainda não fizemos este)
    }

    /**
     * Atualiza o produto no banco de dados.
     */
    public function update(Request $request, Product $product)
    {
        // (Ainda não fizemos este)
    }

    /**
     * Remove o produto do banco de dados.
     */
    public function destroy(Product $product)
    {
        // (Ainda não fizemos este)
    }
}