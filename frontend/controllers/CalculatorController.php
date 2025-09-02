<?php

namespace frontend\controllers;

use Yii;
use yii\base\InvalidArgumentException;
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use backend\models\Company;
use backend\models\CompanySearch;
use frontend\models\LmaFm;
use frontend\models\Lma;
use frontend\models\LmaPurchase;
use frontend\models\BioethanolImports;
use frontend\models\Inventory;
use frontend\models\ProjectedSales;
use frontend\models\Refinery;
use frontend\models\GasolineImport;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\base\Model;
use common\models\User;


class CalculatorController extends Controller
{
	public function actionGetOilData()
	{
		Yii::$app->response->format = Response::FORMAT_JSON;

        $quarter = (int) Yii::$app->request->post('quarter');
		$year = (int) Yii::$app->request->post('year');
		$aib = 0;   //allowed_import_bioethanol
		
		
		$comp_assigned = Yii::$app->user->identity->company_assignment_fkid;
        // Example query
        $reportLma = Lma::find()
            ->where(['year' => $year, 'quarter' => $quarter, 'company_fkid' => $comp_assigned])
            ->sum('lma_volume');
			
		$reportLmaPurchases = LmaPurchase::find()
            ->where(['year' => $year, 'quarter' => $quarter, 'company_fkid' => $comp_assigned, 'is_approve' => '1'])
            ->sum('lma_purchase_volume');
		
		$reportLmaFm = LmaFm::find()
            ->where(['year' => $year, 'quarter' => $quarter, 'company_fkid' => $comp_assigned, 'is_approve' => '1'])
            ->sum('lma_fm_volume');
		
		$reportBioImport = BioethanolImports::find()
			->where(['year' => $year, 'quarter' => $quarter, 'company_fkid' => $comp_assigned, 'is_approve' => '1'])
			->sum('import_volume');
			
		$reportInventory = Inventory::find()
			->where(['year' => $year, 'quarter' => $quarter, 'company_fkid' => $comp_assigned, 'is_approve' => '1'])
			->sum('inventory_volume');
			
		$reportProjSales = ProjectedSales::find()
			->where(['year' => $year, 'quarter' => $quarter, 'company_fkid' => $comp_assigned, 'is_approve' => '1'])
			->sum('proj_sales');
			
		$reportGasImport = GasolineImport::find()
			->where(['year' => $year, 'quarter' => $quarter, 'company_fkid' => $comp_assigned, 'is_approve' => '1'])
			->sum('gasoline_volume');
		
		$reportRefinery = Refinery::find()
			->where(['year' => $year, 'quarter' => $quarter, 'company_fkid' => $comp_assigned, 'is_approve' => '1'])
			->sum('refinery_volume');
			
		
        $reportLma = $reportLma ?: 0;
		$reportLmaPurchases = $reportLmaPurchases ?: 0;
        $reportLmaFm = $reportLmaFm ?: 0;
		$reportLmaBal = $reportLma - $reportLmaFm - $reportLmaPurchases;
		$reportBioImport = $reportBioImport ?: 0;
		$reportInventory = $reportInventory ?: 0;
		$reportProjSales = $reportProjSales ?: 0;
		$reportGasImport = $reportGasImport ?: 0;
		$reportRefinery = $reportRefinery ?: 0;
		
		if($reportLmaBal < 0)
		{
			$reportLmaBal = 0;
		}
		
		$new_gas_inventory = $reportInventory + $reportGasImport + $reportRefinery;
		$date_open =  Yii::$app->formatter->asDatetime(time(), 'php:Y-m-d');
		//$date_open = '2025-02-20';    //uncomment for testing purposes
		$curr_year = date('Y', strtotime($date_open));
		
		switch ((int)$quarter)  //switch case for allowable import bioethanol
		{
			case 1:
				if(strtotime($date_open) >= strtotime($year . '-02-21'))
				{
					$aib = $new_gas_inventory * .10;
				}
				else
				{
					$aib = $reportProjSales * .10;
				}
			break;
			case 2:
				if(strtotime($date_open)  >= strtotime($year . '-05-21'))
				{
					$aib = $new_gas_inventory * .10;
				}
				else
				{
					$aib = $reportProjSales * .10;
				}
			break;
			case 3:
				if(strtotime($date_open)  >= strtotime($year . '-08-21'))
				{
					$aib = $new_gas_inventory * .10;
				}
				else
				{
					$aib = $reportProjSales * .10;
				}
			break;
			case 4:
				if(strtotime($date_open)  >= strtotime($year . '-11-21'))
				{
					$aib = $new_gas_inventory * .10;
				}
				else
				{
					$aib = $reportProjSales * .10;
				}
			break;
		}
		
		$aib = ($aib + $reportLmaFm) - $reportLma;
		$bioImportBal = $aib - $reportBioImport;
        //$totalProfit = $totalProfit ?: 0;
		
		 return [
            'success' => true,
            'data' => [
                'report_lma' => number_format($reportLma,2,'.',','),
                'report_LmaFm' => number_format($reportLmaFm,2,'.',','),
				'report_LmaBal' => number_format($reportLmaBal,2,'.',','),
				'report_BioImport' => number_format($reportBioImport,2,'.',','),
				'report_BioImportBal' => number_format($bioImportBal,2,'.',','),
				'report_Inventory' => number_format($reportInventory,2,'.',','),
				'report_ProjSales' => number_format($reportProjSales ,2,'.',','),
				'report_date' => $date_open,
				'report_aib' => number_format($aib ,2,'.',','),
				'report_gas_import' => number_format($reportGasImport ,2,'.',','),
				'report_lma_purchase' => number_format($reportLmaPurchases ,2,'.',','),
				'report_refinery' => number_format($reportRefinery ,2,'.',','),
            ],
        ];
	}
	
	public function actionIndex()
	{
		 return $this->render('index');
		 /* , [
            'model' => $this->findModel($comp_id,$qtr),
        ]); */
	}
	
}
?>