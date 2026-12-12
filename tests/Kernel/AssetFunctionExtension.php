<?php

/*
 * This file is part of the Enabel UX package.
 * Copyright (c) Enabel <https://enabel.be/>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Enabel\Ux\Tests\Kernel;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Stands in for the asset() function of symfony/asset, which the bundle does
 * not require: returns the path unchanged.
 */
final class AssetFunctionExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [new TwigFunction('asset', static fn (string $path): string => $path)];
    }
}
