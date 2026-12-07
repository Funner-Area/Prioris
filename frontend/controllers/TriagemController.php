<?php

namespace frontend\controllers;

class TriagemController extends \yii\web\Controller
{
    public function actionConfirmar()
    {
        return $this->render('confirmar');
    }

    public function actionEstado()
    {
        return $this->render('estado');
    }

    public function actionFila()
    {
        return $this->render('fila');
    }

    public function actionPorConfirmar()
    {
        return $this->render('por-confirmar');
    }

    public function actionVer()
    {
        return $this->render('ver');
    }

}
