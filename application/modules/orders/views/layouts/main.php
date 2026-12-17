<?php
declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $content */

$this->beginContent('@app/views/layouts/main.php');
?>
<?= $content ?>
<?php $this->endContent();
