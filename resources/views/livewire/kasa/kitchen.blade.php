<div wire:poll.3s class="kasa-shell kasa-board flex min-h-dvh flex-col">
    <header class="mb-6 flex items-center justify-between gap-4">
        <x-site.logo />
        <div class="flex items-center gap-3">
            <p class="text-base uppercase tracking-[0.12em] text-rispetto-muted">Kuhinja</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="inline-flex min-h-12 w-fit items-center justify-center rounded-full border border-rispetto-border px-5 text-base text-rispetto-muted focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rispetto-accent"
                >
                    Odjava
                </button>
            </form>
        </div>
    </header>

    <h1 class="mb-6 font-display text-4xl font-medium leading-tight">
        Porudžbine za <em class="italic text-rispetto-accent">kuhinju</em>
    </h1>

    @if ($tickets->isEmpty())
        <p class="max-w-xl text-base leading-relaxed text-rispetto-muted">
            Nema porudžbina. Kad konobar prosledi, pojaviće se ovde.
        </p>
    @else
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 kasa-wide:grid-cols-3">
            @foreach ($tickets as $ticket)
                <article class="flex flex-col gap-4 rounded-[2rem] border border-rispetto-accent bg-rispetto-elevated px-5 py-5">
                    <div class="flex items-baseline justify-between gap-3">
                        <h2 class="font-sans text-xl font-semibold">Porudžbina {{ $ticket->id }}</h2>
                        <p
                            class="font-display text-4xl font-semibold tabular-nums"
                            data-kasa-clock
                            data-started="{{ ($ticket->started_at ?? $ticket->created_at)?->getTimestamp() * 1000 }}"
                        >00:00</p>
                    </div>

                    <div class="flex flex-col gap-2">
                        @foreach ($ticket->lines as $line)
                            <div class="flex items-start justify-between gap-3 text-base">
                                <span class="min-w-0 font-sans">
                                    <b class="me-1.5 font-semibold text-rispetto-accent">{{ $line['qty'] }}×</b>
                                    {{ $line['name'] }}
                                </span>
                                <span class="shrink-0 tabular-nums text-rispetto-muted">{{ number_format($line['qty'] * $line['price'], 0, ',', '.') }} RSD</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-auto flex flex-wrap items-center justify-between gap-3">
                        <p class="text-base text-rispetto-muted">
                            Ukupno
                            <strong class="ms-1 font-sans text-base font-semibold text-rispetto-text">{{ number_format($ticket->total(), 0, ',', '.') }} RSD</strong>
                        </p>

                        <button
                            type="button"
                            wire:click="finish({{ $ticket->id }})"
                            class="inline-flex min-h-12 w-fit items-center justify-center rounded-full bg-rispetto-accent px-5 text-base font-semibold text-rispetto-on-accent focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rispetto-accent"
                        >
                            Završi
                        </button>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    <script>
        if (!window.kasaClocks) {
            const pad = (value) => (value < 10 ? '0' : '') + value;
            window.kasaClocks = setInterval(() => {
                document.querySelectorAll('[data-kasa-clock]').forEach((el) => {
                    const started = Number(el.dataset.started || 0);
                    const seconds = started ? Math.max(0, Math.floor((Date.now() - started) / 1000)) : 0;
                    el.textContent = pad(Math.floor(seconds / 60)) + ':' + pad(seconds % 60);
                });
            }, 250);
        }
    </script>
</div>
