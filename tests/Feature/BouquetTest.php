<?php

use App\Models\Bouquet;
use App\Models\FlowerBouquet;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(LazilyRefreshDatabase::class);

test('associates a bouquet with its wrap and selected flowers', function () {
    $flowerId = DB::table('flowers')->insertGetId([
        'name' => 'Rose',
        'meaning' => 'Love',
        'image_path' => 'flowers/rose.jpg',
    ]);

    $wrapId = DB::table('wraps')->insertGetId([
        'name' => 'Kraft paper',
        'image_path' => 'wraps/kraft-paper.jpg',
    ]);

    $bouquetId = DB::table('bouquets')->insertGetId([
        'wrap_id' => $wrapId,
        'session_id' => 'browser-session-id',
    ]);

    $flowerBouquetId = DB::table('flower_bouquets')->insertGetId([
        'flower_id' => $flowerId,
        'bouquet_id' => $bouquetId,
    ]);

    $bouquet = Bouquet::query()->findOrFail($bouquetId);
    $flowerBouquet = FlowerBouquet::query()->findOrFail($flowerBouquetId);

    expect($bouquet->session_id)->toBe('browser-session-id');
    expect($bouquet->wrap->getKey())->toBe($wrapId);
    expect($bouquet->flowers->modelKeys())->toBe([$flowerId]);
    expect($flowerBouquet->bouquet->getKey())->toBe($bouquetId);
});
