<?php

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(LazilyRefreshDatabase::class);

test('stores a valid wrap and redirects to the bouquet page', function () {
    $flowerIds = [
        DB::table('flowers')->insertGetId([
            'name' => 'Rose',
            'meaning' => 'Love',
            'image_path' => 'flowers/rose.jpg',
        ]),
        DB::table('flowers')->insertGetId([
            'name' => 'Tulip',
            'meaning' => 'Care',
            'image_path' => 'flowers/tulip.jpg',
        ]),
    ];

    $wrapId = DB::table('wraps')->insertGetId([
        'name' => 'Kraft paper',
        'image_path' => 'wraps/kraft-paper.jpg',
    ]);

    $response = $this->withSession(['selectedFlowers' => $flowerIds])
        ->post(route('wrap.store'), ['wrap_id' => $wrapId]);

    $response->assertRedirect(route('FinalStore'));
    $this->assertDatabaseHas('bouquets', ['wrap_id' => $wrapId]);

    $bouquet = DB::table('bouquets')->where('wrap_id', $wrapId)->first();

    expect($bouquet->session_id)->not->toBeEmpty();
    expect($bouquet->share_token)->not->toBeEmpty();

    foreach ($flowerIds as $flowerId) {
        $this->assertDatabaseHas('flower_bouquets', [
            'bouquet_id' => $bouquet->id,
            'flower_id' => $flowerId,
        ]);
    }
});

test('displays the current session bouquet with its wrap and selected flowers', function () {
    $flowerId = DB::table('flowers')->insertGetId([
        'name' => 'Rose',
        'meaning' => 'Love',
        'image_path' => 'flowers/rose.jpg',
    ]);

    $wrapId = DB::table('wraps')->insertGetId([
        'name' => 'Kraft paper',
        'image_path' => 'wraps/kraft-paper.jpg',
    ]);

    $this->withSession([]);
    $sessionId = session()->getId();

    $bouquetId = DB::table('bouquets')->insertGetId([
        'wrap_id' => $wrapId,
        'session_id' => $sessionId,
        'share_token' => '550e8400-e29b-41d4-a716-446655440001',
    ]);

    DB::table('flower_bouquets')->insert([
        'flower_id' => $flowerId,
        'bouquet_id' => $bouquetId,
    ]);

    $response = $this->withCookie(config('session.cookie'), $sessionId)
        ->get(route('FinalStore'));

    $response->assertOk()
        ->assertSee('Your bouquet')
        ->assertSee('Rose')
        ->assertSee('Kraft paper');
});

test('allows recipients to view a bouquet through its share link', function () {
    $flowerId = DB::table('flowers')->insertGetId([
        'name' => 'Rose',
        'meaning' => 'Love',
        'image_path' => 'flowers/rose.jpg',
    ]);

    $wrapId = DB::table('wraps')->insertGetId([
        'name' => 'Kraft paper',
        'image_path' => 'wraps/kraft-paper.jpg',
    ]);

    $shareToken = '550e8400-e29b-41d4-a716-446655440000';
    $bouquetId = DB::table('bouquets')->insertGetId([
        'wrap_id' => $wrapId,
        'session_id' => 'original-session',
        'share_token' => $shareToken,
    ]);

    DB::table('flower_bouquets')->insert([
        'flower_id' => $flowerId,
        'bouquet_id' => $bouquetId,
    ]);

    $response = $this->get(route('bouquet.share', $shareToken));

    $response->assertOk()
        ->assertSee('Your bouquet')
        ->assertSee('Rose')
        ->assertSee('Kraft paper')
        ->assertSee(route('bouquet.share', $shareToken));
});

test('does not expose a bouquet for an unknown share token', function () {
    $this->get(route('bouquet.share', 'unknown-token'))
        ->assertNotFound();
});

test('rejects a missing wrap selection', function () {
    $response = $this->post(route('wrap.store'), []);

    $response->assertSessionHasErrors('wrap_id');
    $this->assertDatabaseCount('bouquets', 0);
});

test('rejects a wrap that does not exist', function () {
    $response = $this->post(route('wrap.store'), [
        'wrap_id' => 99999,
    ]);

    $response->assertSessionHasErrors('wrap_id');
    $this->assertDatabaseCount('bouquets', 0);
});

test('rejects saving a wrap when no flowers were selected', function () {
    $wrapId = DB::table('wraps')->insertGetId([
        'name' => 'Kraft paper',
        'image_path' => 'wraps/kraft-paper.jpg',
    ]);

    $response = $this->post(route('wrap.store'), [
        'wrap_id' => $wrapId,
    ]);

    $response->assertSessionHasErrors('flowers');
    $this->assertDatabaseCount('bouquets', 0);
});
