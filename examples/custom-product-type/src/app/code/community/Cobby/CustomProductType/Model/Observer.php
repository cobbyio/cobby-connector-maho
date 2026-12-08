<?php
/**
 * Example: control product types during cobby import and export.
 *
 * - Export: virtual products are shown as simple products in cobby.
 * - Import: existing products keep the type stored in Magento (so the "simple"
 *   from cobby does not turn a virtual product into a simple one); new products
 *   whose SKU starts with VIRTUAL_SKU_PREFIX are created as virtual products.
 */
class Cobby_CustomProductType_Model_Observer
{
    const TYPE_SIMPLE = Mage_Catalog_Model_Product_Type::TYPE_SIMPLE;
    const TYPE_VIRTUAL = Mage_Catalog_Model_Product_Type::TYPE_VIRTUAL;

    /** Columns of cobby's import rows */
    const COL_ID = '_id';
    const COL_SKU = 'sku';
    const COL_TYPE = '_type';

    /** New products with this SKU prefix become virtual products */
    const VIRTUAL_SKU_PREFIX = 'foo';

    /**
     * Observes cobby_import_product_import_before.
     *
     * transport: getRows()/setRows(), getTypeModels()/setTypeModels(), getUsedSkus()
     *
     * @param Varien_Event_Observer $observer
     * @return $this
     */
    public function importBefore(Varien_Event_Observer $observer)
    {
        /** @var Varien_Object $transport */
        $transport = $observer->getEvent()->getTransport();
        $rows = $transport->getRows();
        $typeModels = $transport->getTypeModels();

        $storedTypes = $this->getStoredTypes($rows);

        foreach ($rows as $index => $row) {
            if (!empty($row[self::COL_ID]) && isset($storedTypes[$row[self::COL_ID]])) {
                // existing product: keep the type stored in Magento
                $rows[$index][self::COL_TYPE] = $storedTypes[$row[self::COL_ID]];
            } elseif (!empty($row[self::COL_SKU]) && strpos($row[self::COL_SKU], self::VIRTUAL_SKU_PREFIX) === 0) {
                // new product: choose the type, here by SKU prefix
                $rows[$index][self::COL_TYPE] = self::TYPE_VIRTUAL;
            }

            // every type used in the batch must be initialised by the import
            $type = isset($rows[$index][self::COL_TYPE]) ? $rows[$index][self::COL_TYPE] : null;
            if ($type && !in_array($type, $typeModels)) {
                $typeModels[] = $type;
            }
        }

        $transport->setRows($rows);
        $transport->setTypeModels($typeModels);

        return $this;
    }

    /**
     * Observes cobby_catalog_product_export_after.
     *
     * transport: getRows()/setRows() – exported products keyed by product ID
     *
     * @param Varien_Event_Observer $observer
     * @return $this
     */
    public function exportAfter(Varien_Event_Observer $observer)
    {
        /** @var Varien_Object $transport */
        $transport = $observer->getEvent()->getTransport();
        $rows = $transport->getRows();

        foreach ($rows as $productId => $row) {
            if (isset($row['_type']) && $row['_type'] == self::TYPE_VIRTUAL) {
                $rows[$productId]['_type'] = self::TYPE_SIMPLE;
            }
        }

        $transport->setRows($rows);

        return $this;
    }

    /**
     * Product ID => type ID for the existing products of the batch.
     *
     * @param array $rows
     * @return array
     */
    protected function getStoredTypes(array $rows)
    {
        $ids = array();
        foreach ($rows as $row) {
            if (!empty($row[self::COL_ID])) {
                $ids[] = (int)$row[self::COL_ID];
            }
        }
        if (!$ids) {
            return array();
        }

        $types = array();
        $collection = Mage::getResourceModel('catalog/product_collection')
            ->addFieldToFilter('entity_id', array('in' => array_unique($ids)));
        foreach ($collection as $product) {
            $types[$product->getId()] = $product->getTypeId();
        }

        return $types;
    }
}
