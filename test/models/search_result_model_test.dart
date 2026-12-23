import 'package:flutter_test/flutter_test.dart';
import 'package:nukang/data/model/search_result_model.dart';

void main() {
  // Bentuk ini sama dengan keluaran SearchController::index (Laravel).
  final respons = <String, dynamic>{
    'status': true,
    'data': {
      'tukangs': [
        {
          'id': 4,
          'name': 'Pak Joko',
          'photo_url': 'https://contoh.test/joko.jpg',
          'city': 'Sleman',
          'rating': 4.8,
          'total_jobs': 21,
          'is_verified': true,
        },
      ],
      'services': [
        {
          'id': 9,
          'name': 'Instalasi listrik',
          'category_id': 2,
          'category_name': 'Listrik',
        },
      ],
    },
  };

  test('membaca tukang dan layanan', () {
    final r = SearchResultModel.fromMap(respons);
    expect(r.isEmpty, false);
    expect(r.tukangs.single.name, 'Pak Joko');
    expect(r.tukangs.single.rating, 4.8);
    expect(r.tukangs.single.totalJobs, 21);
    expect(r.tukangs.single.isVerified, true);
    expect(r.services.single.name, 'Instalasi listrik');
    expect(r.services.single.categoryId, 2);
    expect(r.services.single.categoryName, 'Listrik');
  });

  test('hasil kosong', () {
    final r = SearchResultModel.fromMap({
      'data': {'tukangs': [], 'services': []},
    });
    expect(r.isEmpty, true);
  });

  test('data hilang atau bukan map tidak crash', () {
    expect(SearchResultModel.fromMap({}).isEmpty, true);
    expect(SearchResultModel.fromMap({'data': null}).isEmpty, true);
  });

  test('tukang tanpa foto dan kota', () {
    final t = SearchTukang.fromMap({'id': 1, 'name': 'A'});
    expect(t.photoUrl, isNull);
    expect(t.city, isNull);
    expect(t.rating, 0);
    expect(t.isVerified, false);
  });
}
