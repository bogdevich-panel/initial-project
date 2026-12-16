<?php

namespace app\modules\orders\models;

use yii\db\ActiveRecord;

/**
 * Заказ
 *
 * @property int $id
 * @property int $user_id
 * @property string $link
 * @property int $quantity
 * @property int $service_id
 * @property int $status
 * @property int $created_at
 * @property int $mode
 *
 * @property-read Service $service
 * @property-read User $user
 */
class Order extends ActiveRecord
{
    const STATUS_PENDING = 0;
    const STATUS_IN_PROGRESS = 1;
    const STATUS_COMPLETED = 2;
    const STATUS_CANCELED = 3;
    const STATUS_FAIL = 4;

    const MODE_MANUAL = 0;
    const MODE_AUTO = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%orders}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'link', 'quantity', 'service_id', 'status', 'mode'], 'required'],
            [['user_id', 'quantity', 'service_id', 'status', 'created_at', 'mode'], 'integer'],
            [['link'], 'string', 'max' => 300],
            [['status'], 'in', 'range' => array_keys(self::getStatusLabels())],
            [['mode'], 'in', 'range' => array_keys(self::getModeLabels())],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
            [['service_id'], 'exist', 'skipOnError' => true, 'targetClass' => Service::class, 'targetAttribute' => ['service_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Пользователь',
            'link' => 'Ссылка',
            'quantity' => 'Количество',
            'service_id' => 'Сервис',
            'status' => 'Статус',
            'created_at' => 'Дата создания',
            'mode' => 'Режим',
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function beforeSave($insert)
    {
        if ($insert && !$this->created_at) {
            $this->created_at = time();
        }

        return parent::beforeSave($insert);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getService()
    {
        return $this->hasOne(Service::class, ['id' => 'service_id']);
    }

    /**
     * Статусы заказа: код => название.
     *
     * @return array
     */
    public static function getStatusLabels()
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_IN_PROGRESS => 'In progress',
            self::STATUS_COMPLETED => 'Completed',
            self::STATUS_CANCELED => 'Canceled',
            self::STATUS_FAIL => 'Fail',
        ];
    }

    /**
     * Режимы заказа: код => название.
     *
     * @return array
     */
    public static function getModeLabels()
    {
        return [
            self::MODE_MANUAL => 'Manual',
            self::MODE_AUTO => 'Auto',
        ];
    }

    /**
     * @return string|null
     */
    public function getStatusLabel()
    {
        $labels = self::getStatusLabels();

        return isset($labels[$this->status]) ? $labels[$this->status] : null;
    }

    /**
     * @return string|null
     */
    public function getModeLabel()
    {
        $labels = self::getModeLabels();

        return isset($labels[$this->mode]) ? $labels[$this->mode] : null;
    }
}
