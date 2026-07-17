<?php
declare(strict_types=1);

namespace BS\ProductLabel\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class JsonStatus extends AbstractDb
{

    /**
     * @inheritDoc
     */
    protected function _construct()
    {
        $this->_init('bs_productlabel_jsonstatus', 'jsonstatus_id');
    }
}

