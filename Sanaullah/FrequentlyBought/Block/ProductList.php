<?php
namespace Sanaullah\FrequentlyBought\Block;

use Magento\Framework\View\Element\Template;
use Magento\Catalog\Model\ProductFactory;
use Magento\Catalog\Model\Product;
use Magento\Framework\App\RequestInterface;
use Magento\Catalog\Model\ProductRepository;
use Magento\Store\Model\ScopeInterface;

class ProductList extends Template
{
    protected $productFactory;
    protected $productRepository;
    protected $request;
    protected $scopeConfig;

    public function __construct(
        Template\Context $context,
        ProductRepository $productRepository,
        RequestInterface $request,
        array $data = []
    ) {
        $this->productRepository = $productRepository;
        $this->request = $request;
        $this->scopeConfig = $context->getScopeConfig();
        parent::__construct($context, $data);
    }

    public function getCrossSellProducts()
    {
        $currentProductId = $this->request->getParam('id');
        $product = $this->productRepository->getById($currentProductId);

        // Retrieve the cross-sell products for the current product
        $crossSellProductsArr = [];
        $crossSellProductsArr = [$product];
        $crossSellProducts = $product->getCrossSellProducts();
        $count = 0;
        $limit = max(0, $this->getMaxProducts() - 1);
        foreach ($crossSellProducts as $crProduct) {
            if ($crProduct->getIsSalable() && $count < $limit) {
                $crossSellProductsArr[] = $this->productRepository->getById($crProduct->getId());
                $count++;
            }
        }

        return $crossSellProductsArr;
    }

    /**
     * Return products based on admin configuration (crosssell, upsell, related)
     * will include the current product as first element and up to 3 related items.
     * @return array
     */
    public function getProducts()
    {
        $currentProductId = $this->request->getParam('id');
        $product = $this->productRepository->getById($currentProductId);

        $configured = $this->scopeConfig->getValue('sanaullah_frequentlybought/general/product_types', ScopeInterface::SCOPE_STORE);
        if (empty($configured)) {
            $types = ['crosssell'];
        } else {
            if (is_array($configured)) {
                $types = $configured;
            } else {
                $types = explode(',', $configured);
            }
        }

        $result = [$product];
        $count = 0;
        $limit = max(0, $this->getMaxProducts() - 1);
        foreach ($types as $type) {
            if ($count >= $limit) break;
            switch (trim($type)) {
                case 'upsell':
                    $items = $product->getUpSellProducts();
                    break;
                case 'related':
                    $items = $product->getRelatedProducts();
                    break;
                case 'crosssell':
                default:
                    $items = $product->getCrossSellProducts();
                    break;
            }

            foreach ($items as $item) {
                if ($count >= $limit) break;
                if ($item->getIsSalable()) {
                    $prod = $this->productRepository->getById($item->getId());
                    // avoid duplicates
                    $exists = false;
                    foreach ($result as $r) {
                        if ($r->getId() == $prod->getId()) { $exists = true; break; }
                    }
                    if (!$exists) {
                        $result[] = $prod;
                        $count++;
                    }
                }
            }
        }

        return $result;
    }

    /**
     * Whether checkboxes should be checked on load (admin config)
     * @return bool
     */
    public function isCheckboxCheckedByDefault()
    {
        $val = $this->scopeConfig->getValue('sanaullah_frequentlybought/general/checked_by_default', ScopeInterface::SCOPE_STORE);
        return (bool)$val;
    }

    /**
     * Get the configured section title or a sensible default.
     * @return string
     */
    public function getTitle()
    {
        $val = $this->scopeConfig->getValue('sanaullah_frequentlybought/general/title', ScopeInterface::SCOPE_STORE);
        return $val ?: __('Complete the routine');
    }

    /**
     * Get maximum products to display (including current product)
     * @return int
     */
    public function getMaxProducts()
    {
        $val = (int)$this->scopeConfig->getValue('sanaullah_frequentlybought/general/max_products', ScopeInterface::SCOPE_STORE);
        return $val > 0 ? $val : 4;
    }
}