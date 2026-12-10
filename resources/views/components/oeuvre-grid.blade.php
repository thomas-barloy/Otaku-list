@props(['oeuvres'])
<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($oeuvres as $oeuvre)
        <x-oeuvre-card :oeuvre="$oeuvre" />
    @empty
        <p class="col-span-full rounded-xl border border-dashed border-white/15 px-4 py-12 text-center">Aucune œuvre trouvée.</p>
    @endforelse
</div>
