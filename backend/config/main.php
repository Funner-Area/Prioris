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
                'POST api/login' => 'api/auth/login',
                'POST api/logout' => 'api/auth/logout',
                'GET api/me' => 'api/auth/me',
                'POST api/refresh' => 'api/auth/refresh',
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'api/prioridade',
                    'pluralize' => true,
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
        /*
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
            ],
        ],
        */
    ],
    'params' => $params,
];
