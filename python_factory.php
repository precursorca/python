<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Python_model::class, function (Faker\Generator $faker) {
    $pythons = [
        ['label' => 'python3', 'path' => '/usr/bin/python3', 'version' => '3.9.6', 'notes' => 'System Python'],
        ['label' => 'python3', 'path' => '/opt/homebrew/bin/python3', 'version' => '3.12.7', 'notes' => 'Homebrew Python'],
        ['label' => 'python3.11', 'path' => '/opt/homebrew/bin/python3.11', 'version' => '3.11.10', 'notes' => 'Homebrew Python 3.11'],
        ['label' => 'munkireport-python3', 'path' => '/usr/local/munkireport/munkireport-python3', 'version' => '3.12.4', 'notes' => 'MunkiReport Python'],
        ['label' => 'python', 'path' => '/usr/bin/python', 'version' => '2.7.18', 'notes' => 'Legacy system Python'],
    ];
    $p = $faker->randomElement($pythons);

    return [
        'label' => $p['label'],
        'path' => $p['path'],
        'version' => $p['version'],
        'notes' => $p['notes'],
    ];
});
