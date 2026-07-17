<?php
declare(strict_types=1);

namespace BS\ProductLabel\Model;

use BS\ProductLabel\Api\Data\JsonStatusInterface;
use Magento\Framework\Model\AbstractModel;

class JsonStatus extends AbstractModel implements JsonStatusInterface
{

    /**
     * @inheritDoc
     */
    public function _construct()
    {
        $this->_init(\BS\ProductLabel\Model\ResourceModel\JsonStatus::class);
    }

    /**
     * @inheritDoc
     */
    public function getJsonstatusId()
    {
        return $this->getData(self::JSONSTATUS_ID);
    }

    /**
     * @inheritDoc
     */
    public function setJsonstatusId($jsonstatusId)
    {
        return $this->setData(self::JSONSTATUS_ID, $jsonstatusId);
    }

    /**
     * @inheritDoc
     */
    public function getStoreId()
    {
        return $this->getData(self::STORE_ID);
    }

    /**
     * @inheritDoc
     */
    public function setStoreId($storeId)
    {
        return $this->setData(self::STORE_ID, $storeId);
    }

    /**
     * @inheritDoc
     */
    public function getFilePath()
    {
        return $this->getData(self::FILE_PATH);
    }

    /**
     * @inheritDoc
     */
    public function setFilePath($filePath)
    {
        return $this->setData(self::FILE_PATH, $filePath);
    }

    /**
     * @inheritDoc
     */
    public function getUpdatedAt()
    {
        return $this->getData(self::UPDATED_AT);
    }

    /**
     * @inheritDoc
     */
    public function setUpdatedAt($updatedAt)
    {
        return $this->setData(self::UPDATED_AT, $updatedAt);
    }
}

