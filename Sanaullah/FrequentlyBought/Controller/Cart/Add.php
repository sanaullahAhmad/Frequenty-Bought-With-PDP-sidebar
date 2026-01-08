<?php
namespace Sanaullah\FrequentlyBought\Controller\Cart;

use Magento\Framework\App\Action\Action;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Checkout\Model\Cart;
use Magento\Framework\App\Action\Context;
use Magento\Catalog\Model\ProductRepository;
use Psr\Log\LoggerInterface;

class Add extends Action
{
    protected $jsonFactory;
    protected $cart;
    protected $productRepository;
    protected $logger;

    public function __construct(
        Context $context,
        JsonFactory $jsonFactory,
        Cart $cart,
        ProductRepository $productRepository,
        LoggerInterface $logger
    ) {
        $this->jsonFactory = $jsonFactory;
        $this->cart = $cart;
        $this->productRepository = $productRepository;
        $this->logger = $logger;
        parent::__construct($context);
    }
    
    public function execute()
    {
        $result = $this->jsonFactory->create();

        try {
            // Get the raw JSON data from the request
            $rawData = $this->getRequest()->getContent();
            $data = json_decode($rawData, true);

            // Retrieve the product IDs from the data
            $productIds = isset($data['productIds']) ? $data['productIds'] : null;

            // Check if product IDs are provided
            if (!empty($productIds)) {
                foreach ($productIds as $productId) {
                    // Load each product by ID
                    $product = $this->productRepository->getById($productId);

                    // Check if the product is valid and saleable
                    if ($product->isSaleable()) {
                        // Check if the product is already in the cart
                        $quoteItem = $this->cart->getQuote()->getItemByProduct($product);

                        if ($quoteItem) {
                            // If product exists, update the quantity
                            $quoteItem->setQty($quoteItem->getQty() + 1);  // Increase quantity by 1
                            $quoteItem->save();
                        } else {
                            // If product is not in the cart, add it to the cart with quantity 1
                            $this->cart->addProduct($product, 1); // Add 1 quantity of the product
                        }
                    } else {
                        // If the product is not saleable, you can log or handle the error
                        $this->messageManager->addErrorMessage("Product with ID {$productId} is not saleable.");
                    }
                }
                
                // Save the cart after all products are added/updated
                $this->cart->save();

                // Add success message
                $this->messageManager->addSuccessMessage("Products added to cart successfully.");

                // Return success response
                return $result->setData(['success' => true]);
            }

            // Handle case where no product IDs are provided
            $this->messageManager->addErrorMessage("No product IDs received.");
            return $result->setData(['success' => false, 'message' => "No product IDs received."]);
            
        } catch (\Exception $e) {
            // Log any exception and return an error message
            $this->messageManager->addErrorMessage($e->getMessage());
            return $result->setData(['success' => false, 'message' => $e->getMessage()]);
        }
    }


}
