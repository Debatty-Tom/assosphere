<x-mail::layout>

    <x-slot:header>
        <x-mail::header url="{{ config('app.url') }}">
            <h1>{{ env('APP_NAME') }}</h1>
        </x-mail::header>
    </x-slot:header>
    <p style="color: black;">Bonjour,</p>
    <p style="color: black;">Vous faites désormais partie de l'organization : {{ $organization->name }}.</p>
    <x-mail::button :url="route('hiker.auth.password.reset', ['token' => $token, 'email' => $email])">Connectez vous à votre compte</x-mail::button>
    <p style="color: black;">N'hésitez pas à nous contacter si vous avez des questions.</p>
    <p style="color: black;">Nous vous remercions pour votre confiance.</p>
    <br />

    <x-slot:footer>
        <x-mail::footer url="{{ config('app.url') }}">
        </x-mail::footer>
    </x-slot:footer>

</x-mail::layout>
