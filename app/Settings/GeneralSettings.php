<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    public string $web_name_ar;
    public string $web_name_en;
    public string $home_desc_ar;
    public string $home_desc_en;
    public string $home_image;
    public string $who_we_ar;
    public string $who_we_en;
    public string $mission_ar;
    public string $mission_en;
    public string $vision_ar;
    public string $vision_en;
    public string $value_ar;
    public string $value_en;
    public string $ceo_ar;
    public string $ceo_en;
    public string $product_ar;
    public string $product_en;
    public string $support_ar;
    public string $support_en;
    public string $address;
    public  string| array $location;
    public string $commission;

    public static function group(): string
    {

        return 'general';
    }
}
