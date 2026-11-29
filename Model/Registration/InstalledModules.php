<?php
/**
 * Copyright (c) Confirm Actions contributors.
 *
 * SPDX-License-Identifier: MIT
 */

namespace ConfirmActions\MassDelete\Model\Registration;

use Composer\InstalledVersions;
use Magento\Framework\Module\FullModuleList;

class InstalledModules
{
    // Slugs match the website's module registration list.
    private const PUBLIC_MODULES = [
        'confirm-delete-actions' => ['Confirm Actions', 'ConfirmActions_MassDelete', 'confirm-actions/magento2-confirm-actions'],
        'admin-deposit-payments' => ['Admin Deposit Payment', 'DepositPayments_AdminDeposit', 'deposit-payments/module-admin-deposit'],
        'abandoned-cart' => ['Abandoned Cart', 'Vanimal_AbandonedCart', 'cart-recovery/module-abandoned-cart'],
        'category-sorting' => ['Category Sorting', 'Willwright_CategorySorting', 'willwright/module-category-sorting'],
        'review-automation' => ['Review Automation', 'ReviewAutomation_Reviews', 'review-automation/magento2-reviews'],
        'product-feed' => ['Product Feed', 'MageProductFeed_MerchantFeed', 'will-wright1/magento2-product-feed'],
        'customer-garage' => ['Customer Garage', 'Automotive_Garage', 'will-wright1/module-garage'],
    ];

    /** @var FullModuleList */
    private $moduleList;

    public function __construct(FullModuleList $moduleList)
    {
        $this->moduleList = $moduleList;
    }

    /**
     * @return array<string, array{name: string, version: string}>
     */
    public function getInstalled(): array
    {
        $installed = [];
        foreach (self::PUBLIC_MODULES as $slug => [$name, $module, $package]) {
            if (!$this->moduleList->has($module)) {
                continue;
            }

            $version = class_exists(InstalledVersions::class) && InstalledVersions::isInstalled($package)
                ? InstalledVersions::getPrettyVersion($package)
                : null;
            $installed[$slug] = [
                'name' => $name,
                'version' => $version !== null && preg_match('/\A[A-Za-z0-9][A-Za-z0-9._+-]{0,63}\z/', $version)
                    ? $version
                    : '',
            ];
        }

        return $installed;
    }
}
