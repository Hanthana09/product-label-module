<?php
declare(strict_types=1);

namespace BS\ProductLabel\Model\ResourceModel\Label;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{

    /**
     * @inheritDoc
     */
    protected $_idFieldName = 'label_id';

    /**
     * @inheritDoc
     */
    protected function _construct()
    {
        $this->_init(
            \BS\ProductLabel\Model\Label::class,
            \BS\ProductLabel\Model\ResourceModel\Label::class
        );
    }
}

