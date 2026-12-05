# F117 Keunggulan bernomor tidak rapi saat rata tengah

Issue: #173 · Jalur cepat

## Tujuan
Komponen tema `feature_grid` varian `numbered` rapi di tema rata tengah (mushaf) dan dengan jumlah butir berapa pun.

## Perubahan
- `portal/theme/styled/feature_grid-numbered.blade.php`: daftar memakai `x-portal.adaptive-grid` (maks. 4 kolom,
  baris sisa rata tengah) seperti varian `cards`; butir `text-start` agar judul dan isi menempel pada nomornya.
- `components/portal/adaptive-grid.blade.php`: prop `as` (bawaan `div`) supaya daftar bernomor tetap `<ol>`.

## Kriteria penerimaan
1. Di bagian rata tengah, teks butir rata kiri di samping nomor; judul bagian tetap mengikuti perataan bagian.
2. 4 butir tampil dalam satu baris di layar lebar, tanpa butir yang tertinggal sendirian.
3. Daftar tetap `<ol>` dengan bagian `data-pt` yang sama (kontrak markup F105).
4. Varian `cards` tidak berubah.
5. Rapi di 360px, 1024px, dan desktop.
