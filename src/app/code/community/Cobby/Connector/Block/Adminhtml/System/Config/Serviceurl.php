<?php
/**
 * Read-only admin display of the cobby service URL (cobby/settings/base_url),
 * analog Magento 2 Cobby\Connector\Block\Adminhtml\System\Config\ServiceUrl.
 *
 * Der cobby-Service setzt die URL beim Verbinden (Setup-API import) - sie wird
 * hier nur angezeigt, nicht bearbeitet.
 */
class Cobby_Connector_Block_Adminhtml_System_Config_Serviceurl
    extends Mage_Adminhtml_Block_System_Config_Form_Field
{
    /**
     * @param Varien_Data_Form_Element_Abstract $element
     * @return string
     */
    protected function _getElementHtml(Varien_Data_Form_Element_Abstract $element)
    {
        $url = (string) Mage::helper('cobby_connector/settings')->getCobbyUrl();
        if ($url === '') {
            $url = Mage::helper('cobby_connector')->__('Not set — connect this shop in cobby');
        }

        return $this->escapeHtml($url);
    }
}
