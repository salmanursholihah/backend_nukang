import 'package:flutter_test/flutter_test.dart';
import 'package:nukang/data/model/address_model.dart';

void main() {
  group('SavedAddress.fromJson', () {
    test('membaca respons server (kunci address, is_default 1)', () {
      final a = SavedAddress.fromJson({
        'id': 7,
        'label': 'Rumah',
        'address': 'Jl. Kaliurang km 5',
        'is_default': 1,
      });
      expect(a.id, 7);
      expect(a.label, 'Rumah');
      expect(a.detail, 'Jl. Kaliurang km 5');
      expect(a.isDefault, true);
    });

    test('membaca cache lokal (kunci detail, tanpa id)', () {
      final a = SavedAddress.fromJson({
        'label': 'Kantor',
        'detail': 'Jl. Malioboro 1',
        'is_default': false,
      });
      expect(a.id, isNull);
      expect(a.detail, 'Jl. Malioboro 1');
      expect(a.isDefault, false);
    });

    test('id berupa string tetap terbaca', () {
      final a = SavedAddress.fromJson({'id': '12', 'label': 'x', 'address': 'y'});
      expect(a.id, 12);
    });

    test('field kosong tidak membuat crash', () {
      final a = SavedAddress.fromJson({});
      expect(a.label, '');
      expect(a.detail, '');
      expect(a.isDefault, false);
    });

    test('toJson lalu fromJson menghasilkan data yang sama', () {
      const asli = SavedAddress(
        id: 3,
        label: 'Rumah',
        detail: 'Jl. Mawar 2',
        isDefault: true,
      );
      final salinan = SavedAddress.fromJson(asli.toJson());
      expect(salinan.id, 3);
      expect(salinan.label, 'Rumah');
      expect(salinan.detail, 'Jl. Mawar 2');
      expect(salinan.isDefault, true);
    });
  });
}
