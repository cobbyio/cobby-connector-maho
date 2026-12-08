<?php
/*
 * @copyright Copyright (c) cobby GmbH & Co. KG (https://www.cobby.io). All rights reserved.
 * @license http://opensource.org/licenses/osl-3.0.php  Open Software License (OSL 3.0).
 */

class Cobby_Connector_Helper_Cobbyapi extends Mage_Core_Helper_Abstract
{
    /**
     * @var Cobby_Connector_Helper_Settings
     */
    private $settings;

    /**
     * Constructor.
     */
    public function __construct()
    {
        $this->settings = Mage::helper('cobby_connector/settings');
    }

    /**
     * Create a cobby request with required items
     *
     * @return array
     */
    private function createCobbyRequest()
    {
        $result = array();
        $result['ShopUrl']      = $this->settings->getDefaultBaseUrl();
        $result['CobbyVersion'] = $this->settings->getCobbyVersion();

        return $result;
    }

    /**
     * Performs an HTTP POST (JSON) request to the configured cobby service URL.
     *
     * The URL is configured by cobby when it connects the shop.
     *
     * Maho ships neither Zend_Rest_Client nor Zend_Http_Client (Zend Framework 1
     * was removed), so we use Symfony's HttpClient, the same stack Maho core uses
     * for outbound requests (e.g. Mage_Directory_Model_Currency_Import_Fixerio).
     *
     * @param string $method
     * @param array  $data
     * @return mixed
     * @throws Exception
     */
    public function restPost($method, $data = null)
    {
        $baseUrl = rtrim((string)$this->settings->getCobbyUrl(), '/');
        if ($baseUrl === '') {
            return null;
        }
        $url = $baseUrl . '/' . ltrim($method, '/');

        // Kurze Timeouts, damit ein nicht erreichbarer Service das Speichern
        // im Shop nicht blockiert. 'timeout' ist bei Symfony nur ein
        // Idle-Timeout; erst 'max_duration' begrenzt den Request insgesamt.
        $client = \Symfony\Component\HttpClient\HttpClient::create(array(
            'timeout' => 2,
            'max_duration' => 2,
            'max_redirects' => 0,
        ));

        // 'json' setzt Content-Type application/json und kodiert den Body.
        $response = $client->request('POST', $url, array(
            'json' => is_array($data) ? $data : array(),
        ));

        // Pass false so HTTP error status codes do not throw here, letting us read
        // the error body and surface the service message like the old client did.
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        $restResultAsObject = json_decode($body);

        if ($status < 200 || $status >= 300) { // alles ausserhalb 2xx ist ein Fehler (Webhook liefert 202)
            $message = isset($restResultAsObject->message) ? $restResultAsObject->message : $body;
            throw new Exception($message);
        }

        return $restResultAsObject;
    }

    /**
     * Notify cobby about magento changes
     *
     * @param $objectType
     * @param $method
     * @param $objectIds
     * @throws Exception
     */
    public function notifyCobbyService($objectType, $method, $objectIds)
    {
        $request = $this->createCobbyRequest();
        if ($this->settings->getCobbyUrl() != '') {
            // ObjectId (numerische Queue-ID) als int, ObjectType/Method als String.
            $request['ObjectType'] = (string)$objectType;
            $request['ObjectId']   = (int)$objectIds;
            $request['Method']     = (string)$method;

            try {
                // Ziel ist der cobby-Service-Webhook: {base_url}/webhook
                // (base_url = https://.../magento/extension).
                $this->restPost('webhook', $request);
            } catch (Exception $e) {
                if ($e->getCode() != 1000) { //Timeout
//                    throw $e; //TODO: throw
                }
            }
        }
    }
}
