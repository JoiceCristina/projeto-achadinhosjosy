<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Login extends BaseController
{

    public function index()
    {
        $data['msg'] = null;

        if ($this->request->is('post')) {
            $auth = service('auth');
            $usuario = $this->request->getPost('usuario') ?? '';
            $senha = $this->request->getPost('senha') ?? '';

            if ($usuario === '' || $senha === '') {
                $data['msg'] = 'Preencha todos os campos.';
            }

            //Verifica usuário e senha
            elseif ($auth->login($usuario, $senha)) {
                $usuarioModel = model('UsuarioModel');
                $dadosUsuario = $usuarioModel->where('usuario', $usuario)->first();
                if ($dadosUsuario) {
                    session()->set([
                        'id'      => $dadosUsuario->id,
                        'nome'    => $dadosUsuario->nome,
                        'usuario' => $dadosUsuario->usuario
                    ]);

                    //Se for administrador, abre o painel
                    if ($dadosUsuario->usuario === 'admin') {
                        return redirect()->to('admin/produtos');
                    }

                    //Se for usuário comum, abre a página inicial
                    return redirect()->to('inicio');
                }

                $auth->logout();
                $data['msg'] = 'Não foi possível localizar os dados do usuário.';
            } else {
                $data['msg'] = 'Usuário e/ou senha incorretos.';
            }
        }

        return view('login', $data);
    }


    //Cadastro de usuários
    public function cadastrar()
    {
        $data['msg'] = null;
        if ($this->request->is('post')) {
            $usuarioModel = model('UsuarioModel');
            $dadosUsuario = $this->request->getPost();

            //Verifica se as senhas estão batendo
            if ($dadosUsuario['senha'] != $dadosUsuario['confirmar_senha']) {
                $data['msg'] = 'As senhas não são iguais.';
            } else {
                unset($dadosUsuario['confirmar_senha']);
                if ($usuarioModel->insert($dadosUsuario)) {
                    $data['msg'] = 'Usuário cadastrado com sucesso.';
                } else {
                    $data['msg'] = 'Erro ao cadastrar usuário.';
                }
            }
        }
        return view('cadastrar', $data);
    }

    public function logout()
    {
        service('auth')->logout();
        session()->remove(['id', 'nome', 'usuario']);
        return redirect()->to('/');
    }
}
