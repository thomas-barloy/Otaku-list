@props(['oeuvre'])
<article class="rounded-lg border bg-white p-4 shadow-sm">
    <h2 class="text-lg font-semibold">{{ $oeuvre->titre }}</h2>
    <p class="text-sm text-gray-500">
        {{ ucfirst($oeuvre->type) }} · {{ $oeuvre->annee }} · {{ $oeuvre->studio }}
    </p>
    <p class="text-sm">Statut : {{ strreplace('', ' ', $oeuvre->status) }}</p>
    <p class="text-sm">Note : {{ number_format($oeuvre->note, 1) }}/5</p>
    <p class="mt-2 text-sm text-gray-700">{{ \Illuminate\Support\Str::limit($oeuvre->synopsis, 120) }}</p>
</article>
