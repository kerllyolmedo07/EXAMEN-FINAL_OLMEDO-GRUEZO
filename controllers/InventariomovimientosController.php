<?php

namespace app\controllers;

use Yii;
use app\models\Inventariomovimientos;
use app\models\InventariomovimientosSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl; // <-- Filtro esencial de control de acceso

/**
 * InventariomovimientosController implements the CRUD actions for Inventariomovimientos model.
 */
class InventariomovimientosController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        // Permitir visualizar el inventario/movimientos a cualquier usuario logueado
                        'actions' => ['index'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        // Acciones de manipulación de stock restringidas para la cuenta 'admin'
                        'actions' => ['view', 'create', 'update', 'delete'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->identity->username !== 'admin';
                        }
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all Inventariomovimientos models.
     */
    public function actionIndex()
    {
        $searchModel = new InventariomovimientosSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Inventariomovimientos model.
     */
    public function actionView($id_movimiento)
    {
        return $this->render('view', [
            'model' => $this->findModel($id_movimiento),
        ]);
    }

    /**
     * Creates a new Inventariomovimientos model.
     */
    public function actionCreate()
    {
        $model = new Inventariomovimientos();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id_movimiento' => $model->id_movimiento]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Inventariomovimientos model.
     */
    public function actionUpdate($id_movimiento)
    {
        $model = $this->findModel($id_movimiento);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id_movimiento' => $model->id_movimiento]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Inventariomovimientos model.
     */
    public function actionDelete($id_movimiento)
    {
        $this->findModel($id_movimiento)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Inventariomovimientos model based on its primary key value.
     */
    protected function findModel($id_movimiento)
    {
        if (($model = Inventariomovimientos::findOne(['id_movimiento' => $id_movimiento])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}