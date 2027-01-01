# 🧱 codex-blocks-provider

[![ci](https://github.com/syntatis/codex-blocks-provider/actions/workflows/ci.yml/badge.svg)](https://github.com/syntatis/codex-blocks-provider/actions/workflows/ci.yml)
[![codecov](https://codecov.io/gh/syntatis/codex-blocks-provider/graph/badge.svg)](https://codecov.io/gh/syntatis/codex-blocks-provider)
![Packagist Dependency Version](https://img.shields.io/packagist/dependency-v/syntatis/codex-blocks-provider/php?color=7a86b8)

> [!CAUTION]
> This project is still in development and currently tagged as `v0.*`, which means it's not stable yet and may include breaking changes between versions. I keep working toward a stable release, but until then, things may change as we improve the project. Thanks for your interest and feel free to explore, test, or contribute!

WordPress® service provider for registering [block types](https://developer.wordpress.org/reference/functions/register_block_type/) with the metadata found in the `block.json` files of a plugin.

## Usage

Add the provider to the plugin, alongside the other services.

```php
$plugin->addServices([
	Codex\Blocks\Provider::class,
]);
```

The blocks are discovered in the `inc/blocks` directory of the plugin. Each block is a directory that contains a `block.json` file, at any depth.

To use a different directory, set the path, relative to the plugin root, in the `app` config.

```php
// inc/config/app.php

return [
	'blocks_path' => 'inc/blocks',
];
```
