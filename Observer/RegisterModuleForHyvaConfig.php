<?php
declare(strict_types=1);

namespace MageOS\DigitalSignatureHyva\Observer;

use Magento\Framework\Component\ComponentRegistrar;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * Registers this module in app/etc/hyva-themes.json during hyva:config:generate
 * so Tailwind CSS includes utility classes used in its templates.
 */
class RegisterModuleForHyvaConfig implements ObserverInterface
{
    /**
     * @param ComponentRegistrar $componentRegistrar
     */
    public function __construct(
        private readonly ComponentRegistrar $componentRegistrar
    ) {
    }

    /**
     * Append module path to Hyva Tailwind configuration list.
     *
     * @param Observer $event
     * @return void
     */
    public function execute(Observer $event): void
    {
        $config = $event->getData('config');
        if (!$config) {
            return;
        }

        $path = $this->componentRegistrar->getPath(ComponentRegistrar::MODULE, 'MageOS_DigitalSignatureHyva');
        if (!$path || !str_starts_with($path, BP . DIRECTORY_SEPARATOR)) {
            return;
        }

        $extensions = $config->hasData('extensions') ? (array) $config->getData('extensions') : [];
        $extensions[] = ['src' => substr($path, strlen(BP) + 1)];
        $config->setData('extensions', $extensions);
    }
}
