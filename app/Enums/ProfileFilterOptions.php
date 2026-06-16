<?php

namespace App\Enums;

enum ProfileFilterOptions: string
{
    case DEFAULT_PER_ROW = '4';     // cards per row
    case DEFAULT_PER_PAGE = '8';    // total cards in page 
    case PER_PAGE_MAX = '20';       // max total cards in page (used to generate the perPage option)
    case AGE_RANGE_MIN = '18';      // min age option (slider)
    case AGE_RANGE_MAX = '100';     // max age option (slider)
    case DEFAULT_AGE_MIN = '21';    // defaultl min age 
    case DEFAULT_AGE_MAX = '55';    // default max age 

    public static function allRaw()
    {
        return collect(self::cases())->pluck('value', 'name')->toArray();
    }

    public static function all()
    {
        $options = [
            'ageRange' => self::ageRange(),
            'defaultAgeMin' => self::defaultAgeMin(),
            'defaultAgeMax' => self::defaultAgeMax(),
            'defaultPerPage' => self::perPage(),
            'perPageOptions' => self::perPageOptions(),
        ];

        return $options;
    }

    public static function perPageOptions()
    {
        $options = [];
        $limit = self::perPageMax();
        $increment = self::perRow();

        // [4, 8, 12, 16, 20]
        for ($i = $increment; $i <= $limit; $i += $increment) {
            $options[] = (string) $i;
        }

        return $options;
    }

    public static function perRow()
    {
        return self::DEFAULT_PER_ROW->value;
    }

    public static function perPage()
    {
        return self::DEFAULT_PER_PAGE->value;
    }

    public static function perPageMax()
    {
        return self::PER_PAGE_MAX->value;
    }

    public static function ageRange()
    {
        return [self::minAgeRange(), self::maxAgeRange()];
    }

    public static function minAgeRange()
    {
        return self::AGE_RANGE_MIN->value;
    }

    public static function maxAgeRange()
    {
        return self::AGE_RANGE_MAX->value;
    }

    public static function defaultAgeMin()
    {
        return self::DEFAULT_AGE_MIN->value;
    }

    public static function defaultAgeMax()
    {
        return self::DEFAULT_AGE_MAX->value;
    }
}
