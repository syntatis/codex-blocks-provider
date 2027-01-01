<?php

declare(strict_types=1);

namespace Codex\Tests;

use Codex\Blocks\Blocks;
use Codex\Blocks\Provider;
use Codex\Contracts\Extendable;
use Codex\Foundation\Hooks\Hook;
use Codex\Plugin;
use Psr\Container\ContainerInterface;
use WP_Block_Type_Registry;

class ProviderTest extends WPTestCase
{
	private function boot(string $pluginFilePath): Plugin
	{
		$plugin = new Plugin(
			new class () implements Extendable {
				public function getInstances(ContainerInterface $container): iterable
				{
					return [];
				}
			},
		);

		$plugin->setPluginFilePath($pluginFilePath);
		$plugin->addServices([Provider::class]);
		$plugin->boot();

		return $plugin;
	}

	private function getHook(Plugin $plugin): Hook
	{
		/** @var Hook $hook */
		$hook = $plugin->getContainer()->get('hook');

		return $hook;
	}

	/**
	 * The blocks are registered on `init` when the `app.blocks_path` config is set.
	 *
	 * @see tests/phpunit/fixtures/inc/config/app.php
	 */
	public function testConfiguredPath(): void
	{
		$plugin = $this->boot(self::getFixturesPath('/plugin-name.php'));

		self::assertSame(10, $this->getHook($plugin)->hasAction('init', '#blocks-provider/register'));
	}

	/**
	 * The blocks are registered on `init` from the `inc/blocks` directory when the
	 * `app.blocks_path` config is not set.
	 *
	 * @see tests/phpunit/fixtures/plugin-default/inc/blocks
	 */
	public function testDefaultPath(): void
	{
		$plugin = $this->boot(self::getFixturesPath('/plugin-default/plugin-name.php'));

		self::assertSame(10, $this->getHook($plugin)->hasAction('init', '#blocks-provider/register'));

		/** @var Blocks $blocks */
		$blocks = $plugin->getContainer()->get(Blocks::class);
		$blocks->register();

		$registered = WP_Block_Type_Registry::get_instance()->get_all_registered();

		self::assertTrue(isset($registered['codex/block-f']));
	}

	/**
	 * Nothing is hooked when the blocks directory does not exist.
	 *
	 * @see tests/phpunit/fixtures/plugin-missing/inc/config/app.php
	 */
	public function testMissingDirectory(): void
	{
		$plugin = $this->boot(self::getFixturesPath('/plugin-missing/plugin-name.php'));

		self::assertFalse($this->getHook($plugin)->hasAction('init', '#blocks-provider/register'));
	}
}
