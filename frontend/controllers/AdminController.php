<?php
namespace frontend\controllers;

use yii\web\Controller;

class AdminController extends Controller
{
    public function actionHome()
    {
        return $this->render('@frontend/views/Admin/home'); // ye frontend/views/Admin/home.php load karega
    }
}
