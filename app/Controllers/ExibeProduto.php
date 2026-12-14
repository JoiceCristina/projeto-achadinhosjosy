<?php

namespace App\Controllers;

class ExibeProduto extends BaseController
{
    // Busca um produto específico pelo ID
    public function detalhes($id)
    {
        $produtoModel = model('ProdutoModel');

        $dados['produto'] = $produtoModel->find($id);

        // Verifica se o produto existe
        if (!$dados['produto']) {
            return redirect()->to('/');
        }

        // Carrega a View de detalhes do produto
        return view('exibirproduto', $dados);
    }
}
