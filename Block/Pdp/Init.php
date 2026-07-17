<?php
declare(strict_types=1);

namespace BS\ProductLabel\Block\Pdp;

use BS\ProductLabel\Helper\Data;
use Magento\Framework\Registry;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\Store\Model\StoreManagerInterface;

class Init extends Template
{
    private $helper;

    /**
     * @param Context $context
     * @param StoreManagerInterface $storeManager
     * @param Registry $registry
     * @param Data $helper
     * @param array $data
     */
    public function __construct(
        Template\Context $context,
        private readonly StoreManagerInterface $storeManager,
        private readonly Registry $registry,
        private readonly UrlInterface $urlBuilder,
        Data $helper,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->helper = $helper;
    }

    public function getWebsiteId(): int
    {
        return (int)$this->storeManager->getStore()->getWebsiteId();
    }

    private function getProduct(): ?\Magento\Catalog\Model\Product
    {
        return $this->registry->registry('current_product');
    }
    public function getProductLabelValue(): string
    {
        $product = $this->getProduct();
        if (!$product) {
            return '';
        }
        $attr = $this->helper->getAttrCode();
        $attribute = $product->getCustomAttribute($attr);
        if (!$attribute) {
            return '';
        }

        $value = $attribute->getValue();

        /**
         * Possible formats:
         * - "2528,2531" (string)
         * - [2528, 2531] (array)
         */
        if (is_array($value)) {
            return implode(',', array_filter($value));
        }

        return (string)$value;
    }

    public function getLabelJsonUrl(): string
    {
        return $this->urlBuilder->getBaseUrl([
                '_type' => UrlInterface::URL_TYPE_MEDIA
            ])
            . 'product_label/'
            . $this->getWebsiteId()
            . '/'
            . $this->getStoreId()
            . '/label.json';
    }

    private function isExcludedBrand($product)
    {
        if (is_array($this->helper->getExcludedBrandIds())) {
            return in_array($product->getBrand(), $this->helper->getExcludedBrandIds());
        }
        return false;
    }
    private function getDiscountPercentage($product)
    {
        $productSpecialPrice = $product->getSpecialPrice();
        $productPrice = $product->getPrice();
        if ($productSpecialPrice && ($priceDiff = $productSpecialPrice- $productPrice)) {
            $foo = ($priceDiff/$productPrice) * 100;
            if ((float)$this->helper->hideBelow() > abs($foo)) {
                return null;
            }
            return number_format((float)$foo, 0, '.', '');
        }
        return null;
    }

    /**
     * @param $product
     * @return string|void|null
     */
    public function showDiscount()
    {
        $product = $this->getProduct();
        if ($this->helper->isEnabledDiscount() && !$this->isExcludedBrand($product)) {
            return true;
        }
    }

    public function getDiscountLabelPosition()
    {
        return $this->helper->discountLabelPosition();
    }

    public function getDiscountBgColor()
    {
        return $this->helper->getDiscountBgColor();
    }
    public function getStoreId(): int
    {
        return (int)$this->storeManager->getStore()->getId();
    }

    public function getChildProductLabels(): array
    {
        $result = [];

        $product = $this->getProduct();

        if ($product->getTypeId() !== 'configurable') {
            return $result;
        }

        $attr = $this->helper->getAttrCode();

        if (!$attr) {
            return $result;
        }

        $children = $product->getTypeInstance()
            ->getUsedProductCollection($product)
            ->addAttributeToSelect($attr);

        foreach ($children as $child) {
            $result[$child->getId()] = $child->getData($attr);
        }

        return $result;
    }

    public function getInitialDiscountPercent(): string
    {
        $product = $this->getProduct();

        if (!$product) {
            return '';
        }

        $regularPrice = (float) $product->getPrice();
        $finalPrice   = (float) $product->getFinalPrice();

        if ($regularPrice <= 0 || $finalPrice <= 0 || $finalPrice >= $regularPrice) {
            return '';
        }

        $percent = (int) round((($regularPrice - $finalPrice) / $regularPrice) * 100);

        return $percent > 0 ? '-' . $percent . '%' : '';
    }

    public function getJsonConfig(): array
    {
        return [
            'jsonUrl'        => $this->getLabelJsonUrl(),
            'labelValue'     => $this->getProductLabelValue(),
            'labelMap'       => $this->getChildProductLabels(),
            'showDiscount'   => $this->showDiscount(),
            'productId' => (int)$this->getProduct()->getId(),
            'discountBgColor' => $this->getDiscountBgColor(),
            'discountLabelPosition' => $this->getDiscountLabelPosition(),
            'initialDiscountPercent' => $this->getInitialDiscountPercent(),
        ];
    }
}
