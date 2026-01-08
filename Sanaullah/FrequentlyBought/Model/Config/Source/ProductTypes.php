<?php
namespace Sanaullah\FrequentlyBought\Model\Config\Source;

use Magento\Framework\Option\ArrayInterface;

class ProductTypes implements ArrayInterface
{
    public function toOptionArray()
    {
        return [
            ['value' => 'crosssell', 'label' => __('Cross-sell')],
            ['value' => 'upsell', 'label' => __('Upsell')],
            ['value' => 'related', 'label' => __('Related')],
        ];
    }
}
