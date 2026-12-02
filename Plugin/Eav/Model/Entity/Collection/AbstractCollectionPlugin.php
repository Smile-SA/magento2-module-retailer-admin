<?php

/**
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade this module to newer
 * versions in the future.
 *
 * @category  Smile
 * @package   Smile\RetailerAdmin
 * @author    Florent Maissiat <florent.maissiat@smile.eu>
 * @copyright 2019 Smile
 */

declare(strict_types=1);

namespace Smile\RetailerAdmin\Plugin\Eav\Model\Entity\Collection;

use Magento\Eav\Model\Entity\Collection\AbstractCollection;
use Magento\Framework\Registry;
use Smile\RetailerAdmin\Api\AdminRetailersInterface;
use Smile\RetailerAdmin\Helper\FilterHelper;

/**
 * Class AbstractCollectionPlugin
 *
 * @package Smile\RetailerAdmin\Plugin\Eav\Model\Entity\Collection
 */
class AbstractCollectionPlugin
{
    /**
     * AbstractCollectionPlugin constructor.
     *
     * @param FilterHelper $filterHelper Filter helper.
     * @param Registry     $registry     Registry.
     */
    public function __construct(protected FilterHelper $filterHelper, protected Registry $registry)
    {
    }

    /**
     * Add "on the fly" a filter on seller tables based on allowed retailer of the current admin user.
     *
     * @param AbstractCollection $subject    The plugin subject.
     * @param mixed              $printQuery 1rst params of `load` function
     * @param mixed              $logQuery   2nd params of `load` function
     * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
     * @throws \Exception
     */
    public function beforeLoad(AbstractCollection $subject, mixed $printQuery = false, mixed $logQuery = false): array
    {
        if ($this->registry->registry(AdminRetailersInterface::PREVENT_FILTER_FLAG)) {
            return [$printQuery, $logQuery];
        }

        $retailerTableName = $this->filterHelper->getSellerTable();

        if ($subject->getMainTable() === $retailerTableName) {
            $this->filterHelper->applyFilterOnCollection($subject);
        }

        return [$printQuery, $logQuery];
    }
}
