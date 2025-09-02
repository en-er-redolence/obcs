<?php
return [
	'id' => 'app-common',
	'basePath' => dirname(__DIR__),
	'timeZone' => 'Asia/Manila', // ✅ Set the timezone globally here
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'components' => [
		'log' => [
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                    'logFile' => '@runtime/logs/app.log',  // Logs errors into a file
                ],
            ],
        ],
		
		 // other components ...
		'authManager' => [
			'class' => 'yii\rbac\DbManager', // or PhpManager if you want files instead of DB
		],
		
		
    ],

];
