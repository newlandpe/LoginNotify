<?php

declare(strict_types=1);

namespace ChernegaSergiy\LoginNotify;

use newlandpe\BindingManager\Event\SendNotificationEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerLoginEvent;
use pocketmine\player\Player;
use pocketmine\plugin\Plugin;

class EventListener implements Listener {

    private Plugin $plugin;

    public function __construct(Plugin $plugin) {
        $this->plugin = $plugin;
    }

    /**
     * @param PlayerLoginEvent $event
     * @priority NORMAL
     * @ignoreCancelled false
     */
    public function onPlayerLogin(PlayerLoginEvent $event): void {
        $player = $event->getPlayer();
        $ip = $player->getNetworkSession()->getIp();

        $message = "Player " . $player->getName() . " logged in from IP: " . $ip;

        $notificationEvent = new SendNotificationEvent($player, $message, $this->plugin);
        $notificationEvent->call();
    }
}
