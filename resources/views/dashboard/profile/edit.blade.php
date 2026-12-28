<x-layouts.panel title="Profil" intro="Herkese açık sayfanda görünen bilgiler.">
    @push('scripts')
        @vite('resources/js/panel/profile.js')
    @endpush

    <section id="fotograf" class="card flex flex-wrap items-center gap-5">
        <img src="{{ $user->photoUrl() }}" alt="Mevcut profil fotoğrafın" width="96" height="96"
            class="size-24 rounded-full border border-ink object-cover">

        @if ($user->profile_image)
            <form method="POST" action="{{ route('dashboard.profile.photo.destroy') }}" class="order-last"
                data-confirm="Profil fotoğrafı kaldırılsın mı?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline">
                    <i data-lucide="trash-2" class="size-4"></i>Kaldır
                </button>
            </form>
        @endif

        <form method="POST" action="{{ route('dashboard.profile.photo.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <input type="file" id="profile_photo" name="profile_photo" accept="image/jpeg,image/png,image/gif" class="peer sr-only">
            <label for="profile_photo" class="btn btn-outline cursor-pointer peer-focus-visible:outline-2 peer-focus-visible:outline-offset-3 peer-focus-visible:outline-signal">
                <i data-lucide="camera" class="size-4"></i>Fotoğrafı değiştir
            </label>
            <p class="mt-2 text-sm text-muted">JPG, PNG veya GIF, en fazla 4 MB. Kare olarak kırpılır.</p>

            @error('profile_photo')
                <p class="mt-1.5 text-sm text-signal-dark">{{ $message }}</p>
            @enderror
        </form>
    </section>

    @if ($user->pending_email)
        <section class="card flex flex-wrap items-center justify-between gap-3 !border-signal">
            <p class="min-w-0 text-sm [overflow-wrap:anywhere]">
                <strong>{{ $user->pending_email }}</strong> adresi onay bekliyor. Onaylanana kadar eski adresin geçerli.
            </p>
            <form method="POST" action="{{ route('dashboard.email.cancel') }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline">İptal et</button>
            </form>
        </section>
    @endif

    <form method="POST" action="{{ route('dashboard.profile.update') }}" class="space-y-6" novalidate>
        @csrf
        @method('PUT')

        <fieldset id="kisisel" class="card">
            <legend class="sr-only">Kişisel bilgiler</legend>
            <h2 aria-hidden="true" class="mb-5 text-lg font-bold">Kişisel bilgiler</h2>

            <div class="grid gap-5 sm:grid-cols-2">
                <x-panel.field name="name" label="Ad" :value="$user->name" autocomplete="given-name" />
                <x-panel.field name="surname" label="Soyad" :value="$user->surname" autocomplete="family-name" />

                <div class="sm:col-span-2">
                    <x-panel.field name="username" label="Kullanıcı adı" :value="$user->username" autocomplete="username"
                        autocapitalize="none" spellcheck="false" :hint="'Değiştirirsen sayfanın adresi de değişir ve eski adres çalışmaz. Eski adın '.\App\Support\ReleasedUsernames::HOLD_DAYS.' gün başkasına verilmez.'" />
                </div>

                <div class="sm:col-span-2">
                    <label for="bio" class="mb-1.5 block text-sm font-semibold">Biyografi</label>
                    <textarea id="bio" name="bio" rows="4" maxlength="1000" aria-invalid="{{ $errors->has('bio') ? 'true' : 'false' }}"
                        class="field">{{ old('bio', $user->bio) }}</textarea>
                    <p class="mt-1 text-right text-sm text-muted"><span id="bioCount">0</span>/1000</p>
                    @error('bio')
                        <p class="text-sm text-signal-dark">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </fieldset>

        <fieldset id="iletisim" class="card">
            <legend class="sr-only">İletişim</legend>
            <h2 aria-hidden="true" class="mb-5 text-lg font-bold">İletişim</h2>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <x-panel.field name="email" type="email" label="E-posta" :value="$user->email" autocomplete="email" />

                    {{-- The hidden field sends "0" when the box is unchecked --}}
                    <input type="hidden" name="show_email" value="0">
                    <label class="mt-3 flex items-center gap-2.5 text-sm">
                        <input type="checkbox" name="show_email" value="1" class="size-4 accent-signal" @checked(old('show_email', $user->show_email))>
                        E-postamı sayfamda göster
                    </label>
                </div>

                <div class="order-last sm:col-span-2">
                    <x-panel.field name="current_password" type="password" label="Mevcut şifre" autocomplete="current-password"
                        hint="Yalnızca e-posta adresini değiştiriyorsan gerekli." />
                </div>

                <x-panel.field name="phone" type="tel" label="Telefon" :value="$user->phone" autocomplete="tel"
                    placeholder="+90 555 555 55 55" hint="Ülke koduyla yaz. Girersen sayfanda herkese görünür." />
            </div>
        </fieldset>

        <fieldset id="sosyal" class="card">
            <legend class="sr-only">Sosyal hesaplar</legend>
            <h2 aria-hidden="true" class="text-lg font-bold">Sosyal hesaplar</h2>
            <p class="mb-5 mt-1 text-sm text-muted">Yalnızca kullanıcı adını yaz. Boş bıraktıkların görünmez.</p>

            <div class="grid gap-5">
                @foreach (\App\Models\User::SOCIALS as $column => $social)
                    <x-panel.field :name="$column" :label="$social['label']" :value="$user->{$column}"
                        :prefix="\Illuminate\Support\Str::after($social['url'], 'https://')" autocapitalize="none" spellcheck="false" />
                @endforeach
            </div>
        </fieldset>

        <div class="sticky bottom-0 -mx-4 border-t border-line bg-paper px-4 py-4 sm:mx-0 sm:px-0">
            <button type="submit" class="btn btn-solid w-full sm:w-auto">Değişiklikleri kaydet</button>
        </div>
    </form>
</x-layouts.panel>
