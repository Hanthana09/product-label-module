<?php
declare(strict_types=1);

namespace BS\ProductLabel\Controller\Adminhtml\JsonStatus;

use BS\ProductLabel\Model\LabelJsonGenerator;
use Magento\Backend\App\Action;
use Magento\Framework\Controller\Result\JsonFactory;

class DoGenerate extends Action
{
    public const ADMIN_RESOURCE = 'BS_ProductLabel::jsonstatus'; // adjust ACL

    public function __construct(
        Action\Context $context,
        private readonly LabelJsonGenerator $generator,
        private readonly JsonFactory $resultJsonFactory
    ) {
        parent::__construct($context);
    }

    public function execute()
    {
        $result = $this->resultJsonFactory->create();

        try {
            $websiteId = (int)$this->getRequest()->getParam('website_id');
            $path = $this->generator->generateForWebsite($websiteId);

            return $result->setData([
                'success' => true,
                'message' => (string)__('JSON generated successfully.'),
                'path'    => $path,
            ]);
        } catch (\Throwable $e) {
            return $result->setData([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
