<?php
$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-frontend',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'frontend\controllers',
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-frontend',
			 'baseUrl' => '/obcs/client',
        ],
       'user' => [
			'identityClass' => 'common\models\User',
			'enableAutoLogin' => true,
			'identityCookie' => [
				'name' => '_identity-common',
				'path' => '/', // must be shared
			],
		],
		'session' => [
			'name' => 'COMMONSESSID',
			'cookieParams' => [
				'path' => '/', // must be shared
			],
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
		
		'urlManager' => [
			'enablePrettyUrl' => true,
			'showScriptName' => false,
			'baseUrl' => '/obcs/client', // ✅ Add this line
			'rules' => [
				// add custom rules here if needed
			],
		],
		/* 'urlManagerBackend' => [
			'class' => 'yii\web\UrlManager',
			'baseUrl' => 'http://localhost/obcs/backend/web',
			'enablePrettyUrl' => true,
			'showScriptName' => false,
		], */
		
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
