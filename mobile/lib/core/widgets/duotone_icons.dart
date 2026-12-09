import 'package:flutter/material.dart';
import '../theme/app_colors.dart';

enum DuotoneMenuType { refund, fleet, counter, route, voucher }

class DuotoneMenuIcon extends StatelessWidget {
  const DuotoneMenuIcon({super.key, required this.type, this.size = 56});

  final DuotoneMenuType type;
  final double size;

  String get _assetPath => switch (type) {
        DuotoneMenuType.refund => 'assets/icons/refund.jpg',
        DuotoneMenuType.fleet => 'assets/icons/fleet.jpg',
        DuotoneMenuType.counter => 'assets/icons/counter.jpg',
        DuotoneMenuType.route => 'assets/icons/route.jpg',
        DuotoneMenuType.voucher => 'assets/icons/voucher.jpg',
      };

  @override
  Widget build(BuildContext context) {
    return Container(
      width: size,
      height: size,
      decoration: BoxDecoration(
        shape: BoxShape.circle,
        color: Colors.white,
        border: Border.all(color: AppColors.border),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.04),
            blurRadius: 8,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      child: ClipOval(
        child: Padding(
          padding: const EdgeInsets.all(4),
          child: Image.asset(_assetPath, fit: BoxFit.contain),
        ),
      ),
    );
  }
}
