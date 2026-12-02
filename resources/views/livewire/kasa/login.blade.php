<div class="kasa-shell flex min-h-dvh items-center justify-center">
    <div class="w-full max-w-xl">
        <div class="mb-8 flex justify-center">
            <x-site.logo />
        </div>

        <div class="rounded-[2rem] border border-rispetto-border bg-rispetto-surface px-6 py-8 sm:px-10 sm:py-10">
            <h1 class="text-center font-display text-4xl font-medium leading-tight sm:text-5xl">
                Prijava za <em class="font-display font-medium italic text-rispetto-accent">porudžbine</em>
            </h1>
            <p class="mt-3 text-center text-base leading-relaxed text-rispetto-muted">
                Tablet za unos porudžbina u sali.
            </p>

            <form wire:submit="login" class="mt-8 space-y-5">
                <div class="space-y-2">
                    <label for="email" class="block text-base font-medium">Email</label>
                    <input
                        id="email"
                        type="email"
                        wire:model="email"
                        autocomplete="email"
                        autofocus
                        required
                        class="site-field"
                    >
                    @error('email')
                        <p class="text-base text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="password" class="block text-base font-medium">Lozinka</label>
                    <input
                        id="password"
                        type="password"
                        wire:model="password"
                        autocomplete="current-password"
                        required
                        class="site-field"
                    >
                    @error('password')
                        <p class="text-base text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex min-h-12 cursor-pointer items-center gap-3 text-base">
                    <span class="grid size-12 shrink-0 place-items-center">
                        <input type="checkbox" wire:model="remember" class="size-6 accent-rispetto-accent">
                    </span>
                    Zapamti me
                </label>

                <button
                    type="submit"
                    class="inline-flex min-h-16 w-full items-center justify-center rounded-full bg-rispetto-accent px-6 text-lg font-semibold text-rispetto-on-accent transition hover:bg-rispetto-accent-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rispetto-accent disabled:cursor-not-allowed disabled:opacity-40"
                    wire:loading.attr="disabled"
                >
                    Prijavi se
                </button>
            </form>
        </div>
    </div>
</div>
