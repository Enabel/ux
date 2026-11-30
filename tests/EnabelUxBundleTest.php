<?php

/*
 * This file is part of the Enabel UX package.
 * Copyright (c) Enabel <https://enabel.be/>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Enabel\Ux\Tests;

use Enabel\Ux\EnabelUxBundle;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;

class EnabelUxBundleTest extends TestCase
{
    public function testBundleCanBeInstantiated(): void
    {
        $bundle = new EnabelUxBundle();
        $this->assertInstanceOf(EnabelUxBundle::class, $bundle);
    }

    public function testGetPath(): void
    {
        $bundle = new EnabelUxBundle();
        $path = $bundle->getPath();

        $this->assertIsString($path);
        $this->assertDirectoryExists($path);
        $this->assertDirectoryExists($path.'/src');
    }

    public function testBundleNameIsCorrect(): void
    {
        $bundle = new EnabelUxBundle();

        // Test that the bundle can be used in a container
        $reflection = new \ReflectionClass($bundle);
        $this->assertEquals('EnabelUxBundle', $reflection->getShortName());
        $this->assertEquals('Enabel\Ux', $reflection->getNamespaceName());
    }

    /**
     * @param list<string> $bundles                   the bundles registered next to FrameworkBundle
     * @param bool         $frameworkShipsAssetMapper whether FrameworkBundle holds the AssetMapper configuration (Symfony < 8.2)
     */
    #[DataProvider('provideAssetMapperSetups')]
    public function testAssetMapperPathRegistration(array $bundles, bool $frameworkShipsAssetMapper, bool $expected): void
    {
        $frameworkPath = sys_get_temp_dir().'/'.uniqid('enabel-ux-framework-bundle-', true);
        $configFile = $frameworkPath.'/Resources/config/asset_mapper.php';
        mkdir(\dirname($configFile), recursive: true);
        if ($frameworkShipsAssetMapper) {
            touch($configFile);
        }

        $metadata = ['FrameworkBundle' => ['path' => $frameworkPath, 'namespace' => 'Symfony\\Bundle\\FrameworkBundle']];
        foreach ($bundles as $name) {
            $metadata[$name] = ['path' => $frameworkPath, 'namespace' => 'Symfony\\Component\\AssetMapper'];
        }

        $builder = new ContainerBuilder();
        $builder->setParameter('kernel.bundles_metadata', $metadata);
        $loader = new PhpFileLoader($builder, new FileLocator());
        $instanceof = [];

        try {
            (new EnabelUxBundle())->prependExtension(new ContainerConfigurator($builder, $loader, $instanceof, __DIR__, __FILE__), $builder);
        } finally {
            if ($frameworkShipsAssetMapper) {
                unlink($configFile);
            }
            rmdir(\dirname($configFile));
            rmdir(\dirname($configFile, 2));
            rmdir($frameworkPath);
        }

        $paths = [];
        foreach ($builder->getExtensionConfig('framework') as $config) {
            $paths = [...$paths, ...($config['asset_mapper']['paths'] ?? [])];
        }

        if (!$expected) {
            $this->assertSame([], $paths);

            return;
        }

        $this->assertCount(1, $paths);
        $this->assertSame(realpath(\dirname(__DIR__).'/assets/dist'), realpath($paths[0]));
    }

    /**
     * @return iterable<string, array{list<string>, bool, bool}>
     */
    public static function provideAssetMapperSetups(): iterable
    {
        yield 'Symfony < 8.2: FrameworkBundle ships the AssetMapper configuration' => [[], true, true];
        yield 'Symfony >= 8.2: the component ships AssetMapperBundle' => [['AssetMapperBundle'], false, true];
        yield 'AssetMapper not wired in the application' => [[], false, false];
    }
}
