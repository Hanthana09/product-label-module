<?php
declare(strict_types=1);

namespace BS\ProductLabel\Api;

use Magento\Framework\Api\SearchCriteriaInterface;

interface LabelRepositoryInterface
{

    /**
     * Save Label
     * @param \BS\ProductLabel\Api\Data\LabelInterface $label
     * @return \BS\ProductLabel\Api\Data\LabelInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function save(
        \BS\ProductLabel\Api\Data\LabelInterface $label
    );

    /**
     * Retrieve Label
     * @param string $labelId
     * @return \BS\ProductLabel\Api\Data\LabelInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function get($labelId);

    /**
     * Retrieve Label matching the specified criteria.
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return \BS\ProductLabel\Api\Data\LabelSearchResultsInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
    );

    /**
     * Delete Label
     * @param \BS\ProductLabel\Api\Data\LabelInterface $label
     * @return bool true on success
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function delete(
        \BS\ProductLabel\Api\Data\LabelInterface $label
    );

    /**
     * Delete Label by ID
     * @param string $labelId
     * @return bool true on success
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function deleteById($labelId);
}

