<?php
namespace Udeytech\FilterSpecialPrice\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer;

class SetDefaultSorting implements ObserverInterface
{
    public function execute(Observer $observer)
    {
        $toolbar = $observer->getToolbar();
        $collection = $observer->getCollection();
        $category = $toolbar->getCurrentCategory();

        // Assuming you have a method to determine the category level
        $categoryLevel = $this->getCategoryLevel($category->getId());

        // Assuming "default_sort_direction" is the attribute code
        $defaultDirection = $category->getData('default_sort_direction');

        // Set the default sorting direction based on category level
        if ($categoryLevel <= 2) {
            $direction = 'asc';
        } else {
            $direction = 'desc';
        }

        // Set the default sorting direction for the collection
        if (!$toolbar->getDirection()) {
            // Only set the direction if it's not already set by the user
            $toolbar->setDefaultDirection($direction);
        }

        // Update the toolbar's default sorting
        $toolbar->setCollection($collection);
    }

    // Your custom method to determine the category level
    private function getCategoryLevel($categoryId)
    {
        // Implement your logic here to retrieve the category level based on the category ID
        // You can use Magento's category model or any other method to fetch this information
    }
}