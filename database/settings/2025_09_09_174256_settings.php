<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.web_name_ar', '');

        $this->migrator->add('general.web_name_en', '');

        $this->migrator->add('general.who_we_ar', '');

        $this->migrator->add('general.who_we_en', '');

        $this->migrator->add('general.home_desc_ar', '');

        $this->migrator->add('general.home_desc_en', '');

        $this->migrator->add('general.home_image', '');

        $this->migrator->add('general.mission_ar', '');

        $this->migrator->add('general.mission_en', '');

        $this->migrator->add('general.vision_ar', '');

        $this->migrator->add('general.vision_en', '');

        $this->migrator->add('general.value_ar', '');

        $this->migrator->add('general.value_en', '');

        $this->migrator->add('general.ceo_en', '');

        $this->migrator->add('general.ceo_ar', '');

        $this->migrator->add('general.product_ar', '');

        $this->migrator->add('general.product_en', '');

        $this->migrator->add('general.support_ar', '');

        $this->migrator->add('general.support_en', '');

        $this->migrator->add('general.address', '');

        $this->migrator->add('general.location', '');

        $this->migrator->add('general.commission', '');
    }
};
