<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Produtos extends BaseController
{
    //Verifica se o usuário é o admin
    private function verificarAdmin()
    {
        $id = session()->get('id');
        $usuario = session()->get('usuario');

        if ($id === null || $usuario !== 'admin') {
            return redirect()->to('login');
        }

        return null;
    }

    //Lista todos os produtos 
    public function index()
    {
        if ($resposta = $this->verificarAdmin()) {
            return $resposta;
        }

        $produtoModel = model('ProdutoModel');

        $dados['produtos'] = $produtoModel->findAll();

        return view('admin/produtos', $dados);
    }

    //Cadastra o produto
    public function cadastrar()
    {
        if ($resposta = $this->verificarAdmin()) {
            return $resposta;
        }

        $dados['msg'] = null;

        //Busca as categorias cadastradas
        $categoriaModel = model('CategoriaModel');
        $dados['categorias'] = $categoriaModel->findAll();

        if ($this->request->is('post')) {

            $produtoModel = model('ProdutoModel');

            //Recebe os dados do formulário
            $dadosProduto = [
                'nome'         => $this->request->getPost('nome'),
                'descricao'    => $this->request->getPost('descricao'),
                'preco'        => $this->request->getPost('preco'),
                'preco_outros' => $this->request->getPost('preco_outros'),
                'loja'         => $this->request->getPost('loja'),
                'link'         => $this->request->getPost('link'),
                'categoria_id' => $this->request->getPost('categoria_id')
            ];

            //Recebe a imagem do produto
            $imagem = $this->request->getFile('imagem');

            //Verifica se a imagem é válida
            if ($imagem && $imagem->isValid() && !$imagem->hasMoved()) {

                //Gera um nome aleatório para a imagem, salva e guarda no banco de dados 
                $nomeImagem = $imagem->getRandomName();
                $imagem->move(FCPATH . 'img', $nomeImagem);
                $dadosProduto['imagem'] = $nomeImagem;
            }

            //Salva o produto no banco
            if ($produtoModel->insert($dadosProduto)) {
                return redirect()->to('admin/produtos');
            } else {
                $dados['msg'] = 'Erro ao cadastrar produto.';
            }
        }

        return view('admin/form-produto', $dados);
    }

    // Editar produto
    public function editar($id)
    {
        if ($resposta = $this->verificarAdmin()) {
            return $resposta;
        }
        $produtoModel = model('ProdutoModel');
        $categoriaModel = model('CategoriaModel');

        //Busca o produto e verifica se existe
        $dados['produto'] = $produtoModel->find($id);
        if (!$dados['produto']) {
            return redirect()->to('admin/produtos');
        }

        //Busca as categorias cadastradas
        $dados['categorias'] = $categoriaModel->findAll();
        $dados['msg'] = null;
        if ($this->request->is('post')) {
            //Recebe os dados atualizados do formulário
            $dadosProduto = [
                'nome'         => $this->request->getPost('nome'),
                'descricao'    => $this->request->getPost('descricao'),
                'preco'        => $this->request->getPost('preco'),
                'preco_outros' => $this->request->getPost('preco_outros'),
                'loja'         => $this->request->getPost('loja'),
                'link'         => $this->request->getPost('link'),
                'categoria_id' => $this->request->getPost('categoria_id')
            ];

            //Recebe a nova imagem do produto
            $imagem = $this->request->getFile('imagem');

            //Verifica se uma nova imagem foi enviada
            if ($imagem && $imagem->isValid() && !$imagem->hasMoved()) {
                $nomeImagem = $imagem->getRandomName();
                $imagem->move(FCPATH . 'img', $nomeImagem);
                $dadosProduto['imagem'] = $nomeImagem;
            }

            //Atualiza o produto no banco de dados
            if ($produtoModel->update($id, $dadosProduto)) {
                return redirect()->to('admin/produtos');
            } else {
                $dados['msg'] = 'Erro ao editar produto.';
            }

            //Atualiza os dados exibidos no formulário
            $dados['produto'] = $produtoModel->find($id);
        }

        return view('admin/form-produto', $dados);
    }

    // Excluir produto
    public function excluir($id)
    {
        if ($resposta = $this->verificarAdmin()) {
            return $resposta;
        }

        //Se produto existir, exclui pelo ID dele
        $produtoModel = model('ProdutoModel');
        $produto = $produtoModel->find($id);
        if (!$produto) {
            return redirect()->to('admin/produtos');
        }
        $produtoModel->delete($id);

        return redirect()->to('admin/produtos');
    }
}
