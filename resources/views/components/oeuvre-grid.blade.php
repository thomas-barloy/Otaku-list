@props(['oeuvres'])
<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($oeuvres as $oeuvre)
        <x-oeuvre-card :oeuvre="$oeuvre" />
    @empty
        <p>Aucune œuvre trouvée.</p>
    @endforelse
</div>
