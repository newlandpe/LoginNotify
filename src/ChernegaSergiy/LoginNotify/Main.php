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
use newlandpe\BindingManager\Event\SendNotificationEvent;
use pocketmine\player\Player;
use pocketmine\plugin\PluginBase;

class Main extends PluginBase {

    public function onEnable(): void {
        $this->saveDefaultConfig();

        $xauth = $this->getServer()->getPluginManager()->getPlugin('XAuth');
        if ($xauth !== null && class_exists(PlayerAuthenticateEvent::class)) {
            $this->getServer()->getPluginManager()->registerEvents(new XAuthEventListener($this), $this);
            $this->getLogger()->debug('XAuth detected; listening for XAuth authentication events.');
        } else {
            $this->getServer()->getPluginManager()->registerEvents(new EventListener($this), $this);
        }
    }

    public function notifyLogin(Player $player, string $loginType = 'manual'): void {
        $toggleKey = match ($loginType) {
            'auto' => 'notify.auto',
            'registration' => 'notify.registration',
            default => 'notify.manual',
        };
        if (!(bool)$this->getConfig()->getNested($toggleKey, $loginType !== 'auto')) {
            return;
        }

        $templateKey = $loginType === 'registration' ? 'messages.registration' : 'messages.login';
        $defaultTemplate = $loginType === 'registration'
            ? 'Player <b>{player}</b> registered from IP: <code>{ip}</code>'
            : 'Player <b>{player}</b> logged in from IP: <code>{ip}</code> ({type})';

        $this->dispatchNotification($player, $templateKey, $defaultTemplate, [
            'type' => $loginType,
        ]);
    }

    public function notifyFailedAttempt(Player $player, int $attempts): void {
        if (!(bool)$this->getConfig()->getNested('notify.failed_attempts', false)) {
            return;
        }

        $this->dispatchNotification(
            $player,
            'messages.failed_attempt',
            'Failed login attempt #{attempts} for <b>{player}</b> from IP: <code>{ip}</code>',
            ['attempts' => (string)$attempts]
        );
    }

    /**
     * @param array<string, string> $extra
     */
    private function dispatchNotification(Player $player, string $templateKey, string $defaultTemplate, array $extra = []): void {
        $rawTemplate = $this->getConfig()->getNested($templateKey, $defaultTemplate);
        $template = is_string($rawTemplate) ? $rawTemplate : $defaultTemplate;

        $replacements = [
            '{player}' => self::escapeHtml($player->getName()),
            '{ip}' => self::escapeHtml($player->getNetworkSession()->getIp()),
        ];
        foreach ($extra as $key => $value) {
            $replacements['{' . $key . '}'] = self::escapeHtml($value);
        }

        $message = strtr($template, $replacements);
        (new SendNotificationEvent($player, $message, $this))->call();
    }

    private static function escapeHtml(string $value): string {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
