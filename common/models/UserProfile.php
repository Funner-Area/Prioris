<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "user_profile".
 *
 * @property int $user_id
 * @property string $nome
 * @property string|null $telefone
 * @property string|null $data_nascimento
 * @property string|null $num_utente
 * @property string|null $num_cedula
 * @property int|null $id_sala
 *
 * @property Sala $sala
 * @property User $user
 */
class UserProfile extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user_profile';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['telefone', 'data_nascimento', 'num_utente', 'num_cedula', 'id_sala'], 'default', 'value' => null],
            [['user_id', 'nome'], 'required'],
            [['user_id', 'id_sala'], 'integer'],
            [['data_nascimento'], 'safe'],
            [['nome'], 'string', 'max' => 255],
            [['telefone', 'num_cedula'], 'string', 'max' => 20],
            [['num_utente'], 'string', 'max' => 9],
            [['num_utente'], 'unique'],
            [['num_cedula'], 'unique'],
            [['user_id'], 'unique'],
            [['id_sala'], 'exist', 'skipOnError' => true, 'targetClass' => Sala::class, 'targetAttribute' => ['id_sala' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],

            ['telefone', 'match', 'pattern' => '/^[0-9]{9}$/', 'message' => 'O telefone tem 9 algarismos.'],
            ['num_utente', 'match', 'pattern' => '/^[0-9]{9}$/', 'message' => 'O nº de utente tem 9 algarismos.'],
            ['data_nascimento', 'date', 'format' => 'php:Y-m-d'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'user_id' => 'User ID',
            'nome' => 'Nome',
            'telefone' => 'Telefone',
            'data_nascimento' => 'Data Nascimento',
            'num_utente' => 'Num Utente',
            'num_cedula' => 'Num Cedula',
            'id_sala' => 'Id Sala',
        ];
    }

    /**
     * Gets query for [[Sala]].
     *
     * @return \yii\db\ActiveQuery
     */
    /*
    cenário do perfil: quando o utilizador edita o perfil só pode mexer nestes 4 campos.
    basicamente se alguém mandar um id_sala ou um num_cedula pelo F12, o load() ignora
    */

    const SCENARIO_PERFIL = 'perfil';
    public function scenarios(){
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_PERFIL] = ['nome', 'telefone', 'data_nascimento', 'num_utente'];
        return $scenarios;
    }

    public static function doUtilizador($userId){
        $perfil = UserProfile::findOne(['user_id' => $userId]);

        if ($perfil === null) {
            $perfil = new UserProfile();
            $perfil->user_id = $userId;
            $perfil->nome = User::findOne($userId)->username;
            $perfil->save(false);
        }
        return $perfil;
    }
    public function getSala()
    {
        return $this->hasOne(Sala::class, ['id' => 'id_sala']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

}
