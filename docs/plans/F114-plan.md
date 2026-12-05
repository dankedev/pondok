# F114 Komponen beranda berulang memakai blok admin berikutnya

Issue: #166 · Jalur cepat · Lanjutan F102

## Tujuan
Node isi tema bertipe sama (mis. dua `quote`) sekarang semuanya memakai blok aktif pertama bertipe itu, sehingga isinya kembar.
Node ke-n bertipe X harus memakai blok aktif ke-n bertipe X di Beranda admin; node tanpa blok pasangan dilewati.

## Perubahan
- `ResolveHomeLayout`: simpan antrean blok per tipe (urutan admin), node isi mengambil blok berikutnya dari antreannya
  dalam urutan DOM. Node tanpa sisa blok mengembalikan `null` (aturan node kosong yang sudah ada).
- `docs/rilis.md`: keterangan pengikatan node isi diperbarui.
- Test AC-5 F102 di `PortalThemeRenderTest` yang mengunci perilaku lama diganti dengan perilaku baru.

Tanpa migration, tanpa perubahan data blok, tanpa perubahan preset `blocks`.

## Dampak ke tema resmi (data demo: 3 `feed`, 1 `quote`)
- `majalah` (dua `feed_list`): feed kedua kini menampilkan blok feed kedua (prestasi), bukan berita lagi.
- `mushaf` (dua `quote`): kutipan kedua tidak dirender lagi; divider sebelumnya tetap mengikuti aturan tetangga.

## Kriteria penerimaan
1. Node ke-n bertipe X memakai blok aktif ke-n bertipe X dalam urutan DOM, termasuk node bersarang di `container`/`columns`.
2. Node tanpa blok pasangan tidak dirender, termasuk pembungkus dan divider yang jadi kosong.
3. Blok nonaktif tidak ikut dihitung.
4. Preset `blocks` tetap menampilkan semua blok aktif sesuai urutan admin.
5. Test tema portal yang ada tetap lulus.
