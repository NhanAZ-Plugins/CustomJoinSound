<?php

declare(strict_types=1);

namespace NhanAZ\CustomJoinSound;

use AxolotlBucketLabs\ResourcePackManager\ResourcePackManager;
use pocketmine\player\Player;
use pocketmine\event\Listener;
use pocketmine\plugin\PluginBase;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerResourcePackOfferEvent;
use pocketmine\network\mcpe\protocol\PlaySoundPacket;
use pocketmine\resourcepacks\ZippedResourcePack;
use RuntimeException;

class Main extends PluginBase implements Listener {
	private ZippedResourcePack $resourcePack;

	protected function onEnable(): void {
		$this->saveDefaultConfig();
		$this->resourcePack = $this->loadResourcePack();
		$this->getServer()->getPluginManager()->registerEvents($this, $this);
	}

	private function loadResourcePack(): ZippedResourcePack {
		$packFolder = "CustomJoinSound Pack";
		$prefix = $packFolder . "/";
		$contents = [];
		$hash = hash_init("sha256");
		foreach ($this->getResources() as $resourcePath => $resource) {
			if (!str_starts_with((string) $resourcePath, $prefix)) {
				continue;
			}
			$relativePath = substr((string) $resourcePath, strlen($prefix));
			$data = file_get_contents($resource->getPathname());
			if ($data === false) {
				throw new RuntimeException("Unable to read resource pack file: " . $relativePath);
			}
			$contents[$relativePath] = $data;
		}
		if (!isset($contents["manifest.json"])) {
			throw new RuntimeException("Missing resource pack manifest");
		}
		ksort($contents, SORT_STRING);
		foreach ($contents as $file => $data) {
			hash_update($hash, $file . "\0" . $data);
		}

		$path = ResourcePackManager::compile($this, $packFolder, "CustomJoinSound-" . hash_final($hash));
		if ($path === null) {
			throw new RuntimeException("Unable to compile the resource pack");
		}

		return new ZippedResourcePack($path);
	}

	public function onResourcePackOffer(PlayerResourcePackOfferEvent $event): void {
		$event->addResourcePack($this->resourcePack);
		$event->setMustAccept(true);
	}

	private function sendWelcomeSound(Player $player): void {
		$position = $player->getPosition();
		$packet = new PlaySoundPacket();
		$packet->soundName = "CustomJoinSound";
		$packet->x = $position->getX();
		$packet->y = $position->getY();
		$packet->z = $position->getZ();
		$packet->volume = 1.0;
		$packet->pitch = 1.0;
		$player->getNetworkSession()->sendDataPacket($packet);
	}

	public function onJoin(PlayerJoinEvent $event): void {
		$player = $event->getPlayer();
		if ($this->getConfig()->get("onlyFirstTime", false)) {
			if (!$event->getPlayer()->hasPlayedBefore()) {
				$this->sendWelcomeSound($player);
			}
		} else {
			$this->sendWelcomeSound($player);
		}
	}
}
