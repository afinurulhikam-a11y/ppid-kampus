<?php

namespace Tests\Feature;

use Tests\TestCase;

class TerjemahanTest extends TestCase
{
    public function test_label_menu_ikut_bahasa_yang_dipilih(): void
    {
        $this->get('/ar')->assertSee('تتبع الطلب', false);
        $this->get('/zh')->assertSee('满意度调查', false);
        $this->get('/en')->assertSee('Satisfaction Survey', false);
        $this->get('/id')->assertSee('Lacak Permohonan', false);
    }

    public function test_semua_bahasa_punya_kunci_yang_sama(): void
    {
        $flat = function (array $arr, string $prefix = '') use (&$flat): array {
            $keys = [];

            foreach ($arr as $key => $value) {
                $full = $prefix ? $prefix.'.'.$key : $key;
                $keys = is_array($value)
                    ? array_merge($keys, $flat($value, $full))
                    : array_merge($keys, [$full]);
            }

            return $keys;
        };

        $acuan = $flat(require lang_path('id/messages.php'));

        foreach (['en', 'zh', 'ar'] as $locale) {
            $keys = $flat(require lang_path($locale.'/messages.php'));

            $this->assertSame([], array_values(array_diff($acuan, $keys)), "Kunci hilang di lang/{$locale}");
            $this->assertSame([], array_values(array_diff($keys, $acuan)), "Kunci berlebih di lang/{$locale}");
        }
    }
}
