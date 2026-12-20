<?php

namespace common\models;

use Yii;
use yii\base\NotSupportedException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * User model
 *
 * @property int $id
 * @property string $username
 * @property string $password_hash
 * @property string $password_reset_token
 * @property string $verification_token
 * @property string $email
 * @property string $auth_key
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 * @property string $password write-only password
 */
class User extends ActiveRecord implements IdentityInterface
{
    public $role;
    public const STATUS_DELETED = 0;
    public const STATUS_INACTIVE = 9;
    public const STATUS_ACTIVE = 10;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user}}';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            ['status', 'default', 'value' => self::STATUS_ACTIVE], //alterado para sempre criar utilizadores com conta ativa
            ['status', 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE, self::STATUS_DELETED]],
            ['role', 'in', 'range' => ['utente', 'medico', 'admin']],
            ['role', 'required', 'on' => ['update', 'create']],

            //TIVE QUE PESQUISAR
            [['username', 'auth_key', 'password_hash', 'email'], 'required'],
            [['status', 'created_at', 'updated_at'], 'integer'],
            [['email'], 'unique'],
            [['username'], 'unique'],
        ];
    }

    public function delete(){
        $this->status = 0;
        return $this->save(false);
    }

    /**
     * {@inheritdoc}
     */
    //tradução = procura o utilizador ativo cujo auth_key é este token
    /* Aqui é o que a API vai usar para saber quem fez o pedido,
    basicamente a app manda ?access-token=... e o token é o auth_key do utilizador */
    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id, 'status' => self::STATUS_ACTIVE]);
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['auth_key' => $token, 'status' => self::STATUS_ACTIVE]);
    }
    /* aqui deixamos entrar com o username OU com o email,
    basicamente primeiro procura pelo username e se não encontrar tenta pelo email */
    public static function findByUsernameOuEmail($login){
        $user = static::findOne(['username' => $login, 'status' => self::STATUS_ACTIVE]);
        if($user === null){
            $user = static::findOne(['email' => $login, 'status' => self::STATUS_ACTIVE]);
        }
        return $user;
    }

    //o perfil (nome, telefone, nº utente etc...)
    public function getPerfil(){
        return $this->hasOne(userprofile::class, ['user_id' => 'id']);
    }

    public function getRole(){
        $roles = array_keys(Yii::$app->authManager->getRolesByUser($this->id));
        if(count($roles)  === 0){
            return null;
        }
        return $roles[0];
    }

    /*
    bloqueio depois de 5 tentativas erradas.
    as colunas tentativas_falhadas e bloqueado_ate já existem (migration add_bloqueio_columns)
    */

    const MAX_TENTATIVAS = 5;
    const MINUTOS_BLOQUEIO = 15;

    public function estaBloqueado(){
        if($this->bloqueado_ate === null){
            return false;
        }
        //trad: está bloqueado se a hora do desbloqueio ainda não chegou
        return strtotime($this->bloqueado_ate) > time();
    }

    /* aqui soma uma tentativa errada, basicamente à 5ª fica bloqueado durante 15 minutos
    e o contador volta a 0 para quando o bloqueio acabar */

    public function registarFalha(){
        $this->tentativas_falhadas++;

        if($this->tentativas_falhadas >= self::MAX_TENTATIVAS){
            $this->bloqueado_ate = date('Y-m-d H:i:s', time() + self::MINUTOS_BLOQUEIO  * 60);
            $this->tentativas_falhadas = 0;
        }

        $this->save(false);
    }

    //acertou na palavra-passe: limpa as tentativas
    public function limparFalhas()
    {
        $this->tentativas_falhadas = 0;
        $this->bloqueado_ate = null;
        $this->save(false);
    }


    /**
     * Finds user by username
     *
     * @param string $username
     * @return static|null
     */
    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username, 'status' => self::STATUS_ACTIVE]);
    }

    /**
     * Finds user by password reset token
     *
     * @param string $token password reset token
     * @return static|null
     */
    public static function findByPasswordResetToken($token)
    {
        if (!static::isPasswordResetTokenValid($token)) {
            return null;
        }

        return static::findOne([
            'password_reset_token' => $token,
            'status' => self::STATUS_ACTIVE,
        ]);
    }

    /**
     * Finds user by verification email token
     *
     * @param string $token verify email token
     * @return static|null
     */
    public static function findByVerificationToken($token)
    {
        return static::findOne([
            'verification_token' => $token,
            'status' => self::STATUS_INACTIVE
        ]);
    }

    /**
     * Finds out if password reset token is valid
     *
     * @param string $token password reset token
     * @return bool
     */
    public static function isPasswordResetTokenValid($token)
    {
        if (empty($token)) {
            return false;
        }

        $timestamp = (int) substr($token, strrpos($token, '_') + 1);
        $expire = Yii::$app->params['user.passwordResetTokenExpire'];
        return $timestamp + $expire >= time();
    }

    /**
     * {@inheritdoc}
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey()
    {
        return $this->auth_key;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    /**
     * Validates password
     *
     * @param string $password password to validate
     * @return bool if password provided is valid for current user
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    /**
     * Generates password hash from password and sets it to the model
     *
     * @param string $password
     */
    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    /**
     * Generates "remember me" authentication key
     */
    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    /**
     * Generates new password reset token
     */
    public function generatePasswordResetToken()
    {
        $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    /**
     * Generates new token for email verification
     */
    public function generateEmailVerificationToken()
    {
        $this->verification_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    /**
     * Removes password reset token
     */
    public function removePasswordResetToken()
    {
        $this->password_reset_token = null;
    }
}
