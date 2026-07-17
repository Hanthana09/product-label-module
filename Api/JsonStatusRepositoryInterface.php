<?php
declare(strict_types=1);

namespace BS\ProductLabel\Api;

use Magento\Framework\Api\SearchCriteriaInterface;

interface JsonStatusRepositoryInterface
{

    /**
     * Save JsonStatus
     * @param \BS\ProductLabel\Api\Data\JsonStatusInterface $jsonStatus
     * @return \BS\ProductLabel\Api\Data\JsonStatusInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function save(
        \BS\ProductLabel\Api\Data\JsonStatusInterface $jsonStatus
    );

    /**
     * Retrieve JsonStatus
     * @param string $jsonstatusId
     * @return \BS\ProductLabel\Api\Data\JsonStatusInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function get($jsonstatusId);

    /**
     * Retrieve JsonStatus matching the specified criteria.
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return \BS\ProductLabel\Api\Data\JsonStatusSearchResultsInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
    );

    /**
     * Delete JsonStatus
     * @param \BS\ProductLabel\Api\Data\JsonStatusInterface $jsonStatus
     * @return bool true on success
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function delete(
        \BS\ProductLabel\Api\Data\JsonStatusInterface $jsonStatus
    );

    /**
     * Delete JsonStatus by ID
     * @param string $jsonstatusId
     * @return bool true on success
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function deleteById($jsonstatusId);
}

