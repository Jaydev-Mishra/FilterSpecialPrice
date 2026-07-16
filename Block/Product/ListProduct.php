<?php
namespace Udeytech\FilterSpecialPrice\Block\Product;

use Magento\Catalog\Block\Product\ListProduct as MagentoListProduct;

class ListProduct extends MagentoListProduct
{
    /**
     * Get the default sort by value for the product list.
     * Override this method to set your desired default sorting order.
     *
     * @return string
     */
    protected function _getProductCollection()
    {
        $this->getListBlock()->setDefaultDirection('asc');
        $this->getListBlock()->setDefaultSortBy('special_price');

        return parent::_getProductCollection();
    }
}
