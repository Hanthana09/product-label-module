<?php

namespace BS\ProductLabel\Ui\Component\Create\Form\Label;

use BS\ProductLabel\Helper\Data;
use Magento\Eav\Model\Config;
use Magento\Framework\Data\OptionSourceInterface;

class Options implements OptionSourceInterface
{
    private $eavConfig;
    private $helper;

    /**
     * @param Config $eavConfig
     * @param Data $helper
     */
    public function __construct(
        Config $eavConfig,
        \BS\ProductLabel\Helper\Data $helper
    ) {

        $this->eavConfig = $eavConfig;
        $this->helper = $helper;
    }

    public function toOptionArray(): array
    {
        $attr = $this->helper->getAttrCode();
        if ($attr) {
            $attribute = $this->eavConfig->getAttribute('catalog_product', $attr);
            return $attribute->getSource()->getAllOptions(); // value/label pairs
        }
        return [];
    }
}
