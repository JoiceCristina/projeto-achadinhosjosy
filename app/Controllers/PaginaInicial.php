<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class PaginaInicial extends BaseController
{
    public function index()
    {
        $produtoModel = model('ProdutoModel');
        $categoriaModel = model('CategoriaModel');

        //Busca todas as categorias
        $dados['categorias'] = $categoriaModel->findAll();

        //Recebe os filtros enviados pelo formulário
        $categoriaId = $this->request->getGet('categoria');
        $pesquisa = trim($this->request->getGet('pesquisa') ?? '');
        $dados['pesquisa'] = $pesquisa;

        //Verifica se existe uma categoria
        $dados['categoriaSelecionada'] = null;
        if (!empty($categoriaId)) {
            $categoria = $categoriaModel->find($categoriaId);
            if ($categoria) {
                $dados['categoriaSelecionada'] = $categoria;
            } else {
                $categoriaId = null;
            }
        }
        $consulta = $produtoModel;
        //Filtra pela categoria
        if (!empty($categoriaId)) {
            $consulta->where('categoria_id', $categoriaId);
        }
        //Filtra pelo nome
        if ($pesquisa !== '') {
            $consulta->like('nome', $pesquisa);
        }
        //Busca os produtos pelos filtros
        $dados['produtos'] = $consulta->findAll();
        $dados['favoritos'] = [];
        $usuarioId = session()->get('id');

        //Busca os favoritos do usuário
        if (!empty($usuarioId)) {
            $db = \Config\Database::connect();
            $favoritos = $db->table('favoritos')->select('produto_id')->where('usuario_id', $usuarioId)->get()->getResultArray();
            //Guarda os IDs dos produtos favoritados
            $dados['favoritos'] = array_map('intval',array_column($favoritos, 'produto_id'));
        }
        return view('paginainicial', $dados);
    }
}