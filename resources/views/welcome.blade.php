<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    @include('partials.head', ['title' => 'Plan your meals, simplify your shopping'])
</head>
<body class="theme-cobalt antialiased bg-white dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100">
    <header class="sticky top-0 z-10 bg-cobalt-800 border-b border-white/10 text-white">
        <div class="max-w-6xl mx-auto px-6 h-18 flex items-center gap-10">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-xl font-bold">
                <x-app-logo-icon class="size-8 fill-current" />
                {{ config('app.name') }}
            </a>
            <nav class="hidden md:flex gap-7 text-sm font-medium text-white/75">
                <a href="#how-it-works" class="hover:text-white">How It Works</a>
                <a href="#features" class="hover:text-white">Features</a>
            </nav>
            <div class="ms-auto flex items-center gap-5">
                <a href="{{ route('login') }}" class="text-sm font-semibold">Log In</a>
                <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2.5 text-sm font-semibold text-cobalt-800 bg-white rounded-lg hover:bg-zinc-100 transition-colors">
                    Get Started
                </a>
            </div>
        </div>
    </header>

    <section class="relative overflow-hidden bg-linear-to-b from-cobalt-800 via-cobalt-700 via-55% to-cobalt-900 text-white py-20 lg:pb-24">
        <div class="absolute inset-0 bg-radial-[ellipse_60%_80%_at_78%_40%] from-cobalt-400 to-transparent to-70%"></div>
        <div class="hidden lg:block absolute inset-y-0 left-[53.5%] w-[3px] bg-linear-to-b from-transparent via-cobalt-200/50 to-transparent shadow-[0_0_24px_6px] shadow-cobalt-200/25"></div>

        <div class="relative max-w-6xl mx-auto px-6 grid lg:grid-cols-[580px_1fr] gap-10 items-center">
            <div>
                <h1 class="text-5xl lg:text-[52px] lg:leading-[58px] font-bold tracking-tight mb-5 bg-linear-to-r from-white to-cobalt-200 bg-clip-text text-transparent">
                    Plan your meals,<br>simplify your shopping
                </h1>
                <p class="text-lg leading-[30px] text-white/75 mb-9 max-w-[480px]">
                    YesChef helps you organize recipes, plan your weekly meals, and generate smart grocery lists—all in one place.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 sm:items-center">
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 text-lg font-semibold text-cobalt-800 bg-white rounded-lg hover:bg-zinc-100 transition-colors shadow-lg hover:shadow-xl">
                        Get Started
                        <flux:icon.arrow-right variant="mini" />
                    </a>
                    <a href="#how-it-works" class="inline-flex items-center justify-center px-7 py-3.5 text-lg font-semibold border-2 border-white/35 rounded-lg hover:border-white/60 transition-colors">
                        See How It Works
                    </a>
                </div>
            </div>

            <div class="hidden lg:block relative h-[440px] text-zinc-900 dark:text-zinc-100" aria-hidden="true">
                <div class="absolute left-0 top-0 w-[470px] p-5 rounded-xl bg-zinc-100 dark:bg-zinc-800 ring-1 ring-white/15 shadow-2xl">
                    <div class="flex justify-between items-baseline mb-3.5">
                        <span class="font-semibold">This Week</span>
                        <span class="text-xs font-medium text-zinc-600 dark:text-zinc-400">Oct 21 – Oct 27</span>
                    </div>
                    <div class="flex flex-col gap-2">
                        @foreach ([
                            ['Mon', 21, 'Lemon Garlic Chicken Thighs', 'Dinner · 4 servings', 'Imported', 'blue'],
                            ['Tue', 22, 'Sheet Pan Gnocchi with Peppers', 'Dinner · 4 servings', 'Vegetarian', 'sky'],
                            ['Wed', 23, 'Overnight Oats with Berries', 'Breakfast · 2 servings', 'Make Ahead', 'amber'],
                            ['Thu', 24, 'Thai Red Curry with Shrimp', 'Dinner · 4 servings', 'Family Favorite', 'indigo'],
                        ] as [$day, $date, $meal, $detail, $tag, $color])
                            <div class="grid grid-cols-[52px_1fr] gap-3 items-center px-3 py-2.5 bg-white dark:bg-zinc-900 rounded-lg shadow">
                                <div class="text-xs font-medium text-zinc-600 dark:text-zinc-400">
                                    {{ $day }}
                                    <span class="block text-lg/6 font-semibold text-zinc-900 dark:text-zinc-100">{{ $date }}</span>
                                </div>
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="flex-1 min-w-0">
                                        <div class="text-sm font-semibold truncate">{{ $meal }}</div>
                                        <div class="text-xs text-zinc-600 dark:text-zinc-400">{{ $detail }}</div>
                                    </div>
                                    <flux:badge size="sm" :color="$color">{{ $tag }}</flux:badge>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="absolute right-0 bottom-0 w-62 p-4.5 bg-white dark:bg-zinc-900 dark:ring-1 dark:ring-zinc-700 rounded-xl shadow-2xl">
                    <div class="flex justify-between items-center mb-1">
                        <span class="font-semibold">Grocery List</span>
                        <flux:badge size="sm" color="sky">Shared</flux:badge>
                    </div>
                    <div class="text-xs text-zinc-600 dark:text-zinc-400 mb-3">5/12 items · from this week's plan</div>
                    <div class="h-1 rounded-full bg-zinc-200 dark:bg-zinc-700 mb-3 overflow-hidden">
                        <div class="h-full w-[42%] bg-cobalt-500"></div>
                    </div>
                    @foreach ([
                        'Produce' => [['Lemons', '3', true], ['Red bell peppers', '2', false], ['Fresh basil', '1 bunch', false]],
                        'Meat & Seafood' => [['Chicken thighs', '2 lb', true], ['Shrimp, peeled', '1 lb', false]],
                    ] as $category => $items)
                        <div class="mt-2.5 mb-1.5 text-[11px] font-semibold uppercase tracking-wider text-zinc-400">{{ $category }}</div>
                        @foreach ($items as [$item, $quantity, $isChecked])
                            <div @class(['flex items-center gap-2.5 py-1 text-sm', 'text-zinc-400 line-through' => $isChecked])>
                                <span @class([
                                    'size-4 shrink-0 grid place-items-center rounded border-[1.5px]',
                                    'bg-cobalt-500 border-cobalt-500 text-white' => $isChecked,
                                    'border-zinc-300 dark:border-zinc-600' => ! $isChecked,
                                ])>
                                    @if ($isChecked)
                                        <flux:icon.check variant="micro" class="size-3" />
                                    @endif
                                </span>
                                {{ $item }}
                                <span class="ms-auto text-xs text-zinc-400">{{ $quantity }}</span>
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section id="how-it-works" class="py-24 bg-zinc-100 dark:bg-zinc-800/50 scroll-mt-18">
        <div class="max-w-6xl mx-auto px-6">
            <div class="max-w-3xl mx-auto mb-14 text-center">
                <p class="mb-3 text-sm font-semibold uppercase tracking-wider text-cobalt-500 dark:text-cobalt-200">How It Works</p>
                <h2 class="mb-4 text-3xl md:text-4xl font-bold tracking-tight">From recipe to shopping cart in three steps</h2>
                <p class="max-w-150 mx-auto text-lg text-zinc-600 dark:text-zinc-400">
                    Your recipes feed your meal plan, and your meal plan builds your grocery list. No retyping, no forgotten ingredients.
                </p>
            </div>

            <div class="relative grid md:grid-cols-3 gap-8">
                @foreach (['left-[calc((100%-4rem)/3)]', 'left-[calc((100%-4rem)*2/3+2rem)]'] as $position)
                    <div class="hidden md:grid absolute top-14 z-10 size-8 place-items-center rounded-full bg-white dark:bg-zinc-900 ring-1 ring-zinc-200 dark:ring-zinc-700 text-zinc-600 dark:text-zinc-400 {{ $position }}">
                        <flux:icon.arrow-right variant="micro" />
                    </div>
                @endforeach

                @php
                    $steps = [
                        ['book-open', 'bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400', 'Save Your Recipes', 'Import from any URL or write your own. Ingredients come in with precise measurements, ready to scale.'],
                        ['calendar', 'bg-sky-100 text-sky-700 dark:bg-sky-900/30 dark:text-sky-400', 'Plan Your Week', 'Drop recipes onto days and meals. Adjust servings per meal and add notes for the variations you like.'],
                        ['shopping-bag', 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400', 'Shop From One List', 'Your grocery list builds itself from the plan, grouped by category, so you check items off aisle by aisle.'],
                    ];
                @endphp

                @foreach ($steps as [$icon, $tile, $title, $body])
                    <div class="flex flex-col p-8 bg-white dark:bg-zinc-900 rounded-xl shadow-sm">
                        <div class="flex items-center justify-between mb-6">
                            <div class="size-12 grid place-items-center rounded-lg {{ $tile }}">
                                <flux:icon :name="$icon" />
                            </div>
                            <span class="text-sm font-semibold text-zinc-400">Step {{ $loop->iteration }}</span>
                        </div>
                        <h3 class="mb-2 text-xl font-semibold">{{ $title }}</h3>
                        <p class="mb-6 text-zinc-600 dark:text-zinc-400">{{ $body }}</p>

                        <div class="mt-auto h-33 p-3.5 flex flex-col justify-center rounded-lg bg-zinc-100 dark:bg-zinc-800 text-sm">
                            @switch($loop->iteration)
                                @case(1)
                                    <div class="flex items-center gap-2 h-9 px-2.5 mb-2.5 rounded-lg bg-white dark:bg-zinc-900 ring-1 ring-zinc-200 dark:ring-zinc-700 text-zinc-600 dark:text-zinc-400">
                                        <flux:icon.link variant="micro" class="size-3.5 shrink-0" />
                                        <span class="truncate">seriouseats.com/lemon-garlic-chicken</span>
                                    </div>
                                    @foreach (['Chicken thighs' => '2 lb', 'Lemons' => '3', 'Garlic cloves' => '6'] as $ingredient => $amount)
                                        <div class="flex justify-between py-1"><span>{{ $ingredient }}</span><span class="text-zinc-600 dark:text-zinc-400">{{ $amount }}</span></div>
                                    @endforeach
                                    @break
                                @case(2)
                                    <div class="grid grid-cols-7 gap-1">
                                        @foreach (['Mon' => true, 'Tue' => true, 'Wed' => true, 'Thu' => true, 'Fri' => false, 'Sat' => true, 'Sun' => false] as $day => $isPlanned)
                                            <div @class([
                                                'h-11 p-1 rounded-md text-center text-xs',
                                                'bg-blue-100 text-blue-800 font-semibold dark:bg-blue-900/30 dark:text-blue-300' => $isPlanned,
                                                'bg-white text-zinc-400 ring-1 ring-zinc-200 dark:bg-zinc-900 dark:ring-zinc-700' => ! $isPlanned,
                                            ])>{{ $day }}</div>
                                        @endforeach
                                    </div>
                                    <div class="flex justify-between pt-2.5"><span>5 meals planned</span><span class="text-zinc-600 dark:text-zinc-400">18 servings</span></div>
                                    @break
                                @default
                                    @foreach (['Produce' => 6, 'Meat & Seafood' => 3, 'Pantry' => 3] as $category => $count)
                                        <div class="flex justify-between py-1"><span>{{ $category }}</span><span class="text-zinc-600 dark:text-zinc-400">{{ $count }} items</span></div>
                                    @endforeach
                            @endswitch
                        </div>
                    </div>
                @endforeach
            </div>

            <div id="features" class="mt-14 pt-10 border-t border-zinc-200 dark:border-zinc-700 grid sm:grid-cols-2 lg:grid-cols-4 gap-8 scroll-mt-18">
                @foreach ([
                    ['share', 'bg-amber-100 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400', 'Share With Family', "Send your list as a link to whoever's shopping."],
                    ['document-arrow-down', 'bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400', 'Export as PDF', 'Print a tidy list or plan for the fridge door.'],
                    ['scale', 'bg-sky-100 text-sky-700 dark:bg-sky-900/30 dark:text-sky-400', 'Scale Any Recipe', 'Change servings and every measurement adjusts.'],
                    ['sparkles', 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400', 'Smart Autocomplete', 'Add extras to your list in a few keystrokes.'],
                ] as [$icon, $tile, $title, $body])
                    <div class="flex gap-3.5 items-start">
                        <div class="size-9 shrink-0 grid place-items-center rounded-lg {{ $tile }}">
                            <flux:icon :name="$icon" variant="mini" />
                        </div>
                        <div>
                            <h3 class="mb-1 font-semibold">{{ $title }}</h3>
                            <p class="text-sm leading-6 text-zinc-600 dark:text-zinc-400">{{ $body }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-24">
        <div class="max-w-6xl mx-auto px-6">
            <div class="p-10 md:p-16 flex flex-col md:flex-row md:items-center justify-between gap-10 rounded-xl bg-cobalt-500 text-white">
                <div>
                    <h2 class="mb-3 text-3xl md:text-4xl font-bold tracking-tight">Plan next week in ten minutes</h2>
                    <p class="text-lg text-white/70">Start with one recipe. YesChef handles the plan and the list.</p>
                </div>
                <a href="{{ route('register') }}" class="inline-flex shrink-0 items-center justify-center gap-2 px-7 py-3.5 text-lg font-semibold text-cobalt-500 bg-white rounded-lg hover:bg-zinc-100 transition-colors">
                    Get Started
                    <flux:icon.arrow-right variant="mini" />
                </a>
            </div>
        </div>
    </section>

    <footer class="pt-14 pb-10 border-t border-zinc-200 dark:border-zinc-700">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid grid-cols-2 md:grid-cols-[2fr_1fr_1fr_1fr] gap-8 pb-10">
                <div class="col-span-2 md:col-span-1">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xl font-bold">
                        <x-app-logo-icon class="size-8 fill-current" />
                        {{ config('app.name') }}
                    </a>
                    <p class="mt-3 max-w-75 text-zinc-600 dark:text-zinc-400">Recipes, meal plans and grocery lists, all in one place.</p>
                </div>
                @foreach ([
                    'Product' => ['How It Works' => '#how-it-works', 'Features' => '#features'],
                    'Account' => ['Get Started' => route('register'), 'Log In' => route('login')],
                ] as $heading => $links)
                    <div class="text-sm">
                        <h3 class="mb-3.5 font-semibold">{{ $heading }}</h3>
                        <ul class="flex flex-col gap-2.5 text-zinc-600 dark:text-zinc-400">
                            @foreach ($links as $label => $href)
                                <li><a href="{{ $href }}" class="hover:text-zinc-900 dark:hover:text-white">{{ $label }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
            <div class="flex justify-between pt-6 border-t border-zinc-200 dark:border-zinc-700 text-sm text-zinc-600 dark:text-zinc-400">
                <span>&copy; {{ date('Y') }} YesChef. All rights reserved.</span>
                <span>Made for home cooks</span>
            </div>
        </div>
    </footer>

    @fluxScripts
</body>
</html>
