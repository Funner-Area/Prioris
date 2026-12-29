<?php
// layout do adminte (copiado das example-views do dmstr). original em main.php.bak
$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-backend',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'backend\controllers',
    'bootstrap' => ['log'],
    'modules' => [
        'api' => [
            'class' => 'backend\modules\api\ModuleAPI',
        ],
    ],

    //só quem tem o acessoBackOffice (o admin) entra no backend, isto protege todas as páginas de uma vez
    //quem não tem faz logout e vai para o front, igual ao que fizemos no SiteController
    'as access' => [
        'class' => \yii\filters\AccessControl::class,
        'except' => ['site/login', 'site/error', 'site/logout', 'gii/*', 'debug/*','api/*'],
        'rules' => [
            [
                'allow' => true,
                'roles' => ['acessoBackOffice'],
            ],
        ],
        'denyCallback' => function ($rule, $action) {
            if (Yii::$app->user->isGuest) {
                return Yii::$app->user->loginRequired();
            }
            Yii::$app->user->logout(false);
            return $action->controller->redirect(Yii::$app->params['frontendUrl']);
        },
    ],
    'components' => [
        //desliga o bt5 no backend para não entrar em conflito com bt3 do adminlte
        'assetManager' => [
                'bundles' => [

                    'yii\bootstrap5\BootstrapAsset' => [
                        'css' => [],
                    ],
                    'yii\bootstrap5\BootstrapPluginAsset' => [
                        'js' => [],
                    ],
                    'dmstr\web\AdminLteAsset' => [
                        'skin' => 'skin-blue',
                    ]
                ],
        ],

        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                //login (não é um CRUD, por isso pluralize false: fica api/auth/login)
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'api/auth',
                    'pluralize' => false,
                    'extraPatterns' => [
                        'POST login' => 'login',
                        'POST signup' => 'signup',
                    ],
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'api/prioridade'
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'api/perfil',
                    'pluralize' => false,
                    'extraPatterns' => [
                        'GET' => 'view',
                        'PUT' => 'update',
                    ],
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'api/fluxograma',
                    'extraPatterns' => [
                        'GET {id}/perguntas' => 'perguntas',
                    ],
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'api/sala',
                ],
                //tradução = no url fica "triagens" (o yii sozinho punha só um s: "triagems")
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => ['api/triagens' => 'api/triagem'],
                    'extraPatterns' => [
                        'POST iniciar' => 'iniciar',
                        'GET ativa' => 'ativa',
                        'GET historico' => 'historico',
                        'GET por-confirmar' => 'por-confirmar',
                        'GET fila' => 'fila',
                        'GET {id}/pergunta' => 'pergunta',
                        'POST {id}/responder' => 'responder',
                        'POST {id}/cancelar' => 'cancelar',
                        'GET {id}/situacao' => 'situacao',
                        'GET {id}/respostas' => 'respostas',
                    ],
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => ['api/notificacoes' => 'api/notificacao'],
                    'extraPatterns' => [
                        'PUT {id}/lida' => 'lida',
                    ],
                ],

            ],
        ],

        'request' => [
            'csrfParam' => '_csrf-backend',
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ],
        ],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-backend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the backend
            'name' => 'advanced-backend',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
    ],
    'params' => $params,
];
