<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\FavoritoModel;

class Favoritos extends BaseController
{
    // Exibe os produtos favoritos do usuário
    public function index()
    {
        if (!service('auth')->isLoggedIn()) {
            return redirect()->to(base_url('login'));
        }

        //Recupera o ID do usuário pela sessão
        $usuarioId = session()->get('id');
        if (empty($usuarioId)) {
            return redirect()->to(base_url('login'));
        }

        $db = \Config\Database::connect();

        //Busca os produtos favoritados pelo usuário
        $dados['produtos'] = $db->table('favoritos')->select('produtos.*, favoritos.id AS favorito_id')->join('produtos', 'produtos.id = favoritos.produto_id')->where('favoritos.usuario_id', $usuarioId)->get()->getResult();

        return view('meusfavoritos', $dados);
    }

    //Adiciona ou remove um produto
    public function alternar($produtoId)
    {
        if (!service('auth')->isLoggedIn()) {
            return redirect()->to(base_url('login'));
        }

        $usuarioId = session()->get('id');
        if (empty($usuarioId)) {
            return redirect()->to(base_url('login'));
        }

        $favoritoModel = new FavoritoModel();

        //Verifica se o produto existe
        $produtoModel = model('ProdutoModel');
        $produto = $produtoModel->find($produtoId);

        if (!$produto) {
            return redirect()->back()->with('erro', 'Produto não encontrado.');
        }

        //Verifica se o produto já está nos favoritos
        $favorito = $favoritoModel->where('usuario_id', $usuarioId)->where('produto_id', $produtoId)->first();

        if ($favorito) {
            //Remove dos favoritos
            $favoritoModel->delete($favorito->id);
            return redirect()->back()->with('sucesso', 'Produto removido dos favoritos.');
        }

        //Adiciona o produto nos favoritos
        $favoritoModel->insert(['usuario_id' => $usuarioId,'produto_id' => $produtoId]);
        return redirect()->back()->with('sucesso', 'Produto adicionado aos favoritos.');
    }
}
