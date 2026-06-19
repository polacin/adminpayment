<?php
/**
 * PL Development.
 *
 * @category    PL
 * @author      Linh Pham <plinh5@gmail.com>
 * @copyright   Copyright (c) 2016 PL Development. (http://www.polacin.com)
 */
namespace PL\Adminpayment\Model;

class Adminpayment extends \Magento\Payment\Model\Method\AbstractMethod
{
    const METHOD_CODE = 'adminpayment';

    /**
     * @var string
     */
    protected $_code = self::METHOD_CODE;

    /**
     * @var bool
     */
    protected $_canUseCheckout = false;

    /**
     * @param \Magento\Payment\Model\InfoInterface $payment
     * @param float $amount
     * @return $this
     */
    public function authorize(\Magento\Payment\Model\InfoInterface $payment, $amount)
    {
        if ($this->getConfigData('capture_auto') && $payment->getOrder()->canInvoice()) {
            $invoice = $payment->getOrder()->prepareInvoice();
            $invoice->register();
            $payment->getOrder()->addRelatedObject($invoice);
        }
        if ($this->getConfigData('shipment_auto') && $payment->getOrder()->canShip()) {
            $shipment = $payment->getOrder()->prepareShipment();
            $shipment->register();
            $payment->getOrder()->addRelatedObject($shipment);
        }
        return $this;
    }
}
