<?php
declare(strict_types=1);

namespace BS\ProductLabel\Model\ResourceModel\JsonStatus;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{

    /**
     * @inheritDoc
     */
    protected $_idFieldName = 'jsonstatus_id';

    /**
     * @inheritDoc
     */
    protected function _construct()
    {
        $this->_init(
            \BS\ProductLabel\Model\JsonStatus::class,
            \BS\ProductLabel\Model\ResourceModel\JsonStatus::class
        );
    }
}

