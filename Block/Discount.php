<?php

namespace BS\ProductLabel\Block;
use Magento\Framework\View\Element\Template;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\UrlInterface;
class Discount extends Template
{
    const BADGE_BG_COLOR = 'bsproductlabel/general/bg_color_discount_label';
    const DISCOUNT_LABEL_ENABLED ='bsproductlabel/general/enabled_discount';
    private $storeManager;

    public function __construct(
        Template\Context $context,
        ScopeConfigInterface $scopeConfig,
        StoreManagerInterface $storeManager,
        private readonly UrlInterface $urlBuilder,
        array $data = []
    ) {
        $this->scopeConfig = $scopeConfig;
        $this->storeManager = $storeManager;
        parent::__construct($context, $data);
    }

    public function getDiscountBgColor()
    {
        return $this->scopeConfig->getValue(
            self::BADGE_BG_COLOR,
            ScopeInterface::SCOPE_STORE
        );
    }
    public function getLabelJsonUrlForWebsite(): string
    {
        try {
            $websiteId = (int)$this->storeManager
                ->getStore()
                ->getWebsiteId();
        } catch (\Throwable $e) {
            return '';
        }

        if ($websiteId <= 0) {
            return '';
        }

        return $this->urlBuilder->getBaseUrl([
                '_type' => UrlInterface::URL_TYPE_MEDIA
            ])
            . 'product_label/'
            . $this->getWebsiteId()
            . '/'
            . $this->getStoreId()
            . '/label.json';
    }

    /**
     * Optional: expose website ID if JS ever needs it
     */
    public function getWebsiteId(): int
    {
        try {
            return (int)$this->storeManager
                ->getStore()
                ->getWebsiteId();
        } catch (\Throwable $e) {
            return 0;
        }
    }
    public function getStoreId(): int
    {
        return (int)$this->storeManager->getStore()->getId();
    }

    /**
     * @return mixed
     */
    public function showDiscount()
    {
        return $this->scopeConfig->getValue(
            self::DISCOUNT_LABEL_ENABLED,
            ScopeInterface::SCOPE_STORE
        );
    }

}
