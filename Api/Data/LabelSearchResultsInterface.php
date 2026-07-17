<?php
declare(strict_types=1);

namespace BS\ProductLabel\Api\Data;

interface LabelSearchResultsInterface extends \Magento\Framework\Api\SearchResultsInterface
{

    /**
     * Get Label list.
     * @return \BS\ProductLabel\Api\Data\LabelInterface[]
     */
    public function getItems();

    /**
     * Set option_id list.
     * @param \BS\ProductLabel\Api\Data\LabelInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}

