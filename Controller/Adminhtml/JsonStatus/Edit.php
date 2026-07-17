<?php
declare(strict_types=1);

namespace BS\ProductLabel\Controller\Adminhtml\JsonStatus;

class Edit extends \BS\ProductLabel\Controller\Adminhtml\JsonStatus
{

    protected $resultPageFactory;

    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Framework\Registry $coreRegistry
     * @param \Magento\Framework\View\Result\PageFactory $resultPageFactory
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\Registry $coreRegistry,
        \Magento\Framework\View\Result\PageFactory $resultPageFactory
    ) {
        $this->resultPageFactory = $resultPageFactory;
        parent::__construct($context, $coreRegistry);
    }

    /**
     * Edit action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        // 1. Get ID and create model
        $id = $this->getRequest()->getParam('jsonstatus_id');
        $model = $this->_objectManager->create(\BS\ProductLabel\Model\JsonStatus::class);

        // 2. Initial checking
        if ($id) {
            $model->load($id);
            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(__('This Jsonstatus no longer exists.'));
                /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
                $resultRedirect = $this->resultRedirectFactory->create();
                return $resultRedirect->setPath('*/*/');
            }
        }
        $this->_coreRegistry->register('bs_productlabel_jsonstatus', $model);

        // 3. Build edit form
        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */
        $resultPage = $this->resultPageFactory->create();
        $this->initPage($resultPage)->addBreadcrumb(
            $id ? __('Edit Jsonstatus') : __('New Jsonstatus'),
            $id ? __('Edit Jsonstatus') : __('New Jsonstatus')
        );
        $resultPage->getConfig()->getTitle()->prepend(__('Jsonstatuss'));
        $resultPage->getConfig()->getTitle()->prepend($model->getId() ? __('Edit Jsonstatus %1', $model->getId()) : __('New Jsonstatus'));
        return $resultPage;
    }
}

