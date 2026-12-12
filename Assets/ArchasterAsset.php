<?php
namespace Hydina\ArchasterPlayer\Assets;

use yii\web\AssetBundle;

class ArchasterAsset extends AssetBundle
{
    public $sourcePath = __DIR__ . '/dist';
    public $js = ['player.js'];
}
