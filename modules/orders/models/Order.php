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
            [['status'], 'in', 'range' => OrderStatus::values()],
            [['mode'], 'in', 'range' => OrderMode::values()],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
            [['service_id'], 'exist', 'skipOnError' => true, 'targetClass' => Service::class, 'targetAttribute' => ['service_id' => 'id']],
        ];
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
     * Ключ перевода статуса заказа.
     *
     * @return string|null
     */
    public function getStatusLabelKey(): ?string
    {
        $status = OrderStatus::fromId((int)$this->status);

        return $status !== null ? $status->getLabelKey() : null;
    }

    /**
     * Ключ перевода режима заказа.
     *
     * @return string|null
     */
    public function getModeLabelKey(): ?string
    {
        $mode = OrderMode::fromId((int)$this->mode);

        return $mode !== null ? $mode->getLabelKey() : null;
    }
}
