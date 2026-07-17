<?php
declare(strict_types=1);

namespace BS\ProductLabel\Model;

use BS\ProductLabel\Api\Data\JsonStatusInterface;
use BS\ProductLabel\Api\Data\JsonStatusInterfaceFactory;
use BS\ProductLabel\Api\Data\JsonStatusSearchResultsInterfaceFactory;
use BS\ProductLabel\Api\JsonStatusRepositoryInterface;
use BS\ProductLabel\Model\ResourceModel\JsonStatus as ResourceJsonStatus;
use BS\ProductLabel\Model\ResourceModel\JsonStatus\CollectionFactory as JsonStatusCollectionFactory;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

class JsonStatusRepository implements JsonStatusRepositoryInterface
{

    /**
     * @var JsonStatusInterfaceFactory
     */
    protected $jsonStatusFactory;

    /**
     * @var JsonStatusCollectionFactory
     */
    protected $jsonStatusCollectionFactory;

    /**
     * @var JsonStatus
     */
    protected $searchResultsFactory;

    /**
     * @var CollectionProcessorInterface
     */
    protected $collectionProcessor;

    /**
     * @var ResourceJsonStatus
     */
    protected $resource;


    /**
     * @param ResourceJsonStatus $resource
     * @param JsonStatusInterfaceFactory $jsonStatusFactory
     * @param JsonStatusCollectionFactory $jsonStatusCollectionFactory
     * @param JsonStatusSearchResultsInterfaceFactory $searchResultsFactory
     * @param CollectionProcessorInterface $collectionProcessor
     */
    public function __construct(
        ResourceJsonStatus $resource,
        JsonStatusInterfaceFactory $jsonStatusFactory,
        JsonStatusCollectionFactory $jsonStatusCollectionFactory,
        JsonStatusSearchResultsInterfaceFactory $searchResultsFactory,
        CollectionProcessorInterface $collectionProcessor
    ) {
        $this->resource = $resource;
        $this->jsonStatusFactory = $jsonStatusFactory;
        $this->jsonStatusCollectionFactory = $jsonStatusCollectionFactory;
        $this->searchResultsFactory = $searchResultsFactory;
        $this->collectionProcessor = $collectionProcessor;
    }

    /**
     * @inheritDoc
     */
    public function save(JsonStatusInterface $jsonStatus)
    {
        try {
            $this->resource->save($jsonStatus);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(__(
                'Could not save the jsonStatus: %1',
                $exception->getMessage()
            ));
        }
        return $jsonStatus;
    }

    /**
     * @inheritDoc
     */
    public function get($jsonStatusId)
    {
        $jsonStatus = $this->jsonStatusFactory->create();
        $this->resource->load($jsonStatus, $jsonStatusId);
        if (!$jsonStatus->getId()) {
            throw new NoSuchEntityException(__('JsonStatus with id "%1" does not exist.', $jsonStatusId));
        }
        return $jsonStatus;
    }

    /**
     * @inheritDoc
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $criteria
    ) {
        $collection = $this->jsonStatusCollectionFactory->create();

        $this->collectionProcessor->process($criteria, $collection);

        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($criteria);

        $items = [];
        foreach ($collection as $model) {
            $items[] = $model;
        }

        $searchResults->setItems($items);
        $searchResults->setTotalCount($collection->getSize());
        return $searchResults;
    }

    /**
     * @inheritDoc
     */
    public function delete(JsonStatusInterface $jsonStatus)
    {
        try {
            $jsonStatusModel = $this->jsonStatusFactory->create();
            $this->resource->load($jsonStatusModel, $jsonStatus->getJsonstatusId());
            $this->resource->delete($jsonStatusModel);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(__(
                'Could not delete the JsonStatus: %1',
                $exception->getMessage()
            ));
        }
        return true;
    }

    /**
     * @inheritDoc
     */
    public function deleteById($jsonStatusId)
    {
        return $this->delete($this->get($jsonStatusId));
    }
}

