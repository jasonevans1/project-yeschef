<?php

declare(strict_types=1);

use App\Models\User;

it('shows the landing page header with log in and get started links', function () {
    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('href="'.route('login').'"', false)
        ->assertSee('href="'.route('register').'"', false)
        ->assertSeeInOrder(['How It Works', 'Features', 'Log In', 'Get Started']);
});

it('shows the hero with a preview of the weekly plan and grocery list', function () {
    $this->get(route('home'))
        ->assertSeeInOrder([
            'Plan your meals,',
            'simplify your shopping',
            'This Week',
            'Lemon Garlic Chicken Thighs',
            'Grocery List',
            '5/12 items',
        ]);
});

it('walks through the three steps and the smaller features', function () {
    $this->get(route('home'))
        ->assertSee('id="how-it-works"', false)
        ->assertSee('id="features"', false)
        ->assertSeeInOrder([
            'From recipe to shopping cart in three steps',
            'Save Your Recipes',
            'Plan Your Week',
            'Shop From One List',
            'Share With Family',
            'Export as PDF',
            'Scale Any Recipe',
            'Smart Autocomplete',
        ]);
});

it('ends with a closing call to action and a footer', function () {
    $this->get(route('home'))
        ->assertSeeInOrder([
            'Plan next week in ten minutes',
            'Recipes, meal plans and grocery lists, all in one place.',
            '© '.date('Y').' YesChef. All rights reserved.',
            'Made for home cooks',
        ]);
});

it('does not show the import pill or the free-to-start note in the hero', function () {
    $this->get(route('home'))
        ->assertDontSee('Import any recipe from a link')
        ->assertDontSee('Free to start. No credit card needed.');
});

it('redirects signed in users to the dashboard', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('home'))
        ->assertRedirect(route('dashboard'));
});

it('uses the cobalt palette instead of the app accent', function () {
    $this->get(route('home'))
        ->assertSee('theme-cobalt', false)
        ->assertSee('bg-cobalt-800', false)
        ->assertSee('bg-cobalt-500', false)
        ->assertDontSee('bg-accent', false);
});
