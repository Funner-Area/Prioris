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

}
