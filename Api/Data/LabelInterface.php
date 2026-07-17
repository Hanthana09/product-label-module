<?php
declare(strict_types=1);

namespace BS\ProductLabel\Api\Data;

interface LabelInterface
{

    const TEXT_COLOR = 'text_color';
    const SORT_ORDER = 'sort_order';
    const OPTION_ID = 'option_id';
    const POSITION = 'position';
    const LABEL_ID = 'label_id';
    const BG_COLOR = 'bg_color';

    /**
     * Get label_id
     * @return string|null
     */
    public function getLabelId();

    /**
     * Set label_id
     * @param string $labelId
     * @return \BS\ProductLabel\Label\Api\Data\LabelInterface
     */
    public function setLabelId($labelId);

    /**
     * Get option_id
     * @return string|null
     */
    public function getOptionId();

    /**
     * Set option_id
     * @param string $optionId
     * @return \BS\ProductLabel\Label\Api\Data\LabelInterface
     */
    public function setOptionId($optionId);

    /**
     * Get bg_color
     * @return string|null
     */
    public function getBgColor();

    /**
     * Set bg_color
     * @param string $bgColor
     * @return \BS\ProductLabel\Label\Api\Data\LabelInterface
     */
    public function setBgColor($bgColor);

    /**
     * Get text_color
     * @return string|null
     */
    public function getTextColor();

    /**
     * Set text_color
     * @param string $textColor
     * @return \BS\ProductLabel\Label\Api\Data\LabelInterface
     */
    public function setTextColor($textColor);

    /**
     * Get position
     * @return string|null
     */
    public function getPosition();

    /**
     * Set position
     * @param string $position
     * @return \BS\ProductLabel\Label\Api\Data\LabelInterface
     */
    public function setPosition($position);

    /**
     * Get sort_order
     * @return string|null
     */
    public function getSortOrder();

    /**
     * Set sort_order
     * @param string $sortOrder
     * @return \BS\ProductLabel\Label\Api\Data\LabelInterface
     */
    public function setSortOrder($sortOrder);
}

