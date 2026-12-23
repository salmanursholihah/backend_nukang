import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:nukang/core/theme/nk_colors.dart';
import 'package:nukang/presentation/pages/widget/nk_success_page.dart';
import 'package:nukang/presentation/widgets/nk_widgets.dart';

/// Tema tes: memasang NkPalette langsung (tanpa google_fonts, jadi tidak
/// butuh internet). Dipakai untuk memeriksa mode terang dan gelap.
Widget _app(Widget child, {required bool dark}) {
  final palette = dark ? NkPalette.dark : NkPalette.light;
  return MaterialApp(
    theme: ThemeData(
      brightness: dark ? Brightness.dark : Brightness.light,
      extensions: <ThemeExtension<dynamic>>[palette],
    ),
    home: child,
  );
}

void main() {
  for (final dark in [false, true]) {
    final mode = dark ? 'gelap' : 'terang';

    group('mode $mode', () {
      testWidgets('NkErrorView: teks koneksi dan tombol Coba lagi', (t) async {
        var diulang = 0;
        await t.pumpWidget(_app(
          Scaffold(body: NkErrorView(onRetry: () => diulang++)),
          dark: dark,
        ));
        expect(find.text('Koneksi terputus'), findsWidgets);
        expect(find.text('Coba lagi'), findsOneWidget);
        await t.tap(find.text('Coba lagi'));
        expect(diulang, 1);
        expect(t.takeException(), isNull);
      });

      testWidgets('NkErrorView: pesan non-koneksi tampil "Gagal memuat"',
          (t) async {
        await t.pumpWidget(_app(
          Scaffold(
            body: NkErrorView(message: 'Server error 500', onRetry: () {}),
          ),
          dark: dark,
        ));
        expect(find.text('Gagal memuat'), findsWidgets);
        expect(t.takeException(), isNull);
      });

      testWidgets('NkSuccessPage: judul dan dua tombol', (t) async {
        var utama = 0, kedua = 0;
        await t.pumpWidget(_app(
          NkSuccessPage(
            title: 'Survei berhasil diajukan',
            message: 'Kami kabari lewat notifikasi.',
            primaryLabel: 'Lihat pesanan',
            onPrimary: () => utama++,
            secondaryLabel: 'Selesai',
            onSecondary: () => kedua++,
          ),
          dark: dark,
        ));
        expect(find.text('Survei berhasil diajukan'), findsOneWidget);
        await t.tap(find.text('Lihat pesanan'));
        await t.tap(find.text('Selesai'));
        expect(utama, 1);
        expect(kedua, 1);
        expect(t.takeException(), isNull);
      });
    });
  }
}
