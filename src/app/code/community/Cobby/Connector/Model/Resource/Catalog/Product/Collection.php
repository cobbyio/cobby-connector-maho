<?php
/*
 * @copyright Copyright (c) cobby GmbH & Co. KG (https://www.cobby.io). All rights reserved.
 * @license http://opensource.org/licenses/osl-3.0.php  Open Software License (OSL 3.0).
 */

class Cobby_Connector_Model_Resource_Catalog_Product_Collection extends Mage_Catalog_Model_Resource_Product_Collection
{
    public function isEnabledFlat()
    {
        return false;
    }

    // Kein eigenes _getLoadAttributesSelect() mehr: Die fruehere Kopie der
    // Magento-1-Implementierung passt nicht zu Mahos EAV-Collection (andere
    // Join-Struktur) und fuehrte beim Produkt-Export zu "Data integrity: No
    // header row found for attribute". Maho laedt Store- und Default-Werte
    // selbst korrekt (t_d/t_s, Store-Wert vor Default).
}
