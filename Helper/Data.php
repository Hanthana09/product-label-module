<?php
/**
 * Copyright © 2026 B&S International. All rights reserved.
 * https://www.bs-group-sa.com/
 */

/**
 * @category BS
 * @package  BS_ProductLabel
 * @license http://opensource.org/licenses/osl-3.0.php  Open Software License (OSL 3.0)
 *
 * @author   Namal Dissanayake <ndissanayake@bs-international.nl>
 */

namespace BS\ProductLabel\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
/**
 * Class Data
 * @package BS\ProductLabel\Helper
 */
class Data extends AbstractHelper
{
    const ATTRIBUTE_CODE = 'bsproductlabel/general/attr_code';

    const IS_ENABLED = 'bsproductlabel/general/enabled';

    const DISCOUNT_LABEL_ENABLED ='bsproductlabel/general/enabled_discount';

    const  HIDE_BELOW = 'bsproductlabel/general/hide_below';

    const EXCLUDED_BRAND_IDS='bsproductlabel/general/excluded_brand_ids';
    const DISCOUNT_LABEL_POSITION = 'bsproductlabel/general/discount_label_position';

    private $json;
    /**
     * @param Context $context
     */
    public function __construct(
        Context $context,
    ){
        parent::__construct($context);
    }

    /**
     * @return mixed
     */
    public function getAttrCode()
    {
        return $this->scopeConfig->getValue(self::ATTRIBUTE_CODE,\Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }

    /**
     * @return mixed
     */
    public function isEnabled()
    {
        return $this->scopeConfig->getValue(self::IS_ENABLED,\Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }

    /**
     * @return mixed
     */
    public function isEnabledDiscount()
    {
        return $this->scopeConfig->getValue(self::DISCOUNT_LABEL_ENABLED,\Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }


    /**
     * @return int|mixed
     */
    public function hideBelow()
    {
        return  $this->scopeConfig->getValue(self::HIDE_BELOW,\Magento\Store\Model\ScopeInterface::SCOPE_STORE) ?? 1;
    }

    /**
     * @return string[]
     */
    public function getExcludedBrandIds()
    {
        $excludeIds = $this->scopeConfig->getValue(self::EXCLUDED_BRAND_IDS) ?? '';
        if($excludeIds) {
            return explode(",", trim($this->scopeConfig->getValue(self::EXCLUDED_BRAND_IDS, \Magento\Store\Model\ScopeInterface::SCOPE_STORE)));
        }
        return null;
    }

    public function discountLabelPosition()
    {
        return $this->scopeConfig->getValue(self::DISCOUNT_LABEL_POSITION,\Magento\Store\Model\ScopeInterface::SCOPE_STORE) ?? 1;
    }

    public function getDiscountBgColor()
    {
        return $this->scopeConfig->getValue('bsproductlabel/general/bg_color_discount_label',\Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }
}
