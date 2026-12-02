<div>
    <script>
        window.kasaBoard = function (menu) {
            return {
                menu: Array.isArray(menu) ? menu : [],
                screen: 'cats',
                catId: null,
                orders: [],
                activeId: null,
                now: Date.now(),
                tick: null,

                init() {
                    this.tick = setInterval(() => {
                        this.now = Date.now();
                    }, 250);
                },

                get cat() {
                    return this.menu.find((category) => category.id === this.catId) || null;
                },

                get crumb() {
                    if (this.screen === 'dishes' && this.cat) {
                        return this.cat.name;
                    }

                    return 'Kategorije';
                },

                get draftingNew() {
                    return this.orders.length > 0 && !this.activeOrder();
                },

                itemMap() {
                    const map = {};
                    this.menu.forEach((category) => {
                        category.items.forEach((item) => {
                            map[item.id] = item;
                        });
                    });
                    return map;
                },

                activeOrder() {
                    return this.orders.find((order) => order.id === this.activeId) || null;
                },

                qtyOf(id) {
                    const order = this.activeOrder();
                    return order ? (order.lines[id] || 0) : 0;
                },

                countIn(category) {
                    return category.items.reduce((sum, item) => sum + this.qtyOf(item.id), 0);
                },

                linesFor(order) {
                    const items = this.itemMap();

                    return Object.keys(order.lines).filter((id) => items[id]).map((id) => ({
                        id: id,
                        qty: order.lines[id],
                        name: items[id].name,
                        sum: order.lines[id] * items[id].price,
                    }));
                },

                orderSum(order) {
                    return this.linesFor(order).reduce((sum, line) => sum + line.sum, 0);
                },

                fmt(amount) {
                    return Number(amount).toLocaleString('sr-RS') + ' RSD';
                },

                elapsed(order) {
                    if (!order.startedAt) {
                        return '00:00';
                    }

                    const seconds = Math.floor(Math.max(0, this.now - order.startedAt) / 1000);

                    return this.pad(Math.floor(seconds / 60)) + ':' + this.pad(seconds % 60);
                },

                pad(value) {
                    return (value < 10 ? '0' : '') + value;
                },

                openCat(id) {
                    this.catId = id;
                    this.screen = 'dishes';
                },

                showCats() {
                    this.screen = 'cats';
                },

                freshOrder() {
                    const id = (window.crypto && crypto.randomUUID) ? crypto.randomUUID() : String(Date.now()) + Math.random();

                    return { id: id, lines: {}, startedAt: null };
                },

                change(id, delta) {
                    let order = this.activeOrder();

                    if (!order) {
                        order = this.freshOrder();
                        this.orders = [...this.orders, order];
                        this.activeId = order.id;
                    }

                    const lines = { ...order.lines };
                    const quantity = (lines[id] || 0) + delta;

                    if (quantity <= 0) {
                        delete lines[id];
                    } else {
                        lines[id] = quantity;
                    }

                    if (Object.keys(lines).length === 0) {
                        this.orders = this.orders.filter((entry) => entry.id !== order.id);
                        if (this.activeId === order.id) {
                            this.activeId = null;
                        }
                        return;
                    }

                    const startedAt = order.startedAt || Date.now();
                    this.orders = this.orders.map((entry) => entry.id === order.id ? { ...entry, lines: lines, startedAt: startedAt } : entry);
                },

                newOrder() {
                    if (!this.activeOrder()) {
                        return;
                    }

                    this.activeId = null;
                },

                selectOrder(id) {
                    this.activeId = id;
                },

                finish(id) {
                    this.orders = this.orders.filter((order) => order.id !== id);
                    if (this.activeId === id) {
                        this.activeId = this.orders.length ? this.orders[this.orders.length - 1].id : null;
                    }
                },

                destroy() {
                    if (this.tick) {
                        clearInterval(this.tick);
                        this.tick = null;
                    }
                },
            };
        };
    </script>

    <div
        wire:ignore
        x-data="kasaBoard(@js($menu))"
        x-cloak
        class="kasa-shell kasa-board flex min-h-dvh flex-col kasa-wide:h-dvh kasa-wide:overflow-hidden"
    >
        <div class="grid min-h-0 flex-1 grid-cols-1 gap-5 kasa-wide:grid-cols-[minmax(0,1fr)_24rem]">
            <div class="flex min-h-0 min-w-0 flex-col">
                <header class="mb-4 flex items-center justify-between gap-4">
                    <x-site.logo />
                    <div class="flex items-center gap-3">
                        <p class="text-base uppercase tracking-[0.12em] text-rispetto-muted" x-text="crumb"></p>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex min-h-12 w-fit items-center justify-center self-start rounded-full border border-rispetto-border px-5 text-base text-rispetto-muted focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rispetto-accent"
                            >
                                Odjava
                            </button>
                        </form>
                    </div>
                </header>

                <template x-if="screen === 'cats'">
                    <div class="flex min-h-0 flex-1 flex-col">
                        <h1 class="mb-4 font-display text-4xl font-medium leading-tight">
                            Šta ćemo <em class="italic text-rispetto-accent">poručiti</em>?
                        </h1>
                        <div class="min-h-0 flex-1 overflow-y-auto pb-6">
                            <p x-show="menu.length === 0" class="max-w-xl text-base leading-relaxed text-rispetto-muted">
                                Nema aktivnih jela u jelovniku.
                            </p>
                            <div x-show="menu.length" class="grid grid-cols-3 gap-4">
                                <template x-for="category in menu" :key="category.id">
                                    <button
                                        type="button"
                                        class="relative flex min-h-24 items-center justify-center rounded-full border border-rispetto-border bg-rispetto-elevated px-5 py-4 text-center font-sans text-lg font-semibold leading-snug focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rispetto-accent motion-safe:active:scale-95 motion-safe:active:border-rispetto-accent"
                                        @click="openCat(category.id)"
                                    >
                                        <span x-text="category.name"></span>
                                        <span
                                            x-show="countIn(category) > 0"
                                            x-cloak
                                            class="absolute end-3 top-1.5 flex h-8 min-w-8 items-center justify-center rounded-full bg-rispetto-accent px-2 text-base font-semibold text-rispetto-on-accent"
                                            x-text="countIn(category)"
                                        ></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>

                <template x-if="screen === 'dishes' && cat">
                    <div class="flex min-h-0 flex-1 flex-col">
                        <div class="mb-4 flex flex-wrap items-center gap-4">
                            <button
                                type="button"
                                class="inline-flex min-h-12 w-fit items-center justify-center rounded-full border border-rispetto-border px-5 text-base text-rispetto-muted focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rispetto-accent"
                                @click="showCats()"
                            >
                                ← Kategorije
                            </button>
                            <h1 class="font-sans text-3xl font-semibold leading-tight" x-text="cat.name"></h1>
                        </div>
                        <div class="min-h-0 flex-1 overflow-y-auto pb-6">
                            <p x-show="cat.items.length === 0" class="max-w-xl text-base leading-relaxed text-rispetto-muted">
                                U ovoj kategoriji još nema unetih jela.
                            </p>
                            <div x-show="cat.items.length" class="grid grid-cols-3 gap-4">
                                <template x-for="dish in cat.items" :key="dish.id">
                                    <article
                                        class="flex flex-col gap-3 rounded-[2rem] border bg-rispetto-elevated px-5 py-5"
                                        :class="qtyOf(dish.id) ? 'border-rispetto-accent' : 'border-rispetto-border'"
                                    >
                                        <h2 class="font-sans text-xl font-semibold leading-snug" x-text="dish.name"></h2>
                                        <p class="text-base leading-relaxed text-rispetto-muted" x-show="dish.desc" x-text="dish.desc"></p>
                                        <div class="mt-auto flex flex-wrap items-center justify-between gap-3 pt-1">
                                            <span class="text-base font-medium tabular-nums text-rispetto-accent" x-text="fmt(dish.price)"></span>
                                            <div class="flex items-center gap-2">
                                                <button
                                                    type="button"
                                                    class="grid size-14 place-items-center rounded-full border border-rispetto-border bg-rispetto-surface text-3xl leading-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rispetto-accent disabled:opacity-30"
                                                    :disabled="!qtyOf(dish.id)"
                                                    @click="change(dish.id, -1)"
                                                    aria-label="Oduzmi"
                                                >−</button>
                                                <output class="min-w-8 text-center text-xl font-semibold tabular-nums" x-text="qtyOf(dish.id)"></output>
                                                <button
                                                    type="button"
                                                    class="grid size-14 place-items-center rounded-full bg-rispetto-accent text-3xl leading-none text-rispetto-on-accent focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rispetto-accent"
                                                    @click="change(dish.id, 1)"
                                                    aria-label="Dodaj"
                                                >+</button>
                                            </div>
                                        </div>
                                    </article>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <aside class="flex min-h-0 flex-col rounded-[2.25rem] border border-rispetto-border bg-rispetto-surface px-5 py-6">
                <h2 class="mb-4 font-display text-3xl font-semibold">Porudžbine</h2>
                <button
                    type="button"
                    class="mb-4 inline-flex min-h-12 w-fit items-center justify-center gap-2 self-start rounded-full bg-rispetto-accent px-5 text-base font-semibold text-rispetto-on-accent focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rispetto-accent disabled:opacity-40"
                    :disabled="!activeOrder()"
                    @click="newOrder()"
                >
                    <span aria-hidden="true">+</span>
                    Nova porudžbina
                </button>
                <p x-show="draftingNew" class="mb-3 text-base leading-relaxed text-rispetto-muted">
                    Sledeće jelo otvara novu porudžbinu.
                </p>
                <div class="flex min-h-0 flex-1 flex-col gap-3 overflow-y-auto">
                    <p x-show="orders.length === 0" class="text-base leading-relaxed text-rispetto-muted">
                        Dodajte jelo. Štoperica kreće od 00:00.
                    </p>
                    <template x-for="(order, index) in orders" :key="order.id">
                        <article
                            class="rounded-[1.5rem] border bg-rispetto-elevated p-4"
                            :class="order.id === activeId ? 'border-rispetto-accent' : 'border-rispetto-border'"
                            @click="selectOrder(order.id)"
                        >
                            <div class="flex items-baseline justify-between gap-3">
                                <p class="font-sans text-base font-semibold" x-text="'Porudžbina ' + (index + 1)"></p>
                                <p class="font-display text-3xl font-semibold tabular-nums" x-text="elapsed(order)"></p>
                            </div>
                            <div class="mt-3 flex flex-col gap-2">
                                <template x-for="line in linesFor(order)" :key="line.id">
                                    <div class="flex items-start justify-between gap-3 text-base">
                                        <span class="min-w-0 font-sans">
                                            <b class="me-1.5 font-semibold text-rispetto-accent" x-text="line.qty + '×'"></b>
                                            <span x-text="line.name"></span>
                                        </span>
                                        <span class="shrink-0 tabular-nums text-rispetto-muted" x-text="fmt(line.sum)"></span>
                                    </div>
                                </template>
                            </div>
                            <div class="mt-4 flex items-center justify-between gap-3">
                                <p class="text-base text-rispetto-muted">
                                    Ukupno
                                    <strong class="ms-1 font-sans text-base font-semibold text-rispetto-text" x-text="fmt(orderSum(order))"></strong>
                                </p>
                                <button
                                    type="button"
                                    class="inline-flex min-h-12 w-fit shrink-0 items-center justify-center rounded-full bg-rispetto-accent px-5 text-base font-semibold text-rispetto-on-accent focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rispetto-accent"
                                    @click.stop="finish(order.id)"
                                >
                                    Završi
                                </button>
                            </div>
                        </article>
                    </template>
                </div>
            </aside>
        </div>
    </div>
</div>
