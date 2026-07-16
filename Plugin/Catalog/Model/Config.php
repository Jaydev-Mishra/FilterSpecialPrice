<?php
namespace Udeytech\FilterSpecialPrice\Plugin\Catalog\Model;
class Config
{
    public function afterGetAttributeUsedForSortByArray(
        \Magento\Catalog\Model\Config $catalogConfig,
        $results
    )
    {
        // $results['special_price'] = __('Special Price');
        return $results;
    }
}