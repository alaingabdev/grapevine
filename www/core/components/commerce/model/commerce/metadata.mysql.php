<?php

$xpdo_meta_map = array (
  'xPDOSimpleObject' => 
  array (
    0 => 'comSimpleObject',
  ),
  'comSimpleObject' => 
  array (
    0 => 'comCurrency',
    1 => 'comProduct',
    2 => 'comProductBundleProduct',
    3 => 'comProductPriceIndex',
    4 => 'comProductMatrix',
    5 => 'comProductMatrixColumn',
    6 => 'comProductMatrixRow',
    7 => 'comOrder',
    8 => 'comOrderField',
    9 => 'comOrderItem',
    10 => 'comOrderShipment',
    11 => 'comInvoice',
    12 => 'comDeliveryType',
    13 => 'comShippingMethod',
    14 => 'comStatus',
    15 => 'comStatusChange',
    16 => 'comStatusChangeAction',
    17 => 'comTaxGroup',
    18 => 'comTaxRule',
    19 => 'comTaxRate',
    20 => 'comOrderItemTax',
    21 => 'comOrderItemAdjustment',
    22 => 'comOrderLog',
    23 => 'comOrderAddress',
    24 => 'comAddress',
    25 => 'comOrderMessage',
    26 => 'comTransaction',
    27 => 'comTransactionLog',
    28 => 'comPaymentMethod',
    29 => 'comSchedulerTask',
    30 => 'comI18n',
    31 => 'comModule',
    32 => 'comCoupon',
    33 => 'comCouponUsage',
    34 => 'comDiscount',
  ),
  'comProduct' => 
  array (
    0 => 'comResourceProduct',
    1 => 'comProductBundle',
    2 => 'comProductMatrixProduct',
  ),
  'comOrder' => 
  array (
    0 => 'comCartOrder',
    1 => 'comProcessingOrder',
    2 => 'comCompletedOrder',
    3 => 'comCancelledOrder',
  ),
  'comCartOrder' => 
  array (
    0 => 'comSessionCartOrder',
  ),
  'xPDOObject' => 
  array (
    0 => 'comOrderLock',
  ),
  'comOrderItem' => 
  array (
    0 => 'comSessionCartOrderItem',
  ),
  'comShippingMethod' => 
  array (
    0 => 'comShippingMethodByCountry',
    1 => 'comShippingMethodByWeight',
  ),
  'comStatusChangeAction' => 
  array (
    0 => 'comStatusChangeActionEmail',
    1 => 'comStatusChangeActionEvent',
    2 => 'comStatusChangeActionInvoice',
    3 => 'comStatusChangeActionCaptureTransactions',
    4 => 'comStatusChangeActionWebhook',
  ),
  'comOrderItemAdjustment' => 
  array (
    0 => 'comOrderItemShippingAdjustment',
    1 => 'comOrderItemDiscountAdjustment',
    2 => 'comOrderItemExtraAdjustment',
  ),
  'comOrderMessage' => 
  array (
    0 => 'comOrderEmailMessage',
    1 => 'comOrderInternalMessage',
  ),
  'comOrderEmailMessage' => 
  array (
    0 => 'comOrderTemplatedEmailMessage',
  ),
  'comDiscount' => 
  array (
    0 => 'comFreeProductDiscount',
    1 => 'comUserDiscount',
    2 => 'comUserGroupDiscount',
  ),
);