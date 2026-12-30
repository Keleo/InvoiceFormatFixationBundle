<?php

/*
 * This file is part of the "Invoice format fixation bundle" for Kimai.
 * All rights reserved by Kevin Papst (www.kevinpapst.de).
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace KimaiPlugin\InvoiceFormatFixationBundle\Tests;

use App\Plugin\PluginInterface;
use KimaiPlugin\InvoiceFormatFixationBundle\InvoiceFormatFixationBundle;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(InvoiceFormatFixationBundle::class)]
class InvoiceFormatFixationBundleTest extends TestCase
{
    public function testImplementsPluginInterface(): void
    {
        $bundle = new InvoiceFormatFixationBundle();

        self::assertInstanceOf(PluginInterface::class, $bundle);
    }
}
