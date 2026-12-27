<x-layouts.marketing :title="__('ticket.title')" :description="__('ticket.about')">
    <section class="wrap pt-10 pb-24">
        <div class="mx-auto max-w-2xl">
            @if ($sent)
                <div class="order-box" role="status">
                    <h1 class="t-2 mb-3">{{ __('ticket.sent') }}</h1>
                    <p class="text-lg text-muted">{{ __($mail ? 'ticket.sent.email' : 'ticket.sent.soon') }}</p>
                    <a href="{{ lroute('home') }}" class="btn btn-primary mt-7">{{ __('upcoming.back') }}</a>
                </div>
            @else
                <h1 class="t-2">{{ __('ticket.title') }}</h1>
                <p class="mt-3 mb-8 text-lg text-muted">{{ __('ticket.about') }}</p>
                <form method="post" action="{{ lroute('tiket') }}" class="order-box grid gap-5">
                    @if ($errors->isNotEmpty())
                        <p class="font-semibold text-terra-deep" role="alert">{{ __('ticket.check') }}</p>
                    @endif
                    <fieldset>
                        <legend class="mb-2 font-semibold">{{ __('ticket.kind') }}</legend>
                        <div class="grid gap-3 sm:grid-cols-2">
                            @foreach (App\Models\Ticket::KINDS as $kind)
                                <label class="option"><input type="radio" name="kind" value="{{ $kind }}" @checked(($values['kind'] ?? 'support') === $kind)><b>{{ __("ticket.kind.$kind") }}</b></label>
                            @endforeach
                        </div>
                    </fieldset>
                    <x-marketing.field name="subject" :value="$values['subject'] ?? ''" :$errors required maxlength="120" />
                    <x-marketing.field name="body" :value="$values['body'] ?? ''" :$errors area required maxlength="4000" />
                    <x-marketing.field name="name" :value="$values['name'] ?? ''" :$errors required maxlength="80" autocomplete="name" />
                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-marketing.field name="email" type="email" :value="$values['email'] ?? ''" :$errors required maxlength="255" autocomplete="email" />
                        <x-marketing.field name="phone" type="tel" :value="$values['phone'] ?? ''" :$errors maxlength="20" autocomplete="tel" />
                    </div>
                    <div hidden><label>Laman <input type="text" name="laman" tabindex="-1" autocomplete="off"></label></div>
                    <button class="btn btn-primary mt-1 w-full">{{ __('ticket.send') }}</button>
                </form>
            @endif
        </div>
    </section>
</x-layouts.marketing>
