<?php

namespace App\Enums;

class FileTypes extends BaseEnum
{
    public const ORDER = 'order';
    public const ORDER_ATTACHMENT = 'order_attachment';
    public const ORDER_VISIT = 'order_visit';
    public const VISIT = 'visit';
    public const TICKET = 'ticket';
    public const OUT_OF_ORDER = 'out_of_order';
    public const CAR_CONTROL = 'car_control';
    public const INVOICE = 'invoice';
    public const ORDER_CANCEL = 'order_cancel';
    public const EMPLOYEE_RESIDENCE_PERMIT = 'employee_residence_permit';
    public const EMPLOYEE_ID_DOC = 'employee_id_doc';
    public const EMPLOYEE_ATTACHMENT = 'employee_attachment';
    public const SUPPLIER_CONTRACT = 'supplier_contract';
    public const SUPPLIER_PRICE_LIST = 'supplier_price_list';
    public const SUPPLIER_ATTACHMENT = 'supplier_attachment';
    public const SHIFT = 'shift';
    public const ORDER_REPORT = 'order_report';

    public static $list
        = [
            self::ORDER => 'Order',
            self::ORDER_ATTACHMENT => 'Order attachment',
            self::ORDER_VISIT => 'Order visit',
            self::VISIT => 'Visit',
            self::TICKET => 'Ticket',
            self::OUT_OF_ORDER => 'Out of order',
            self::CAR_CONTROL => 'Car control',
            self::INVOICE => 'Invoice',
            self::ORDER_CANCEL => 'Order cancel',
            self::EMPLOYEE_RESIDENCE_PERMIT => 'Employee residence permit',
            self::EMPLOYEE_ID_DOC => 'Employee id doc',
            self::EMPLOYEE_ATTACHMENT => 'Employee attachment',
            self::SUPPLIER_CONTRACT => 'Supplier contract',
            self::SUPPLIER_PRICE_LIST => 'Supplier price list',
            self::SUPPLIER_ATTACHMENT => 'Supplier attachment',
            self::SHIFT => 'Shift',
            self::ORDER_REPORT => 'Order report',
        ];

    public static function listData(): array
    {
        $result = [];
        foreach (static::$list as $index => $item) {
            $result[$index] = __($item);
        }

        return $result;
    }

    public static function getLabel($value)
    {
        if (!isset(self::$list[$value])) {
            return '';
        }

        return __(self::$list[$value]);
    }
}
