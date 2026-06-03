<?php

namespace app\models;

use Yii;
use yii\db\Expression;

/**
 * This is the model class for table "inventario_movimientos".
 *
 * @property int $id_movimiento
 * @property int $id_producto
 * @property string $tipo_movimiento
 * @property int $cantidad
 * @property string|null $fecha_movimiento
 * @property string|null $motivo
 *
 * @property Productos $producto
 */
class Inventariomovimientos extends \yii\db\ActiveRecord
{
    const TIPO_MOVIMIENTO_INGRESO = 'INGRESO';
    const TIPO_MOVIMIENTO_EGRESO = 'EGRESO';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'inventario_movimientos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['motivo'], 'default', 'value' => null],
            [['id_producto', 'tipo_movimiento', 'cantidad'], 'required'],
            [['id_producto', 'cantidad'], 'integer'],
            [['tipo_movimiento'], 'string'],
            [['fecha_movimiento'], 'safe'],
            [['motivo'], 'string', 'max' => 255],
            ['tipo_movimiento', 'in', 'range' => array_keys(self::optsTipoMovimiento())],
            [['id_producto'], 'exist', 'skipOnError' => true, 'targetClass' => Productos::class, 'targetAttribute' => ['id_producto' => 'id_producto']],
        ];
    }

    /**
     * Control del guardado automático de la estampa de tiempo
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                // Asigna la fecha y hora actual del servidor MySQL
                $this->fecha_movimiento = new Expression('NOW()'); 
            }
            return true;
        }
        return false;
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_movimiento' => 'ID Movimiento',
            'id_producto' => 'Producto',
            'tipo_movimiento' => 'Tipo de Movimiento',
            'cantidad' => 'Cantidad',
            'fecha_movimiento' => 'Fecha de Registro',
            'motivo' => 'Motivo / Detalle',
        ];
    }

    /**
     * Gets query for [[Producto]].
     */
    public function getProducto()
    {
        return $this->hasOne(Productos::class, ['id_producto' => 'id_producto']);
    }

    public static function optsTipoMovimiento()
    {
        return [
            self::TIPO_MOVIMIENTO_INGRESO => 'INGRESO',
            self::TIPO_MOVIMIENTO_EGRESO => 'EGRESO',
        ];
    }

    public function displayTipoMovimiento()
    {
        return self::optsTipoMovimiento()[$this->tipo_movimiento];
    }

    public function isTipoMovimientoIngreso()
    {
        return $this->tipo_movimiento === self::TIPO_MOVIMIENTO_INGRESO;
    }

    public function setTipoMovimientoToIngreso()
    {
        $this->tipo_movimiento = self::TIPO_MOVIMIENTO_INGRESO;
    }

    public function isTipoMovimientoEgreso()
    {
        return $this->tipo_movimiento === self::TIPO_MOVIMIENTO_EGRESO;
    }

    public function setTipoMovimientoToEgreso()
    {
        $this->tipo_movimiento = self::TIPO_MOVIMIENTO_EGRESO;
    }
}