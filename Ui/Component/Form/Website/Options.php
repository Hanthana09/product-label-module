<?php
declare(strict_types=1);

namespace BS\ProductLabel\Ui\Component\Form\Website;

use Magento\Framework\Data\OptionSourceInterface;
use Magento\Store\Model\ResourceModel\Website\CollectionFactory as WebsiteCollectionFactory;

class Options implements OptionSourceInterface
{
    public function __construct(
        private readonly WebsiteCollectionFactory $websiteCollectionFactory
    ) {}

    public function toOptionArray(): array
    {
        $options = [];

        $collection = $this->websiteCollectionFactory->create();
        foreach ($collection as $website) {
            $options[] = [
                'value' => (int)$website->getId(),
                'label' => (string)$website->getName(),
            ];
        }

        return $options;
    }
}
