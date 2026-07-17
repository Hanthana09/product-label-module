<?php
declare(strict_types=1);

namespace BS\ProductLabel\Model;

use BS\ProductLabel\Api\Data\LabelInterface;
use Magento\Framework\Model\AbstractModel;

class Label extends AbstractModel implements LabelInterface
{

    /**
     * @inheritDoc
     */
    public function _construct()
    {
        $this->_init(\BS\ProductLabel\Model\ResourceModel\Label::class);
    }

    /**
     * @inheritDoc
     */
    public function getLabelId()
    {
        return $this->getData(self::LABEL_ID);
    }

    /**
     * @inheritDoc
     */
    public function setLabelId($labelId)
    {
        return $this->setData(self::LABEL_ID, $labelId);
    }

    /**
     * @inheritDoc
     */
    public function getOptionId()
    {
        return $this->getData(self::OPTION_ID);
    }

    /**
     * @inheritDoc
     */
    public function setOptionId($optionId)
    {
        return $this->setData(self::OPTION_ID, $optionId);
    }

    /**
     * @inheritDoc
     */
    public function getBgColor()
    {
        return $this->getData(self::BG_COLOR);
    }

    /**
     * @inheritDoc
     */
    public function setBgColor($bgColor)
    {
        return $this->setData(self::BG_COLOR, $bgColor);
    }

    /**
     * @inheritDoc
     */
    public function getTextColor()
    {
        return $this->getData(self::TEXT_COLOR);
    }

    /**
     * @inheritDoc
     */
    public function setTextColor($textColor)
    {
        return $this->setData(self::TEXT_COLOR, $textColor);
    }

    /**
     * @inheritDoc
     */
    public function getPosition()
    {
        return $this->getData(self::POSITION);
    }

    /**
     * @inheritDoc
     */
    public function setPosition($position)
    {
        return $this->setData(self::POSITION, $position);
    }

    /**
     * @inheritDoc
     */
    public function getSortOrder()
    {
        return $this->getData(self::SORT_ORDER);
    }

    /**
     * @inheritDoc
     */
    public function setSortOrder($sortOrder)
    {
        return $this->setData(self::SORT_ORDER, $sortOrder);
    }
}

