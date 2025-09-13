<?php
namespace backend\controllers;

use yii\rest\ActiveController;
use yii\filters\Cors;

class ApiBaseController extends ActiveController
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // authenticator temporarily remove karo (OPTIONS preflight ke liye)
        if (isset($behaviors['authenticator'])) {
            $auth = $behaviors['authenticator'];
            unset($behaviors['authenticator']);
        }

        // CORS filter
        $behaviors['corsFilter'] = [
            'class' => Cors::class,
            'cors' => [
                'Origin' => ['http://localhost:8080'],  // frontend URL
                'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
                'Access-Control-Allow-Credentials' => true,
                'Access-Control-Max-Age' => 3600,
                'Access-Control-Allow-Headers' => ['Content-Type', 'Authorization', 'X-Requested-With'],
            ],
        ];

        // authenticator wapas add karo
        if (isset($auth)) {
            $behaviors['authenticator'] = $auth;
        }

        return $behaviors;
    }
}

