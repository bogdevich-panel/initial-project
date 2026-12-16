<?php
declare(strict_types=1);

namespace app\modules\orders\models;

use app\modules\orders\enums\OrderMode;
use app\modules\orders\enums\OrderStatus;
use yii\db\ActiveQuery;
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
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%orders}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['user_id', 'link', 'quantity', 'service_id', 'status', 'mode'], 'required'],
            [['user_id', 'quantity', 'service_id', 'status', 'created_at', 'mode'], 'integer'],
            [['link'], 'string', 'max' => 300],
            [['status'], 'in', 'range' => array_keys(OrderStatus::getLabels())],
            [['mode'], 'in', 'range' => array_keys(OrderMode::getLabels())],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
            [['service_id'], 'exist', 'skipOnError' => true, 'targetClass' => Service::class, 'targetAttribute' => ['service_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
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
    public function beforeSave($insert): bool
    {
        if ($insert && !$this->created_at) {
            $this->created_at = time();
        }

        return parent::beforeSave($insert);
    }

    /**
     * @return ActiveQuery
     */
    public function getUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    /**
     * @return ActiveQuery
     */
    public function getService(): ActiveQuery
    {
        return $this->hasOne(Service::class, ['id' => 'service_id']);
    }

    /**
     * @return string|null
     */
    public function getStatusLabel(): ?string
    {
        return OrderStatus::getLabels()[$this->status] ?? null;
    }

    /**
     * @return string|null
     */
    public function getModeLabel(): ?string
    {
        return OrderMode::getLabels()[$this->mode] ?? null;
    }
}
