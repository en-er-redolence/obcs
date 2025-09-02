<?php
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Login';
?>

<style>
html, body {
    height: 100%;
    margin: 0;
}

.login-page {
    background: url('/images/login-bg.jpg') no-repeat center center fixed;
    background-size: cover;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
}

.login-card {
    width: 400px;          /* fixed width */
    max-height: 90vh;      /* never taller than viewport */
    background: rgba(255,255,255,0.9);
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 0 20px rgba(0,0,0,0.3);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    overflow-y: auto;      /* scroll only inside card if needed */
}

.login-card h1 {
    font-weight: 600;
    margin-bottom: 20px;
    text-align: center;
    flex-shrink: 0;
}

.login-links {
    font-size: 0.9rem;
    color: #555;
    text-align: center;
    margin-top: 10px;
}

.login-links a {
    text-decoration: none;
    color: #007bff;
}

.login-links a:hover {
    text-decoration: underline;
}
</style>

<div class="login-page">
    <div class="login-card">
        <h1><?= Html::encode($this->title) ?></h1>

        <?php if (Yii::$app->session->hasFlash('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= Yii::$app->session->getFlash('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>
            <?= $form->field($model, 'username')->textInput(['autofocus' => true]) ?>
            <?= $form->field($model, 'password')->passwordInput() ?>

            <div class="form-group">
                <?= Html::submitButton('Login', ['class' => 'btn btn-primary w-100']) ?>
            </div>

            <div class="login-links">
                <?= Html::a('Forgot Password?', ['site/request-password-reset']) ?><br>
                Need new verification email? <?= Html::a('Resend', ['site/resend-verification-email']) ?><br>
                <?= Html::a('Create Account', ['site/signup']) ?>
            </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>