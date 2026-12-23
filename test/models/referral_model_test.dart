import 'dart:convert';

import 'package:flutter_test/flutter_test.dart';
import 'package:nukang/data/model/response/referral_model.dart';

void main() {
  // Bentuk ini sama dengan keluaran ReferralController::index (Laravel).
  final jsonServer = jsonEncode({
    'status': true,
    'message': 'OK',
    'data': {
      'code': 'AB12CDE',
      'commission_percent': 5.0,
      'total_friends': 2,
      'total_commission': 12500.0,
      'friends': [
        {
          'name': 'Salma',
          'joined_at': '2026-12-10',
          'completed_orders': 1,
          'commission': 12500.0,
        },
        {
          'name': 'Budi',
          'joined_at': '2026-12-12',
          'completed_orders': 0,
          'commission': 0,
        },
      ],
    },
  });

  test('membaca respons GET /api/referral', () {
    final r = ReferralResponseModel.fromJson(jsonServer);
    expect(r.status, true);
    expect(r.data, isNotNull);
    expect(r.data!.code, 'AB12CDE');
    expect(r.data!.percent, 5.0);
    expect(r.data!.totalFriends, 2);
    expect(r.data!.totalCommission, 12500.0);
    expect(r.data!.friends.length, 2);
    expect(r.data!.friends.first.name, 'Salma');
    expect(r.data!.friends.first.completedOrders, 1);
    expect(r.data!.friends.last.commission, 0);
  });

  test('angka berupa string tetap terbaca', () {
    final r = ReferralResponseModel.fromJson(jsonEncode({
      'status': true,
      'message': 'OK',
      'data': {
        'code': 'X',
        'commission_percent': '5',
        'total_friends': '3',
        'total_commission': '1000.50',
        'friends': [],
      },
    }));
    expect(r.data!.percent, 5.0);
    expect(r.data!.totalFriends, 3);
    expect(r.data!.totalCommission, 1000.5);
  });

  test('tanpa data atau tanpa friends tidak crash', () {
    final kosong = ReferralResponseModel.fromJson(
      jsonEncode({'status': false, 'message': 'Gagal'}),
    );
    expect(kosong.status, false);
    expect(kosong.data, isNull);

    final tanpaTeman = ReferralResponseModel.fromJson(jsonEncode({
      'status': true,
      'message': 'OK',
      'data': {'code': 'Z'},
    }));
    expect(tanpaTeman.data!.friends, isEmpty);
    expect(tanpaTeman.data!.totalCommission, 0);
  });
}
