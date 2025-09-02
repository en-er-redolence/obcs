<?php

namespace backend\assets;

use yii\web\AssetBundle;

class DataTablesAsset extends AssetBundle
{
    public $basePath = '@backend/web/DataTables';
    public $baseUrl = '/DataTables'; // relative to backend/web

    public $css = [
        'css/jquery.dataTables.min.css',
    ];

    public $js = [
        'js/jquery.dataTables.min.js',
    ];

    public $depends = [
        'yii\web\JqueryAsset',
    ];
}