<?php

namespace common\mosquitto;

use Yii;

/*
    aqui é o único sítio do projeto que fala com o mosquitto.
    basicamente os models chamam o FazPublishNoMosquitto com o canal e a mensagem, igual ao da aula.
    está numa classe à parte porque há dois models a usar (Notificacao e Triagem) e assim não se repete
*/
class Mosquitto
{
    const SERVIDOR = '127.0.0.1'; //o broker está na mesma máquina que o site
    const PORT = 1883;

    public static function FazPublishNoMosquitto($canal, $msg)
    {
        //tradução = o id tem de ser diferente em cada ligação, senão o broker expulsa a que já lá estava
        $clientId = 'prioris-' . uniqid();

        /* o try/catch não está na aula: se o mosquitto estiver desligado o yii transforma o aviso do php em erro
           e a página rebentava. basicamente assim o médico consegue trabalhar na mesma, só não sai o aviso */
        try {
            $mqtt = new phpMQTT(self::SERVIDOR, self::PORT, $clientId);

            if ($mqtt->connect(true, null, '', '')) {
                $mqtt->publish($canal, $msg, 0);
                $mqtt->close();
                return true;
            }
        } catch (\Exception $e) {
            Yii::warning('Mosquitto: ' . $e->getMessage());
        }
        return false;
    }
}
