<?php

namespace app\models;

use Yii;

/**
 * Este es el modelo de clase para la tabla "usuarios".
 *
 * @property int $id
 * @property string $username
 * @property string $password_hash
 * @property string $auth_key
 * @property string $access_token
 * @property string $rol
 */
class User extends \yii\db\ActiveRecord implements \yii\web\IdentityInterface
{
    // Propiedad virtual para capturar la contraseña en texto plano desde el formulario
    public $password;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'usuarios';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['username', 'rol'], 'required'],
            // La contraseña limpia es obligatoria SOLO cuando estamos creando un usuario nuevo
            [['password'], 'required', 'on' => 'create'],
            [['username', 'password', 'access_token'], 'string', 'max' => 255],
            [['auth_key'], 'string', 'max' => 32],
            [['username'], 'unique'],
            [['rol'], 'in', 'range' => ['admin', 'usuario']],
        ];
    }

    /**
     * Disparador automático que genera la criptografía antes de guardar en la BD.
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // Si el usuario digitó algo en el campo contraseña (creando o modificando)
            if (!empty($this->password)) {
                $this->password_hash = Yii::$app->security->generatePasswordHash($this->password);
            }
            
            // Si es un registro nuevo, autogeneramos tokens y hashes de sistema
            if ($insert) {
                $this->auth_key = Yii::$app->security->generateRandomString();
                if (empty($this->access_token)) {
                    $this->access_token = Yii::$app->security->generateRandomString(40);
                }
            }
            return true;
        }
        return false;
    }

    /**
     * Mapeos de compatibilidad
     */
    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function getAccessToken()
    {
        return $this->access_token;
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['access_token' => $token]);
    }

    /**
     * Encuentra un usuario por el campo username
     */
    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username]);
    }

    /**
     * {@inheritdoc}
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    /**
     * Valida la contraseña comparando el texto plano ingresado contra el Hash.
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }
}