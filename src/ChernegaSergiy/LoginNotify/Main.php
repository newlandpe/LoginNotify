<?php

declare(strict_types=1);

namespace ChernegaSergiy\LoginNotify;

use pocketmine\plugin\PluginBase;

class Main extends PluginBase {

    public function onEnable(): void {
        $this->getServer()->getPluginManager()->registerEvents(new EventListener($this), $this);
    }
}
