<?php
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
    'modules' => [],
    'components' => [
        'request' => [
			'baseUrl' => '/obcs/oimb-admin',
			'csrfParam' => '_csrf-backend',
		],
        'user' => [
			'identityClass' => 'common\models\User',
			'enableAutoLogin' => true,
			'identityCookie' => [
				'name' => '_identity-common', // same name as frontend
				'path' => '/',                 // shared path
			],
		],
		'session' => [
			'name' => 'COMMONSESSID',         // same name as frontend
			'cookieParams' => [
				'path' => '/',                // shared path
			],
		],
        'cache' => [
            'class' => \yii\caching\FileCache::class,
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
		
		'urlManagerFrontend' => [
			'class' => 'yii\web\UrlManager',
			'baseUrl' => 'http://localhost/obcs', // adjust this to match your real frontend URL
			'enablePrettyUrl' => true,
			'showScriptName' => false,
			'enableStrictParsing' => false,
		],
		
        'urlManager' => [
			'enablePrettyUrl' => true,
			'showScriptName' => false,
			'baseUrl' => '/obcs/oimb-admin', // 👈 this is what you're asking for
			'rules' => [],
		],
		
		//AdminLTE3 
		
		/*  'view' => [
			'theme' => [
				'pathMap' => [
					'@app/views' => '@vendor/hail812/yii2-adminlte3/src/views'
				],
			],
		], */
       
    ],
    'params' => $params,
];
