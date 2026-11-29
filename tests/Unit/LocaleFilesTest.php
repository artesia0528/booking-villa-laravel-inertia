<?php

test('UI translations have identical keys', function () {
    $id = json_decode(file_get_contents(__DIR__.'/../../resources/js/locales/id.json'), true, 512, JSON_THROW_ON_ERROR);
    $en = json_decode(file_get_contents(__DIR__.'/../../resources/js/locales/en.json'), true, 512, JSON_THROW_ON_ERROR);

    $flatten = function (array $translations, string $prefix = '') use (&$flatten): array {
        $keys = [];

        foreach ($translations as $key => $value) {
            $path = $prefix === '' ? (string) $key : $prefix.'.'.$key;

            if (is_array($value)) {
                $keys = [...$keys, ...$flatten($value, $path)];
            } else {
                $keys[] = $path;
            }
        }

        return $keys;
    };

    $idKeys = $flatten($id);
    $enKeys = $flatten($en);

    expect(array_values(array_diff($idKeys, $enKeys)))->toBe([]);
    expect(array_values(array_diff($enKeys, $idKeys)))->toBe([]);
});

test('Laravel JSON translations have identical keys', function () {
    $id = json_decode(file_get_contents(__DIR__.'/../../lang/id.json'), true, 512, JSON_THROW_ON_ERROR);
    $en = json_decode(file_get_contents(__DIR__.'/../../lang/en.json'), true, 512, JSON_THROW_ON_ERROR);

    $idKeys = array_keys($id);
    $enKeys = array_keys($en);

    sort($idKeys);
    sort($enKeys);

    expect($idKeys)->toBe($enKeys);
});
