{{-- Keunggulan bernomor: daftar berurut tanpa kartu, nomor dalam lingkaran warna merek; warna teks mewarisi latar.
     Kolom mengikuti jumlah butir (baris sisa rata tengah, `.portal-adaptive-grid`); 4+ butir baru berderet 4 di >= 1280px karena
     butir bernomor butuh lebar lebih dari kartu. Teks butir selalu rata kiri di samping nomor walau bagian rata tengah (F117).
     Kelas literal agar ikut build Tailwind. --}}
@php
    $listClass = match (min(count($data['items']), 4)) {
        1 => 'grid max-w-xl gap-6',
        2 => 'grid gap-6 sm:grid-cols-2',
        3 => 'portal-adaptive-grid sm:adaptive-cols-2 lg:adaptive-cols-3',
        default => 'portal-adaptive-grid sm:adaptive-cols-2 xl:adaptive-cols-4',
    };
@endphp
<section{{ $pt('feature_grid', 'numbered') }} class="{{ $sectionClass }} flex flex-col" @if ($data['heading']) aria-labelledby="{{ $headingId }}" @endif>
    @if ($data['heading'])
        <h2{{ $pt(part: 'heading') }} id="{{ $headingId }}" class="mb-8 text-3xl font-bold tracking-tight lg:mb-10 lg:text-4xl">{{ $data['heading'] }}</h2>
    @endif
    <ol class="{{ $listClass }}">
        @foreach ($data['items'] as $item)
            <li{{ $pt(part: 'item') }} class="flex min-w-0 gap-4 text-start">
                <span{{ $pt(part: 'number') }} aria-hidden="true" class="flex size-10 shrink-0 items-center justify-center rounded-full bg-brand text-base font-bold text-on-brand">{{ $loop->iteration }}</span>
                <div class="min-w-0">
                    <p{{ $pt(part: 'item-title') }} class="break-words text-lg font-semibold">{{ $item['title'] }}</p>
                    @if ($item['text'])
                        <p{{ $pt(part: 'item-text') }} class="mt-2 whitespace-pre-line text-base leading-relaxed">{{ $item['text'] }}</p>
                    @endif
                </div>
            </li>
        @endforeach
    </ol>
</section>
