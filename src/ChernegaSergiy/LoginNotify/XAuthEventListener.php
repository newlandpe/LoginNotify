<?php

/*
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the CSSM Unlimited License v2.0.
 *
 * This license permits unlimited use, modification, and distribution
 * for any purpose while maintaining authorship attribution.
 *
 * The software is provided "as is" without warranty of any kind.
 *
 * @author Serhii Cherneha
 * @link https://chernega.eu.org/
 *
 */

declare(strict_types=1);

namespace ChernegaSergiy\LoginNotify;

use ChernegaSergiy\XAuth\Domain\Event\PlayerAuthenticateEvent;
use ChernegaSergiy\XAuth\Domain\Event\PlayerAuthenticationFailedEvent;
use pocketmine\event\Listener;

class XAuthEventListener implements Listener {

    private Main $plugin;

    public function __construct(Main $plugin) {
        $this->plugin = $plugin;
    }

    /**
     * @priority MONITOR
     */
    public function onPlayerAuthenticate(PlayerAuthenticateEvent $event): void {
        $this->plugin->notifyLogin($event->getPlayer(), $event->getLoginType());
    }

    /**
     * @priority MONITOR
     * @ignoreCancelled true
     */
    public function onPlayerAuthenticationFailed(PlayerAuthenticationFailedEvent $event): void {
        $this->plugin->notifyFailedAttempt($event->getPlayer(), $event->getFailedAttempts());
    }
}
