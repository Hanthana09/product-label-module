<?php
declare(strict_types=1);

namespace BS\ProductLabel\Api\Data;

interface JsonStatusInterface
{

    const UPDATED_AT = 'updated_at';
    const STORE_ID = 'store_id';
    const JSONSTATUS_ID = 'jsonstatus_id';
    const FILE_PATH = 'file_path';

    /**
     * Get jsonstatus_id
     * @return string|null
     */
    public function getJsonstatusId();

    /**
     * Set jsonstatus_id
     * @param string $jsonstatusId
     * @return \BS\ProductLabel\JsonStatus\Api\Data\JsonStatusInterface
     */
    public function setJsonstatusId($jsonstatusId);

    /**
     * Get store_id
     * @return string|null
     */
    public function getStoreId();

    /**
     * Set store_id
     * @param string $storeId
     * @return \BS\ProductLabel\JsonStatus\Api\Data\JsonStatusInterface
     */
    public function setStoreId($storeId);

    /**
     * Get file_path
     * @return string|null
     */
    public function getFilePath();

    /**
     * Set file_path
     * @param string $filePath
     * @return \BS\ProductLabel\JsonStatus\Api\Data\JsonStatusInterface
     */
    public function setFilePath($filePath);

    /**
     * Get updated_at
     * @return string|null
     */
    public function getUpdatedAt();

    /**
     * Set updated_at
     * @param string $updatedAt
     * @return \BS\ProductLabel\JsonStatus\Api\Data\JsonStatusInterface
     */
    public function setUpdatedAt($updatedAt);
}

