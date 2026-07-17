<?php
declare(strict_types=1);

namespace BS\ProductLabel\Model;

use BS\ProductLabel\Model\ResourceModel\Label\CollectionFactory as LabelCollectionFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Filesystem;
use Magento\Framework\Filesystem\DirectoryList;
use Magento\Framework\Serialize\Serializer\Json;
use Psr\Log\LoggerInterface;
use Magento\Framework\App\ResourceConnection;
use Magento\Store\Model\StoreManagerInterface;

class LabelJsonGenerator
{
    public const RELATIVE_DIR = 'product_label';
    public const FILE_NAME    = 'label.json';

    public function __construct(
        private readonly LabelCollectionFactory $labelCollectionFactory,
        private readonly Filesystem $filesystem,
        private readonly Json $json,
        private readonly LoggerInterface $logger,
        private readonly StoreManagerInterface $storeManager,
        private readonly ResourceConnection $resource
    ) {}

    /**
     * Generate label.json for a given website id.
     *
     * Output: pub/media/{websiteId}/product_label/label.json
     */
    public function generateForWebsite(int $websiteId): array
    {
        if ($websiteId <= 0) {
            throw new LocalizedException(__('Invalid website id.'));
        }

        $media = $this->filesystem->getDirectoryWrite('media');
        $paths = [];

        $website = $this->storeManager->getWebsite($websiteId);
        $stores = $website->getStores();


        foreach ($stores as $store) {

            $storeId = (int)$store->getId();

            $data = $this->buildData($websiteId, $storeId);

            $relativePath = sprintf(
                '%s/%d/%d',
                self::RELATIVE_DIR,
                $websiteId,
                $storeId
            );

            $filePath = $relativePath . '/' . self::FILE_NAME;

            if (!$media->isExist($relativePath)) {
                $media->create($relativePath);
            }

            $media->writeFile(
                $filePath,
                $this->json->serialize($data)
            );

            $paths[] = $media->getAbsolutePath($filePath);
        }

        return $paths;
    }


    /**
     * Build array: option_id as key.
     *
     * {
     *   "123": {"bg_color":"#fff","text_color":"#000","position":1,"sort_order":10,"label_id":5},
     *   "456": {...}
     * }
     */
    private function buildData(int $websiteId, int $storeId): array
    {
        $collection = $this->labelCollectionFactory->create();

        $collection->addFieldToSelect([
            'label_id',
            'option_id',
            'bg_color',
            'text_color',
            'position',
            'position_plp',
            'sort_order',
            'website_id'
        ]);

        $collection->addFieldToFilter('website_id', $websiteId);
        $collection->addFieldToFilter('option_id', ['notnull' => true]);
        $collection->setOrder('sort_order', 'ASC');

        $result = [];

        foreach ($collection as $item) {

            $optionId = (int)$item->getOptionId();
            if (!$optionId) {
                continue;
            }

            $result[(string)$optionId] = [
                'label_id'     => (int)$item->getLabelId(),
                'bg_color'     => (string)$item->getBgColor(),
                'text_color'   => (string)$item->getTextColor(),
                'position'     => (int)$item->getPosition(),
                'position_plp' => (int)$item->getPositionPlp(),
                'sort_order'   => (int)$item->getSortOrder(),
                'website_id'   => $websiteId,
                'store_id'     => $storeId,
                'label_text'   => $this->getStoreOptionLabel($optionId, $storeId),
            ];
        }

        return $result;
    }
    private function getStoreOptionLabel(int $optionId, int $storeId): string
    {
        $connection = $this->resource->getConnection();
        $table = $this->resource->getTableName('eav_attribute_option_value');

        $select = $connection->select()
            ->from($table, ['value'])
            ->where('option_id = ?', $optionId)
            ->where('store_id IN (?)', [0, $storeId])
            ->order('store_id DESC')
            ->limit(1);

        return (string)$connection->fetchOne($select);
    }

}
