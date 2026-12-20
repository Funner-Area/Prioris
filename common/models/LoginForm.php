<?php

namespace common\models;

use Yii;
use yii\base\Model;

/**
 * Login form
 */
class LoginForm extends Model
{
    public $username;
    public $password;
    public $rememberMe = true;

    private $_user; //o utilizador encontrado (fica guardado para não ir à bd duas vezes)


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            // username and password are both required
            [['username', 'password'], 'required'],
            // rememberMe must be a boolean value
            ['rememberMe', 'boolean'],
            // password is validated by validatePassword()
            ['password', 'validatePassword'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'username' => 'Username ou email',
            'password' => 'Palavra-passe',
            'rememberMe' => 'Lembrar-me',
        ];
    }

    /*
     * aqui é onde valida a password
     * basicamente: não existe -> erro; está bloqueado -> erro; errou -> conta mais uma falha; acertou -> limpa as falhas
     */
    public function validatePassword($attribute, $params)
    {
        //se já houver erros (ex: campos vazios) nem vale a pena continuar
        if ($this->hasErrors()) {
            return;
        }

        $user = $this->getUser();
        if ($user === null) {
            $this->addError($attribute, 'Username/email ou palavra-passe errados.');
            return;
        }

        if ($user->estaBloqueado()) {
            $this->addError($attribute, 'Conta bloqueada por demasiadas tentativas. Tente daqui a ' . User::MINUTOS_BLOQUEIO . ' minutos.');
            return;
        }

        if (!$user->validatePassword($this->password)) {
            $user->registarFalha();
            $this->addError($attribute, 'Username/email ou palavra-passe errados.');
            return;
        }

        //chegou aqui: acertou na palavra-passe
        $user->limparFalhas();
    }

    //passa a ser public (era protected) para a API conseguir ir buscar o utilizador depois de validar
    public function getUser()
    {
        if ($this->_user === null) {
            $this->_user = User::findByUsernameOuEmail($this->username);
        }
        return $this->_user;
    }

    /**
     * Logs in a user using the provided username and password.
     *
     * @return bool whether the user is logged in successfully
     */
    public function login()
    {
        if (!$this->validate()) {
            return false;
        }

        //tradução = com "lembrar-me" a sessão dura 30 dias, sem ele acaba quando fecha o browser (0)
        $duracao = 0;
        if ($this->rememberMe) {
            $duracao = 3600 * 24 * 30;
        }

        return Yii::$app->user->login($this->getUser(), $duracao);
    }
}
