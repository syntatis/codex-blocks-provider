<?php

declare(strict_types=1);

namespace Codex\Blocks;

use Codex\Abstracts\ServiceProvider;
use Codex\Contracts\Hookable;
use Codex\Core\App;
use Codex\Core\Config;
use Codex\Foundation\Hooks\Hook;
use Pimple\Container;

use function is_dir;

class Provider extends ServiceProvider implements Hookable
{
	/**
	 * The directory where the blocks are located, relative to the plugin root, when
	 * the `app.blocks_path` config is not set.
	 */
	public const DEFAULT_PATH = 'inc/blocks';

	/** Register the service to the container. */
	public function register(): void
	{
		$this->container[Blocks::class] = static function (Container $container): Blocks {
			return new Blocks(self::resolvePath($container));
		};
	}

	/** Register the blocks found in the blocks directory when WordPress initializes. */
	public function hook(Hook $hook): void
	{
		if (! is_dir(self::resolvePath($this->container))) {
			return;
		}

		/** @var Blocks $blocks */
		$blocks = $this->container[Blocks::class];

		$hook->addAction('init', [$blocks, 'register'], 10, 1, ['id' => 'blocks-provider/register']);
	}

	/**
	 * Resolve the absolute path to the directory where the blocks are located.
	 *
	 * The `app.blocks_path` config takes precedence. The path is relative to the plugin
	 * root. When the config is not set, the `inc/blocks` directory will be used.
	 */
	private static function resolvePath(Container $container): string
	{
		/** @var Config $config */
		$config = $container['config'];

		/** @var App $app */
		$app = $container['app'];

		if ($config->isBlank('app.blocks_path')) {
			return $app->dir(self::DEFAULT_PATH);
		}

		/** @var string $blocksPath */
		$blocksPath = $config->get('app.blocks_path');

		return $app->dir($blocksPath);
	}
}
