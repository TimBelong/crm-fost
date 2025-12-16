<?php

namespace App\Enums;

class VisitTypes extends BaseEnum
{
    public const ALL = 'all';
    public const REGULAR = 'regular';
    public const CUMULATIVE = 'cumulative';
    public const ACCIDENT = 'accident';
    public const CLEANING_FREEZERS = 'cleaning_freezers';
    public const MOP_CLEANING = 'mop_cleaning';
    public const MOVED = 'moved';
    public const PRESTAVBY_MALE_AKCE = 'prestavby_male_akce';
    public const PENNY_HOTLINE = 'penny_hotline';
    public const PENNY_PRESTAVBY = 'penny_prestavby';
    public const LIDL_GU = 'lidl_gu';
    public const MALE_ZAKAZKY = 'male_zakazky';
    public const VOZOVY_PARK = 'vozovy_park';
    public const RETAIL_REZIE = 'retail_rezie';
    public const CESKA_POSTA = 'ceska_posta';
    public const LIDL_UKLID_STRECH = 'lidl_uklid_strech';
    public const CESTY_AG = 'cesty_ag';
    public const KAUFLAND = 'kaufland';
    public const GLOBUS_MONTAZNI = 'globus_montazni';
    public const RETAIL_120 = 'retail_120';
    public const RETAIL_130 = 'retail_130';
    public const RETAIL_140 = 'retail_140';
    public const GLOBUS_VYBALOVANI = 'globus_vybalovani';
    public const PENNY_LETNI_UDRZBA = 'penny_letni_udrzba';
    public const ARK_MOVE = 'ark_move';
    public const RETAIL_150 = 'retail_150';
    public const HOSPITALITY_REZIE = 'hospitality_rezie';
    public const LIDL_SEMILY = 'lidl_semily';
    public const REZIE_STAVBA = 'rezie_stavba';
    public const STAVBA_AUTA = 'stavba_auta';
    public const VILLA_BREVNOV = 'villa_brevnov';
    public const LIDL_OLBRACHTOVA = 'lidl_olbrachtova';
    public const REZIE_AUTA = 'rezie_auta';
    public const REINOLD = 'reinold';
    public const PLASTKO = 'plastko';

    public static $list = [
        self::REGULAR => 'Regular (LIDL - Hotline)',
        self::CUMULATIVE => 'Cumulative (LIDL Hotline)',
        self::MOP_CLEANING => 'Mop Cleaning (LIDL - MOPRO, TKH/TKZ)',
        self::CLEANING_FREEZERS => 'Cleaning Freezers (LIDL - HMG GÚ)',
        self::PRESTAVBY_MALE_AKCE => 'Prestavby, malé akce',
        self::PENNY_HOTLINE => 'Penny Market s.r.o. - Hotline',
        self::PENNY_PRESTAVBY => 'Penny Market - velké přestavby',
        self::LIDL_GU => 'LIDL - GÚ',
        self::MALE_ZAKAZKY => 'Malé zakázky',
        self::VOZOVY_PARK => 'Vozový park',
        self::RETAIL_REZIE => 'Retail režie',
        self::CESKA_POSTA => 'Česká Pošta',
        self::LIDL_UKLID_STRECH => 'LIDL - úklid střech od sněhu',
        self::CESTY_AG => 'Cesty AG',
        self::KAUFLAND => 'Kaufland',
        self::GLOBUS_MONTAZNI => 'Globus - montážní práce',
        self::RETAIL_120 => 'Retail 120',
        self::RETAIL_130 => 'Retail 130',
        self::RETAIL_140 => 'Retail 140',
        self::GLOBUS_VYBALOVANI => 'Globus - vybalování zboží',
        self::PENNY_LETNI_UDRZBA => 'Penny Market s.r.o letní údržba',
        self::ARK_MOVE => 'ARK move - úklid vlakových jednotek',
        self::RETAIL_150 => 'Retail 150',
        self::HOSPITALITY_REZIE => 'Hospitality režie',
        self::LIDL_SEMILY => 'Lidl Semily - Rekonstrukce',
        self::REZIE_STAVBA => 'Režie stavba',
        self::STAVBA_AUTA => 'Stavba auta',
        self::VILLA_BREVNOV => 'Villa Břevnov',
        self::LIDL_OLBRACHTOVA => 'Lidl Olbrachtova',
        self::REZIE_AUTA => 'režie - auta',
        self::REINOLD => 'Reinold',
        self::PLASTKO => 'Plastko',
        self::ACCIDENT => 'Accident (LIDL - Hotline)',
    ];

    public static function typeByOrder(string $orderType): ?string
    {
        return match ($orderType) {
            OrderTypes::CUMULATIVE => self::CUMULATIVE,
            OrderTypes::ACCIDENT => self::ACCIDENT,
            OrderTypes::CLEANING_FREEZERS => self::CLEANING_FREEZERS,
            OrderTypes::MOP_CLEANING => self::MOP_CLEANING,
            OrderTypes::REGULAR => self::REGULAR,
            default => null,
        };
    }

    public static function listData(): array
    {
        $result = [];
        foreach (static::$list as $index => $item) {
            $result[$index] = __($item);
        }

        return $result;
    }

    public static function selectListData(): array
    {
        $allowedTypes = [
            self::ALL,
            self::REGULAR,
            self::CUMULATIVE,
            self::ACCIDENT,
            self::CLEANING_FREEZERS,
            self::MOP_CLEANING,
            self::MOVED,
        ];

        $result = [];
        foreach ($allowedTypes as $type) {
            if (isset(static::$list[$type])) {
                $result[$type] = __(static::$list[$type]);
            }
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