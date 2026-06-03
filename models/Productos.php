<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "productos".
 *
 * @property int $id_producto
 * @property string $codigo_barras
 * @property string $nombre_producto
 * @property float $precio_venta
 * @property int|null $stock_actual
 * @property int|null $id_categoria
 * @property resource|null $foto
 *
 * @property Categorias $categoria
 * @property InventarioMovimientos[] $inventarioMovimientos
 */
class Productos extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'productos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_categoria'], 'default', 'value' => null],
            [['stock_actual'], 'default', 'value' => 0],
            [['codigo_barras', 'nombre_producto', 'precio_venta', 'id_categoria'], 'required'],
            [['precio_venta'], 'number'],
            [['stock_actual', 'id_categoria'], 'integer'],
            [['codigo_barras'], 'string', 'max' => 50],
            [['nombre_producto'], 'string', 'max' => 150],
            [['codigo_barras'], 'unique'],
            [['id_categoria'], 'exist', 'skipOnError' => true, 'targetClass' => Categorias::class, 'targetAttribute' => ['id_categoria' => 'id_categoria']],
            // Regla para la subida de la imagen binaria mediante el formulario
            [['foto'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg, webp', 'maxSize' => 1024 * 1024 * 16], // Máximo 16MB para LONGBLOB
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_producto' => 'ID Producto',
            'codigo_barras' => 'Código de Barras',
            'nombre_producto' => 'Nombre del Producto',
            'precio_venta' => 'Precio de Venta',
            'stock_actual' => 'Stock Actual',
            'id_categoria' => 'Categoría',
            'foto' => 'Imagen del Producto',
        ];
    }

    /**
     * Gets query for [[Categoria]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategoria()
    {
        return $this->hasOne(Categorias::class, ['id_categoria' => 'id_categoria']);
    }

    /**
     * Gets query for [[InventarioMovimientos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInventarioMovimientos()
    {
        return $this->hasMany(InventarioMovimientos::class, ['id_producto' => 'id_producto']);
    }
}