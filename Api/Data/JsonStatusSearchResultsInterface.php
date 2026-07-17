<?php
declare(strict_types=1);

namespace BS\ProductLabel\Api\Data;

interface JsonStatusSearchResultsInterface extends \Magento\Framework\Api\SearchResultsInterface
{

    /**
     * Get JsonStatus list.
     * @return \BS\ProductLabel\Api\Data\JsonStatusInterface[]
     */
    public function getItems();

    /**
     * Set store_id list.
     * @param \BS\ProductLabel\Api\Data\JsonStatusInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}

