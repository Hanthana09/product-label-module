<?php

namespace BS\ProductLabel\Model\Config\Source;

use Magento\Framework\Option\ArrayInterface;

class DiscountLabelPosition implements ArrayInterface
{
    public function toOptionArray(): array
    {
        return [
            [
                'value' => 0,
                'label' => __('Main image – Top Left')
            ],
            [
                'value' => 1,
                'label' => __('Above Product Title')
            ],
            [
                'value' => 2,
                'label' => __('Before Price')
            ]
        ];
    }
}
