<?php
namespace Udeytech\FilterSpecialPrice\Plugin\Catalog\Block;

use Magento\Catalog\Model\Category;

class Toolbar
{
    public function aroundSetCollection(
        \Magento\Catalog\Block\Product\ProductList\Toolbar $subject,
        \Closure $proceed, $collection)
    {
        $currentOrder = $subject->getCurrentOrder();
        $result = $proceed($collection);
        $dir = $subject->getCurrentDirection();
        if($currentOrder)
        {
            if($currentOrder == 'special_price')
            {
                $subject->getCollection()->getSelect()
                            ->order('price_index.min_price '.strtoupper($dir));
            } 
        }
        else
        {
            $subject->getCollection()->getSelect()->reset('order')
                ->order('price_index.min_price ASC');
        }
        
        // var_dump($subject->getCollection()->getData());
        return $result;
    }
}