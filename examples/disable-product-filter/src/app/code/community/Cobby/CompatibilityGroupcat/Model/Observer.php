<?php
/**
 * Example: let cobby see all products while Amasty Customer Group Catalog is installed.
 *
 * Amasty_Groupcat hides products per customer group by adding a filter to product
 * collections. The filter is skipped while the registry key
 * 'amgroupcat_fetching_category' is set. cobby works in an API request without a
 * customer, so the filter would hide products from cobby's export.
 */
class Cobby_CompatibilityGroupcat_Model_Observer
{
    const REGISTRY_KEY = 'amgroupcat_fetching_category';

    /**
     * Observes cobby_catalog_product_export_ids_before and cobby_catalog_product_export_before.
     *
     * @param Varien_Event_Observer $observer
     * @return $this
     */
    public function disableGroupcatFilter(Varien_Event_Observer $observer)
    {
        // Mage::register() throws if the key already exists
        if (!Mage::registry(self::REGISTRY_KEY)) {
            Mage::register(self::REGISTRY_KEY, true);
        }

        return $this;
    }
}
