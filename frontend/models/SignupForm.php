<?php

namespace frontend\models;

use common\models\UserProfile;
use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Signup form
 */
class SignupForm extends Model
{
    public $username;
    public $email;
    public $password;
    public $nome;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            ['username', 'trim'],
            ['username', 'required'],
            ['username', 'unique', 'targetClass' => '\common\models\User', 'message' => 'Este username já existe.'],
            ['username', 'string', 'min' => 2, 'max' => 255],

            ['email', 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            ['email', 'unique', 'targetClass' => '\common\models\User', 'message' => 'Este email já está registado.'],

            ['password', 'required'],
            ['password', 'string', 'min' => Yii::$app->params['user.passwordMinLength']],

            //sem uma regra o load() ignora o campo (só carrega os campos que estão nas rules)
            ['nome', 'trim'],
            ['nome', 'required'],
            ['nome', 'string', 'max' => 255],
        ];
    }

    /**
     * Signs user up.
     *
     * @return bool whether the creating new account was successful and email was sent
     */

    public function attributeLabels(){
        return [
            'username' => 'Username',
            'email' => 'Email',
            'password' => 'Palavra-passe',
            'nome' => 'Nome completo',
        ];
    }
    /*
    aqui criamos 3 coisas: o user, o perfil e o role de utente.
    basicamente ou ficam as 3 gravadas ou nenhuma, por isso usamos uma transação:
    se alguma falhar faz rollBack e é como se nada tivesse acontecido
    */
    public function signup()
    {
        if (!$this->validate()) {
            return null;
        }

        $transacao = Yii::$app->db->beginTransaction();
        try {
            $user = new User();
            $user->username = $this->username;
            $user->email = $this->email;
            $user->setPassword($this->password);
            $user->generateAuthKey();
            $user->generateEmailVerificationToken();
            $user->status = User::STATUS_ACTIVE;

            if(!$user->save()){
                $transacao->rollBack();
                return null;
            }

            $perfil = new UserProfile();
            $perfil->user_id = $user->id;
            $perfil->nome = $this->nome;

            if (!$perfil->save()) {
                $transacao->rollBack();
                return null;
            }

            //quem se regista sozinho é sempre utente
            $auth = Yii::$app->authManager;
            $auth->assign($auth->getRole('utente'), $user->id);

            $transacao->commit();
            return $user;

        }catch (\Exception $e){
            $transacao->rollBack();
            throw $e;
        }


        /*
         * return $user->save() && $this->sendEmail($user);
         */

    }

    /**
     * Sends confirmation email to user
     * @param User $user user model to with email should be send
     * @return bool whether the email was sent
     */
    protected function sendEmail($user)
    {
        return Yii::$app
            ->mailer
            ->compose(
                ['html' => 'emailVerify-html', 'text' => 'emailVerify-text'],
                ['user' => $user]
            )
            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->name . ' robot'])
            ->setTo($this->email)
            ->setSubject('Account registration at ' . Yii::$app->name)
            ->send();
    }
}
