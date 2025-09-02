<?php
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

$this->title = 'Online Bioethanol Calculation System';
$this->params['breadcrumbs'] = [['label' => $this->title]];

$clientType = Yii::$app->user->identity->companyAssigned->client_type_fkid;
?>
<head>
	<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>



<body>
<div id="error-message"></div>
<div class="container-fluid obcs-form">
<div id="ajax-loader" 
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(255,255,255,0.7); z-index:9999; text-align:center;">
    <img src="<?= Url::to('@web/img/loading.gif') ?>" 
         style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%);" 
         alt="Loading...">
</div>
<div class="card report-form watermark-div" >
    <div class="card-body">
			<div align="center"><h1>Online Bioethanol Calculation System</h1></div>
			<div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap; margin-bottom: 1rem;">
  
			  <label for="txtObcsYear">Year:</label>
			  <input 
				type="text" 
				id="year" 
				maxlength="4" 
				placeholder="Input Year"
				style="padding: 5px; width: 100px;"
			  />

			  <label for="selQuarter">Quarter:</label>
			  <select 
				name="quarter" 
				id="quarter"
				class = "form-control"
				style="padding: 5px; width: 50px;"
			  >
				<option value="1">1</option>
				<option value="2">2</option>
				<option value="3">3</option>
				<option value="4">4</option>
			  </select>
				<i id="txtDate" align="right"></i>
		</div>
       <div class="row">
    <!-- Local Bioethanol -->
    <div id="whole-form" class="col-md-4 col-sm-6 col-12">
        <div class="info-box flex-column p-0 w-100" style = "height: 300px;">
            <!-- Header bar -->
            <div class="d-flex align-items-center p-2 w-100" style="background-color: #17a2b8; border-radius: 0.25rem 0.25rem 0 0;">
                <i class="fas fa-gas-pump text-white me-2"></i>
                <h5 class="mb-0 text-white" style="font-weight: bold;">Local Bioethanol</h5>
            </div>
            <!-- Form content -->
            <div class="info-box-content w-100 d-flex flex-column" style="padding: 0;">
                <form action="your-action-url" method="post" class="p-3 border rounded-bottom shadow-sm w-100 flex-grow-1" style="margin-top: 0;">
                    <div class="d-flex align-items-center mb-2">
                        <label for="txtLMA" class="mb-0" style="font-size: 0.825rem; width: 200px;">Issued LMA(kL)</label>
                        <input type="text" id="txtLMA" name="inputField" class="form-control form-control-sm" style="width: 80px;" disabled>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <label class="mb-0" style="font-size: 0.825rem; width: 200px;">LMA-FM(kL)</label>
                        <input type="text" id="txtLMAFM" name="inputField" class="form-control form-control-sm" style="width: 80px;" disabled>
                    </div>
					 <div class="d-flex align-items-center mb-2">
                        <label class="mb-0" style="font-size: 0.825rem; width: 200px;">Total LMA Purchased(kL)</label>
                        <input type="text" id="txtLMAPur" name="inputField" class="form-control form-control-sm" style="width: 80px;" disabled>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <label class="mb-0" style="font-size: 0.825rem; width: 200px;">LMA Balance(kL)</label>
                        <input type="text" id="txtLMABal" name="inputField" class="form-control form-control-sm" style="width: 80px;" disabled>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <label class="mb-0" style="font-size: 0.825rem;width: 200px;">Add Local Purchase</label>
                        <input type="text" id="txtAddLMA" name="inputField" class="form-control form-control-sm" style="width: 80px;">
                    </div>
                    <div class="text-end mt-auto">
                        <button type="button" id="btnSaveLMA" class="btn btn-sm" 
                                style="background-color: #d35400; border-color: #d35400; color: white;">
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bioethanol Imports -->
    <div class="col-md-4 col-sm-6 col-12">
        <div class="info-box flex-column p-0 w-100" style = "height: 300px;">
            <!-- Header bar -->
            <div class="d-flex align-items-center p-2 w-100" style="background-color: #17a2b8; border-radius: 0.25rem 0.25rem 0 0;">
                <i class="fas fa-gas-pump text-white me-2"></i>
                <h5 class="mb-0 text-white" style="font-weight: bold;">Bioethanol Imports</h5>
            </div>
            <!-- Form content -->
            <div class="info-box-content w-100" id="bio-import-form" style="padding: 0;">
                <form action="your-action-url"  method="post" class="p-3 border rounded-bottom shadow-sm w-100" style="margin-top: 0;">
                    <div class="d-flex align-items-center mb-2">
                        <label for="txtAllowBioImport" class="mb-0" style="font-size: 0.825rem; width: 200px;">Allowable Import(kL)</label>
                        <input type="text" id="txtAllowBioImport" name="inputField" class="form-control form-control-sm" style="width: 80px;" disabled>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <label for="txtBioImport" class="mb-0" style="font-size: 0.825rem; width: 200px;">Total Import(kL)</label>
                        <input type="text" id="txtBioImport" name="inputField" class="form-control form-control-sm" style="width: 80px;" disabled>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <label for="txtBioImportBal" class="mb-0" style="font-size: 0.825rem; width: 200px;">Import Balance(kL)</label>
                        <input type="text" id="txtBioImportBal" name="inputField" class="form-control form-control-sm" style="width: 80px;" disabled>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <label for="txtAddBioImport" class="mb-0" style="font-size: 0.825rem;width: 200px;">Add Import(kL)</label>
                        <input type="text" id="txtAddBioImport" name="inputField" class="form-control form-control-sm" style="width: 80px;">
                    </div>
                    <div class="text-end">
                        <button type="button" id="btnSaveImport" class="btn btn-sm" 
                                style="background-color: #d35400; border-color: #d35400; color: white;" disabled>
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Gasoline -->
    <div class="col-md-4 col-sm-6 col-12">
        <div class="info-box flex-column p-0 w-100" style = "height: 300px;">
            <!-- Header bar -->
            <div class="d-flex align-items-center p-2 w-100" style="background-color: #17a2b8; border-radius: 0.25rem 0.25rem 0 0;">
                <i class="fas fa-gas-pump text-white me-2"></i>
                <h5 class="mb-0 text-white" style="font-weight: bold;">Gasoline</h5>
            </div>
            <!-- Form content -->
           <div class="info-box-content w-100" style="padding: 0;">
                <form action="your-action-url" method="post" class="p-3 border rounded-bottom shadow-sm w-100" style="margin-top: 0;">
                    <div class="d-flex align-items-center mb-2">
                        <label for="txtProjSales" class="mb-0" style="font-size: 0.825rem; width: 200px;">Projected E10 Sales</label>
                        <input type="text" id="txtProjSales" name="inputField" class="form-control form-control-sm" style="width: 80px;" disabled>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <label for="txtInventory" class="mb-0" style="font-size: 0.825rem; width: 200px;">Beginning Inventory</label>
                        <input type="text" id="txtInventory" name="inputField" class="form-control form-control-sm" style="width: 80px;" disabled>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <label for="txtGasImport" class="mb-0" style="font-size: 0.825rem; width: 200px;">Total Gasoline Imports(kL)</label>
                        <input type="text" id="txtGasImport" name="inputField" class="form-control form-control-sm" style="width: 80px;" disabled>
                    </div>
				<?php
					if ($clientType === 2)
					{
				?>
					<div class="d-flex align-items-center mb-2">
						<label for="txtRefinery" class="mb-0" style="font-size: 0.825rem; width: 200px;">Refinery Product(kL)</label>
						<input type="text" id="txtRefinery" name="inputField" class="form-control form-control-sm" style="width: 80px;" disabled>
					</div>	
				<?php
					}							
				?>
                    <div class="d-flex align-items-center mb-3">
                        <label class="mb-0" style="font-size: 0.825rem;width: 200px;">Add Import(kL)</label>
                        <input type="text" id="txtAddGasoline" name="inputField" class="form-control form-control-sm" style="width: 80px;">
                    </div>
                    <div class="text-end">
                        <button type="button" id="btnSaveGasoline" class="btn btn-sm" 
                                style="background-color: #d35400; border-color: #d35400; color: white;">
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
		<div id="blinking-text-positive" align="center" style="visibility: hidden;"><h2 style="color: green;"> IMPORTATION IS ACCEPTABLE!!!</h2> </div>
		<div id="blinking-text-negative" align="center" style="visibility: hidden;"><h2 style="color: red;"> IMPORTATION IS NOT ALLOWED!!!</h2> </div>
        <div class="text-center mt-3">
			<button type="button" id="btn-calculate" class="btn btn-primary btn-sm">Calculate</button>
			<button type="button" id="btn-restore" class="btn btn-secondary btn-sm">Restore</button>
			<?= Html::resetButton('<i class="bi bi-arrow-counterclockwise"></i> Clear', [
				'type' => 'reset',
				'class' => 'btn btn-outline-secondary btn-sm ms-2',
				'id' => 'btnReset'
			]) ?>
		</div>
    </div>
</div>
</div>
</body>
<?php
$ajaxUrl = Url::to(['calculator/get-oil-data']);
$createLMAUrl = \yii\helpers\Url::to(['lma-purchase/create']);
$createGasolineUrl = \yii\helpers\Url::to(['gasoline-import/create']);
$createBioImportUrl = \yii\helpers\Url::to(['bioethanol-imports/create']);
$js = <<<JS
	// ====================== GLOBAL VARIABLES ======================
	var bgIntervalPositive = null, textIntervalPositive = null;
	var bgIntervalNegative = null, textIntervalNegative = null;

	var togglePositive = false, blinkTextPositive = false;
	var toggleNegative = false, blinkTextNegative = false;

	var color1 = 'rgba(255, 255, 0, 0.5)'; // yellow
	var color2 = 'rgba(255, 255, 255, 0.5)'; // white
	var color3 = 'rgba(255, 0, 0, 0.5)';   // red

	var lastAjaxData = null; //default value from ajax
	// ====================== BLINKING FUNCTIONS ======================
	function startBlinkingPositive() {
		stopBlinkingPositive();
		bgIntervalPositive = setInterval(function() {
			$('#bio-import-form').css('background-color', togglePositive ? color1 : color2);
			togglePositive = !togglePositive;
		}, 700);

		textIntervalPositive = setInterval(function() {
			$('#blinking-text-positive').css('visibility', blinkTextPositive ? 'visible' : 'hidden');
			blinkTextPositive = !blinkTextPositive;
		}, 700);
	}

	function stopBlinkingPositive() {
		clearInterval(bgIntervalPositive);
		clearInterval(textIntervalPositive);
		bgIntervalPositive = textIntervalPositive = null;
		togglePositive = blinkTextPositive = false;
		$('#blinking-text-positive').css('visibility', 'hidden');
		$('#bio-import-form').css('background-color', color2);
	}

	function startBlinkingNegative() {
		stopBlinkingNegative();
		bgIntervalNegative = setInterval(function() {
			$('#bio-import-form').css('background-color', toggleNegative ? color3 : color2);
			toggleNegative = !toggleNegative;
		}, 700);

		textIntervalNegative = setInterval(function() {
			$('#blinking-text-negative').css('visibility', blinkTextNegative ? 'visible' : 'hidden');
			blinkTextNegative = !blinkTextNegative;
		}, 700);
	}

	function stopBlinkingNegative() {
		clearInterval(bgIntervalNegative);
		clearInterval(textIntervalNegative);
		bgIntervalNegative = textIntervalNegative = null;
		toggleNegative = blinkTextNegative = false;
		$('#blinking-text-negative').css('visibility', 'hidden');
		$('#bio-import-form').css('background-color', color2);
	}

	function stopAllBlinking() {
		stopBlinkingPositive();
		stopBlinkingNegative();
	}
	function allInputsAreZero(formSelector) {
		let allZero = true;

		$(formSelector).find('input').each(function() {
			// Convert value to number (0 if empty or invalid)
			let val = parseFloat($(this).val().replace(/,/g,'')) || 0;

			if (val !== 0) {
				allZero = false;
				return false; // break loop early
			}
		});

		return allZero;
	}
	$('#btn-restore').click(function() {   //RESTORE DEFAULT VALUES FROM AJAX
		if (lastAjaxData) {
			$('#txtLMA').val(lastAjaxData.report_lma);
			$('#txtLMAFM').val(lastAjaxData.report_LmaFm);
			$('#txtLMABal').val(lastAjaxData.report_LmaBal);
			$('#txtBioImport').val(lastAjaxData.report_BioImport);
			$('#txtBioImportBal').val(lastAjaxData.report_BioImportBal);
			$('#txtProjSales').val(lastAjaxData.report_ProjSales);
			$('#txtInventory').val(lastAjaxData.report_Inventory);
			$('#txtAllowBioImport').val(lastAjaxData.report_aib);
			$('#txtGasImport').val(lastAjaxData.report_gas_import);
			$('#txtDate').html(lastAjaxData.report_date);
			$('#txtLMAPur').val(lastAjaxData.report_lma_purchase);

			// Stop blinking and reset background
			stopAllBlinking();
			$('#bio-import-form').css('background-color', color2);

			// Optionally disable buttons again
			$('#btnSaveImport').attr('disabled', true);
		} else {
			alert('No default data available. Please fetch data first.');
		}
	});
	$('#btnReset').click(function(e){  //CLEARS ALL VALUES FROM THE FROM THE FORM
		e.preventDefault();
		
		// Clear all input values
		$('.report-form input,#whole-form input, #bio-import-form input').val(0);

		// Stop any blinking
		stopAllBlinking();

		// Reset background color
		$('#bio-import-form').css('background-color', color2);

		// Disable save buttons
		$('#btnSaveImport').attr('disabled', true);
		$('#btnSaveLMA').attr('disabled', true);
		//$('#btnSaveGasoline').attr('disabled', true);
	});
function fetchReportData() {
    var year = $('#year').val();
    var quarter = $('#quarter').val();
	
    if (year && quarter) {
        $.ajax({
            url: '{$ajaxUrl}',
            type: 'POST',
            data: {year: year, quarter: quarter},
			beforeSend: function() {
                $('#ajax-loader').show();
            },
            success: function(response) {
                if (response.success) {
                    $('#txtLMA').val(response.data.report_lma);
                    $('#txtLMAFM').val(response.data.report_LmaFm);
                    $('#txtLMABal').val(response.data.report_LmaBal);
					$('#txtBioImport').val(response.data.report_BioImport);
					$('#txtBioImportBal').val(response.data.report_BioImportBal);
					$('#txtProjSales').val(response.data.report_ProjSales);
					$('#txtInventory').val(response.data.report_Inventory);
					$('#txtAllowBioImport').val(response.data.report_aib);
					$('#txtGasImport').val(response.data.report_gas_import);
					$('#txtDate').html(response.data.report_date);
					$('#txtLMAPur').val(response.data.report_lma_purchase);
					$('#txtRefinery').val(response.data.report_refinery);
					
					lastAjaxData = response.data;
					stopAllBlinking();	
                    
                } else {
                    $('#txtLMA, #txtLMAFM, #txtLMABal').val('');
                    alert('No data found for this period.');
                }
				
				var lmaBal = parseFloat(response.data.report_LmaBal.replace(/,/g, ''));
				console.log('report_LmaBal:', response.data.report_LmaBal);
				console.log('lmaBal parsed:', lmaBal);
				
				if(lmaBal <= 0)
				{
					if(allInputsAreZero('#whole-form'))
					{
						$('#btnSaveImport').attr('disabled', true);
						//startBlinkingNegative();
					}
					else
					{
						$('#btnSaveImport').removeAttr('disabled');
						//startBlinkingPositive();
					}
					
				}else
				{
					$('#btnSaveImport').attr('disabled', true);
					//startBlinkingNegative();
					
				}
            },
             error: function(xhr, status, error) {
                //alert('Error fetching data: ' + status + ' - ' + error + '\\n' + xhr.responseText);
				$('#error-message').html('Error fetching data: ' + status + ' - ' + error + '\\n' + xhr.responseText);
            },
			 complete: function() {
                $('#ajax-loader').hide();
            }
        });
    }
}

$('#year, #quarter').change(fetchReportData);
$('#btnSaveLMA').click(function()
{
    var year = $('#year').val();
    var quarter = $('#quarter').val();
     var lma_purchase_volume = $('#txtAddLMA').val();
    /* var lmaFm = $('#txtLMAFM').val();
    var lmaBal = $('#txtLMABal').val();
    var addLMA = $('#txtAddLMA').val(); */

   if(lma_purchase_volume > 0)
	{
		// URL to /create with GET parameters
		var url = "$createLMAUrl?"  + $.param({
			year: year,
			quarter: quarter,
			lma_purchase_volume: lma_purchase_volume,
		   
		});
		
		// Redirect
		window.location.href = url;
	}
	else
	{
		alert('LMA Purchase volume should be greater than zero!');
	}
});
$('#btnSaveImport').click(function()
{
    var year = $('#year').val();
    var quarter = $('#quarter').val();
     var import_volume = $('#txtAddBioImport').val();
    
	if(import_volume > 0)
	{
		// URL to /create with GET parameters
		var url = "$createBioImportUrl?"  + $.param({
			year: year,
			quarter: quarter,
			import_volume: import_volume,
		   
		});
		
		// Redirect
		window.location.href = url;
	}
	else
	{
		alert('Bioethanol Import volume should be greater than zero!');
	}
    

    
});
$('#btnSaveGasoline').click(function()
{
    var year = $('#year').val();
    var quarter = $('#quarter').val();
    var gasoline_volume = $('#txtAddGasoline').val();
    /* var lmaFm = $('#txtLMAFM').val();
    var lmaBal = $('#txtLMABal').val();
    var addLMA = $('#txtAddLMA').val(); */

   if(gasoline_volume > 0)
	{
		// URL to /create with GET parameters
		var url = "$createGasolineUrl?"  + $.param({
			year: year,
			quarter: quarter,
			gasoline_volume: gasoline_volume,
		   
		});
		
		// Redirect
		window.location.href = url;
	}
	else
	{
		alert('Gasoline Import Volume should be greater than zero!');
	}
});
/*  -Under LMA tab:
1. please rename LMA to Issued LMA.
2. Add total LMA (based po ito sa total notices- yun Add LMA na input nila.) If mapansin mo, wala tayo Total LMA, just like sa Total Gasoline Imports & Total Imports (under Bioethanol imports)

Decision factor for allowed bioethanol imports:
A- Importation is acceptable,  if Total LMA is GREATER than Total Imports (based on Add Bioethanol imports);

B-if may add value sa importation, dpat NOT Greater than sa balance nya for importation.

C-0 ung LMA balance nya (4000 po kunwari ung LMA purchae kc may balance pa xa na 4000 para maging 0)

For the 1st month of the qtr:
Decision: Importation is Acceptable, if oil company can meet condition A&B.

For the 2nd month of the qtr, isabay natin sa "SWiTCH" conditions BC should be met */

/* ito po decision factor for Add volume imports (under Bioethanol imports):

1st month of the qtr- importation is allowed, if condition A&B are satisfied

2nd month of the qtr (sabay po sa SWITCH, 21st of the month)- importation is allowed, if BC conditions are satisfied */


$('#btn-calculate').click(function()
{
	let inputs = ['#txtAddLMA', '#txtLMAPur', '#txtAddBioImport'];
	inputs.forEach(id => {
		let val = parseFloat($(id).val().replace(/,/g,'')) || 0;
		$(id).val(val);
	});
	
	$('#txtLMA').val(lastAjaxData.report_lma);
	$('#txtLMAFM').val(lastAjaxData.report_LmaFm);
	$('#txtLMABal').val(lastAjaxData.report_LmaBal);
	$('#txtBioImport').val(lastAjaxData.report_BioImport);
	$('#txtBioImportBal').val(lastAjaxData.report_BioImportBal);
	$('#txtProjSales').val(lastAjaxData.report_ProjSales);
	$('#txtInventory').val(lastAjaxData.report_Inventory);
	$('#txtAllowBioImport').val(lastAjaxData.report_aib);
	$('#txtGasImport').val(lastAjaxData.report_gas_import);
	$('#txtDate').html(lastAjaxData.report_date);
	$('#txtLMAPur').val(lastAjaxData.report_lma_purchase);
	var year = parseFloat($('#year').val().replace(/,/g, ''));
    var quarter = parseFloat($('#quarter').val().replace(/,/g, ''));
    var asLMA = parseFloat($('#txtAddLMA').val().replace(/,/g, ''));
	var lma_bal = parseFloat($('#txtLMABal').val().replace(/,/g, ''));
	var asBioImport = parseFloat($('#txtAddBioImport').val().replace(/,/g, ''));  //input on bio import
	var bio_import_bal = parseFloat($('#txtBioImportBal').val().replace(/,/g, '')); //bioimport balance
	var lma_purchased = parseFloat($('#txtLMAPur').val().replace(/,/g, ''));
	var import_purchased = parseFloat($('#txtBioImport').val().replace(/,/g, '')); //bio import total purchased
	var rep_date = new Date($('#txtDate').text().trim());
	var first_qtr_date = new Date('2025-02-21');
	var second_qtr_date = new Date('2025-05-21');
	var third_qtr_date = new Date('2025-08-21');
	var fourth_qtr_date = new Date('2025-11-21');
	/* var parts = rep_date.split('-');
	var dateObj = new Date(new Date().getFullYear(), parts[0] - 1, parts[1]);
	var rep_month = dateObj.getMonth(); */
	var color1 = 'rgba(255, 255, 0, 0.5)'; // yellow
	var color2 = 'rgba(255, 255, 255, 0.5)'; // white
	var color3 = 'rgba(255, 0, 0, 0.5)';   // red
	var blinkText = false; // start hidden
	
	//console.log(values);
	if (isNaN(year) || isNaN(quarter) || isNaN(asLMA) || isNaN(lma_bal) || isNaN(bio_import_bal)) //checker for Not a Number value
	{
		alert('Please avoid missing values');
		//alert(rep_month);
	}
	else
	{
		//start the logic of the calculator
		
		lma_bal = lma_bal - asLMA;
		lma_purchased = lma_purchased + asLMA;
		new_bio_import_bal = bio_import_bal - asBioImport;
		import_purchased = import_purchased + asBioImport;
		
		if(lma_bal <= 0)
		{
			lma_bal = 0;
		}
	
		$('#txtLMABal').val(lma_bal);
		$('#txtLMAPur').val(lma_purchased);
		$('#txtBioImportBal').val(new_bio_import_bal);
		$('#txtBioImport').val(import_purchased);
		
		if((quarter === 1 && rep_date >= first_qtr_date) || 
			(quarter === 2 && rep_date >= second_qtr_date) || 
			(quarter === 3 && rep_date >= third_qtr_date) || 
			(quarter === 4 && rep_date >= fourth_qtr_date))
			{
				// Satisfy B&C
			
				
				if((new_bio_import_bal >= 0) && (lma_bal <= 0))
				{
					//satisfied enable button
					$('#btnSaveImport').removeAttr('disabled');
					stopAllBlinking();           // stop any previous blinking
					startBlinkingPositive();     // start positive blinking
				}
				else
				{
					//not satisfied
				
					 $('#btnSaveImport').attr('disabled', true);
					 stopAllBlinking();           // stop any previous blinking
					 startBlinkingNegative();     // start negative blinking	
				}
			}
		else
		{
			//satisfy A&B
			if((lma_purchased >= import_purchased) && (asBioImport <= bio_import_bal ))
			{
				//satisfied enable button
				$('#btnSaveImport').removeAttr('disabled');
				stopAllBlinking();           // stop any previous blinking
				startBlinkingPositive();     // start positive blinking
				
				
			}
			else
			{
				//not satisfied
				if(asBioImport <= bio_import_bal)
				{
					$('#btnSaveImport').removeAttr('disabled');
					stopAllBlinking();           // stop any previous blinking
					startBlinkingPositive();     // start positive blinking
				}
				else
				{
					 $('#btnSaveImport').attr('disabled', true);
					 stopAllBlinking();           // stop any previous blinking
					 startBlinkingNegative();     // start negative blinking
				}
				
			}
			
		}
	}
});
JS;

$this->registerJs($js);

$this->registerCss("
.watermark-div {
    position: relative;
    width: 100%;
    background-color: #ffffff; /* fallback background */
    overflow: hidden; /* ensure watermark stays inside */
    min-height: 400px; /* optional */
}

.watermark-div::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url('" . Url::to('@web/img/doe-logo.jpg') . "') no-repeat center center;
    background-size: 100% auto; /* stretch width to 100%, maintain aspect ratio */
    opacity: 0.09;
    z-index: 0;
}

.watermark-div > * {
    position: relative;
    z-index: 1;
}

.info-box {
    display: flex;
    flex-direction: column;
    height: 100%;
    border-radius: 0.25rem;
    box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
    overflow: hidden;
}

.info-box .info-box-content {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.info-box form {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.info-box .info-box-header {
    display: flex;
    align-items: center;
    padding: 0.5rem 1rem;
    background-color: #17a2b8;
    color: #fff;
    font-weight: bold;
}

.info-box .info-box-header i {
    margin-right: 0.5rem;
}
");

?>