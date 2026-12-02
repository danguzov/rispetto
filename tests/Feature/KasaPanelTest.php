<?php

use App\Enums\KasaTicketStatus;
use App\Enums\ProductType;
use App\Livewire\Kasa\Board;
use App\Livewire\Kasa\Kitchen;
use App\Livewire\Kasa\Login;
use App\Models\Category;
use App\Models\Drink;
use App\Models\KasaTicket;
use App\Models\MenuItem;
use App\Models\User;
use App\Support\KasaMenu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('guest can open the kasa login and cannot open the board', function () {
    $this->get(route('kasa.login'))
        ->assertOk()
        ->assertSee('Prijava za')
        ->assertSee('noindex, nofollow')
        ->assertDontSee('Karta pića');

    $this->get(route('kasa.home'))
        ->assertRedirect(route('kasa.login'));
});

test('signed in staff skip the login and land on the board', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('kasa.login'))
        ->assertRedirect(route('kasa.home'));
});

test('staff can sign in from the kasa login', function () {
    $user = User::factory()->create();

    Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'password')
        ->call('login')
        ->assertRedirect(route('kasa.home'));

    $this->assertAuthenticatedAs($user);
});

test('kasa login rejects a wrong password', function () {
    $user = User::factory()->create();

    Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'pogresno')
        ->call('login')
        ->assertHasErrors(['email']);

    $this->assertGuest();
});

test('board lists active food and keeps hidden dishes and drinks out', function () {
    Cache::flush();

    $breakfast = Category::query()->create([
        'name' => 'Doručak',
        'slug' => 'dorucak',
        'type' => ProductType::Food,
        'sort_order' => 0,
        'is_active' => true,
    ]);

    MenuItem::query()->create([
        'category_id' => $breakfast->id,
        'name' => 'Rispetto 1',
        'description' => 'Jaja i kulen.',
        'price' => 660,
        'sort_order' => 0,
        'is_active' => true,
    ]);

    MenuItem::query()->create([
        'category_id' => $breakfast->id,
        'name' => 'Skriveni omlet',
        'price' => 500,
        'sort_order' => 1,
        'is_active' => false,
    ]);

    $pizza = Category::query()->create([
        'name' => 'Pizza',
        'slug' => 'pizza',
        'type' => ProductType::Food,
        'sort_order' => 1,
        'is_active' => true,
    ]);

    MenuItem::query()->create([
        'category_id' => $pizza->id,
        'name' => 'Margherita',
        'price' => null,
        'price_variants' => [
            ['label' => '25 cm', 'price' => 850],
            ['label' => '35 cm', 'price' => 1150],
        ],
        'sort_order' => 0,
        'is_active' => true,
    ]);

    $drinks = Category::query()->create([
        'name' => 'Vina',
        'slug' => 'vina',
        'type' => ProductType::Drink,
        'sort_order' => 0,
        'is_active' => true,
    ]);

    Drink::query()->create([
        'category_id' => $drinks->id,
        'name' => 'Čaša crnog',
        'price' => 400,
        'sort_order' => 0,
        'is_active' => true,
    ]);

    $catalog = KasaMenu::catalog();

    expect($catalog)->toHaveCount(3)
        ->and($catalog[0]['name'])->toBe('Doručak (do 13 h)')
        ->and($catalog[0]['items'])->toHaveCount(1)
        ->and($catalog[0]['items'][0]['name'])->toBe('Rispetto 1')
        ->and($catalog[1]['items'][0]['name'])->toBe('Margherita 25 cm')
        ->and($catalog[1]['items'][1]['price'])->toBe(1150)
        ->and($catalog[2]['name'])->toBe('Test')
        ->and($catalog[2]['items'][0]['name'])->toBe('Test jelo');

    $this->actingAs(User::factory()->create())
        ->get(route('kasa.home'))
        ->assertOk()
        ->assertSee('Šta ćemo')
        ->assertSee('Doručak (do 13 h)')
        ->assertSee('Margherita 25 cm')
        ->assertSee('Test jelo')
        ->assertSee('660')
        ->assertSee('Nova porudžbina')
        ->assertSee('Prosledi')
        ->assertDontSee('Štoperica kreće')
        ->assertDontSee('Jaja i kulen.')
        ->assertDontSee('Skriveni omlet')
        ->assertDontSee('Čaša crnog')
        ->assertSee('noindex, nofollow');

    $this->get(route('menu'))->assertDontSee('Test jelo');
});

test('waiter forwards an order and the kitchen starts the clock', function () {
    $waiter = User::factory()->create();
    $kitchen = User::factory()->kitchen()->create();

    $this->actingAs($kitchen)->get(route('kasa.home'))->assertRedirect(route('kasa.kitchen'));
    $this->actingAs($waiter)->get(route('kasa.kitchen'))->assertRedirect(route('kasa.home'));

    Livewire::actingAs($waiter)
        ->test(Board::class)
        ->call('sendOrder', [
            ['id' => 'kasa-test-jelo', 'qty' => 2],
        ]);

    $ticket = KasaTicket::query()->first();

    expect($ticket)->not->toBeNull()
        ->and($ticket->status)->toBe(KasaTicketStatus::Started)
        ->and($ticket->lines[0]['name'])->toBe('Test jelo')
        ->and($ticket->lines[0]['qty'])->toBe(2)
        ->and($ticket->lines[0]['price'])->toBe(450)
        ->and($ticket->started_at)->not->toBeNull();

    $this->actingAs($kitchen)
        ->get(route('kasa.kitchen'))
        ->assertOk()
        ->assertSee('Test jelo')
        ->assertSee('Završi')
        ->assertDontSee('Započni')
        ->assertSee('data-kasa-clock', false)
        ->assertSee('900');

    Livewire::actingAs($kitchen)->test(Kitchen::class)->call('finish', $ticket->id);

    $this->actingAs($kitchen)
        ->get(route('kasa.kitchen'))
        ->assertDontSee('Test jelo');
});

test('kitchen account signs in to the kitchen board', function () {
    $kitchen = User::factory()->kitchen()->create();

    Livewire::test(Login::class)
        ->set('email', $kitchen->email)
        ->set('password', 'password')
        ->call('login')
        ->assertRedirect(route('kasa.kitchen'));
});
