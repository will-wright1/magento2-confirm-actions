<?php
/**
 * Copyright (c) Confirm Actions contributors.
 *
 * SPDX-License-Identifier: MIT
 */

namespace ConfirmActions\MassDelete\Block\Adminhtml\System\Config;

use ConfirmActions\MassDelete\Model\Registration\InstalledModules;
use Magento\Backend\Block\Template\Context;
use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\Data\Form\Element\AbstractElement;

class Registration extends Field
{
    private const CATALOGUE = 'https://www.williamjameswright.co.uk/magento-modules';

    /** @var InstalledModules */
    private $installedModules;

    public function __construct(Context $context, InstalledModules $installedModules, array $data = [])
    {
        parent::__construct($context, $data);
        $this->installedModules = $installedModules;
    }

    protected function _getElementHtml(AbstractElement $element): string
    {
        $items = [];
        $params = [];
        foreach ($this->installedModules->getInstalled() as $slug => $module) {
            $version = $module['version'];
            $label = $version === '' ? __('%1 (version unavailable)', $module['name'])
                : __('%1 (%2)', $module['name'], $version);
            $items[] = '<li>' . $this->escapeHtml($label) . '</li>';
            $params[] = 'module=' . rawurlencode($slug . ($version === '' ? '' : '@' . $version));
        }

        $query = $params ? '?' . implode('&', $params) : '';
        $registration = self::CATALOGUE . $query . '#register-modules';
        $support = self::CATALOGUE . ($query === '' ? '?' : $query . '&') . 'purpose=support#register-modules';
        $list = $items ? '<ul>' . implode('', $items) . '</ul>'
            : '<p>' . $this->escapeHtml(__('No supported modules are installed.')) . '</p>';

        return $list . sprintf(
            '<p>%s</p><p><a href="%s" target="_blank" rel="noopener noreferrer">%s</a>'
            . ' &middot; <a href="%s" target="_blank" rel="noopener noreferrer">%s</a></p>',
            $this->escapeHtml(__('Register modules together. Registration is required for direct support.')),
            $this->escapeUrl($registration),
            $this->escapeHtml(__('Register modules')),
            $this->escapeUrl($support),
            $this->escapeHtml(__('Request direct support'))
        );
    }
}
