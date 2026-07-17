<?php

namespace BS\ProductLabel\Ui\Component\Create\Form\Label;

use Magento\Framework\Data\OptionSourceInterface;

class PdpLabelPos implements OptionSourceInterface
{

    public function toOptionArray()
    {
        return [
            [
                'value' => 0,
                'label' => __('On left Top Main image')
            ],
            [
                'value' => 1,
                'label' => __('Above title')
            ],
            [
                'value' => 2,
                'label' => __('Before Price')
            ],
        ];
    }
}
