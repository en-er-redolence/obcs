<?php
use hail812\adminlte\widgets\Menu;
use yii\helpers\Html;
use yii\helpers\Url;
use common\models\User;

$user = Yii::$app->user->identity;
if (Yii::$app->user->isGuest || $user->role !== 'admin') {
    // Redirect to login page if the user is not an admin
    return $this->redirect(Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/index']));
    //return;
}
// Check if companyAssigned is not null before accessing its property
//$companyCode = $user->companyAssigned ? $user->companyAssigned->company_code : null;
?>
<?php if (!Yii::$app->user->isGuest): ?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <!-- Brand Logo -->
  
	 <a href="<?= Yii::$app->homeUrl ?>" class="brand-link" style="text-decoration: none; color: #c2c7d0;">
		<img src="<?= Url::to('@web/img/oimb-logo.jpg') ?>" class="brand-image img-circle elevation-3"  style="width: 35px; height: 35px; opacity: .8;" alt="OIMB Image">
        <span class="brand-text font-weight-light" >AdminOBCS</span>
    </a>
    <!-- Sidebar -->
    <div class="sidebar">

        <!-- Sidebar user panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
				<img src="<?= Url::to('@web/img/doe-logo.jpg') ?>" class="img-circle elevation-2" alt="DOE Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">
                    <?= Yii::$app->user->isGuest ? 'Guest' : Html::encode(Yii::$app->user->identity->username) ?>
                </a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <?= Menu::widget([
                'options' => [
                    'class' => 'nav nav-pills nav-sidebar flex-column',
                    'data-widget' => 'treeview',
                    'role' => 'menu',
                    'data-accordion' => 'false',
                ],
                'items' => [
                    ['label' => 'Dashboard', 'icon' => 'tachometer-alt', 'url' => ['/site/index']],
                    
                    [
                        'label' => 'Admin',
                        'icon' => 'user-shield',
                        'url' => '#',
                        'items' => [
                            [
								'label' => 'Users', 
								'icon' => 'fas fa-users', 
								'url' => ['/user/index'],
								/* 'items' =>[
								[
									'label' => 'All Users',
									'icon' => 'fas fa-user-secret',
									'url' => ['/user/index'],
									
								],
								
								] */
							
							],
                            ['label' => 'Roles', 'icon' => 'key', 'url' => ['/auth-item/index']],
							['label' => 'Company', 'icon' => 'building', 'url' => ['/company/index']],
							
                        ],
                    ],
					[
                        'label' => 'Gasoline',
                        'icon' => 'gas-pump',
                        'url' => '#',
                        'items' => [
                            [
								'label' => 'E10 Sales', 
								'icon' => 'fas fa-chart-line', 
								'url' => ['/projected-sales/index'],
							],
                            ['label' => 'Inventory', 'icon' => 'fas fa-clipboard-list', 'url' => ['/inventory/index']],
							['label' => 'Gasoline Imports', 'icon' => 'fas fa-ship', 'url' => ['/gasoline-import/index']],
							['label' => 'Refinery Production', 'icon' => 'fas fa-industry', 'url' => ['/refinery/index']],
                        ],
                    ],
                    [
                        'label' => 'LMA',
                        'icon' => 'gas-pump',
                        'url' => '#',
                        'items' => [
                            
                            //['label' => 'LMA', 'icon' => 'gas-pump', 'url' => ['/lma/index']],
							['label' => 'LMA Assigned', 'icon' => 'gas-pump', 'url' => ['/lma/index']],
							['label' => 'LMA Force Majeure', 'icon' => 'exclamation-triangle', 'url' => ['/lma-fm/index']],
							['label' => 'LMA Purchases', 'icon' => 'fas fa-cart-plus', 'url' => ['/lma-purchase/index']],
							
                        ],
                    ],
                    
					//['label' => 'LMA Force Majeure', 'icon' => 'exclamation-triangle', 'url' => ['/lma-fm/index']],
                    ['label' => 'Settings', 'icon' => 'cogs', 'url' => ['/settings/index']],
                ],
            ]) ?>
        </nav>

    </div>
    <!-- /.sidebar -->
</aside>

<?php endif; ?>