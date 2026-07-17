<?php
declare(strict_types=1);

namespace BS\ProductLabel\Block\Adminhtml\JsonStatus;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;
use Magento\Framework\UrlInterface;

class GenerateButton implements ButtonProviderInterface
{
    public function __construct(
        private UrlInterface $urlBuilder
    ) {}

    public function getButtonData(): array
    {
        return [
            'label' => __('Generate JSON'),
            'class' => 'primary',
            'on_click' => 'return false;', // extra safety
            'data_attribute' => [
                'mage-init' => [
                    'BS_ProductLabel/js/generate-json' => [
                        'url' => $this->urlBuilder->getUrl('bs_productlabel/jsonstatus/doGenerate'),
                        'websiteField' => 'website_id'
                    ]
                ]
            ],
        ];
    }

}
