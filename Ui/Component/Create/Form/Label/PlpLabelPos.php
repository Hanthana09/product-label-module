<?php

namespace BS\ProductLabel\Ui\Component\Create\Form\Label;

use Magento\Framework\Data\OptionSourceInterface;

class PlpLabelPos implements OptionSourceInterface
{

    public function toOptionArray()
    {
        return [
            [
                'value' => 1,
                'label' => __('Left top')
            ],
            [
                'value' => 2,
                'label' => __('Right top')
            ],
            [
                'value' => 4,
                'label' => __('Right Bottom')
            ],
        ];
    }
}
