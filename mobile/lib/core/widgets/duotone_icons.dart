import 'package:flutter/material.dart';
import '../theme/app_colors.dart';

enum DuotoneMenuType { refund, fleet, counter, route, voucher }

class DuotoneMenuIcon extends StatelessWidget {
  const DuotoneMenuIcon({super.key, required this.type, this.size = 40});

  final DuotoneMenuType type;
  final double size;

  @override
  Widget build(BuildContext context) {
    return CustomPaint(
      size: Size.square(size),
      painter: _DuotonePainter(type),
    );
  }
}

class _DuotonePainter extends CustomPainter {
  _DuotonePainter(this.type);

  final DuotoneMenuType type;

  @override
  void paint(Canvas canvas, Size size) {
    final navy = Paint()..color = AppColors.primary;
    final amber = Paint()..color = AppColors.accent;
    final w = size.width;
    final h = size.height;

    switch (type) {
      case DuotoneMenuType.refund:
        canvas.drawRRect(
          RRect.fromRectAndRadius(Rect.fromLTWH(w * 0.15, h * 0.35, w * 0.65, h * 0.45), const Radius.circular(6)),
          amber,
        );
        canvas.drawCircle(Offset(w * 0.47, h * 0.57), w * 0.11, navy);
        final arrow = Path()
          ..moveTo(w * 0.25, h * 0.25)
          ..lineTo(w * 0.72, h * 0.25)
          ..lineTo(w * 0.62, h * 0.13);
        canvas.drawPath(
          arrow,
          Paint()
            ..color = AppColors.primary
            ..style = PaintingStyle.stroke
            ..strokeWidth = 3
            ..strokeCap = StrokeCap.round,
        );
      case DuotoneMenuType.fleet:
        canvas.drawRRect(
          RRect.fromRectAndRadius(Rect.fromLTWH(w * 0.2, h * 0.15, w * 0.52, h * 0.65), const Radius.circular(8)),
          navy,
        );
        canvas.drawRRect(
          RRect.fromRectAndRadius(Rect.fromLTWH(w * 0.27, h * 0.24, w * 0.38, h * 0.24), const Radius.circular(4)),
          Paint()..color = Colors.white,
        );
        canvas.drawCircle(Offset(w * 0.75, h * 0.68), w * 0.16, amber);
      case DuotoneMenuType.counter:
        canvas.drawRRect(
          RRect.fromRectAndRadius(Rect.fromLTWH(w * 0.15, h * 0.28, w * 0.55, h * 0.46), const Radius.circular(6)),
          navy,
        );
        canvas.drawCircle(Offset(w * 0.74, h * 0.54), w * 0.16, amber);
      case DuotoneMenuType.route:
        final routePath = Path()
          ..moveTo(w * 0.25, h * 0.28)
          ..cubicTo(w * 0.75, h * 0.28, w * 0.25, h * 0.72, w * 0.72, h * 0.72);
        canvas.drawPath(
          routePath,
          Paint()
            ..color = AppColors.textSecondary
            ..style = PaintingStyle.stroke
            ..strokeWidth = 2.5,
        );
        canvas.drawCircle(Offset(w * 0.25, h * 0.28), w * 0.11, navy);
        canvas.drawCircle(Offset(w * 0.72, h * 0.72), w * 0.14, amber);
      case DuotoneMenuType.voucher:
        canvas.drawRRect(
          RRect.fromRectAndRadius(Rect.fromLTWH(w * 0.14, h * 0.26, w * 0.72, h * 0.48), const Radius.circular(6)),
          navy,
        );
        canvas.drawCircle(Offset(w * 0.68, h * 0.50), w * 0.12, amber);
    }
  }

  @override
  bool shouldRepaint(covariant _DuotonePainter oldDelegate) => oldDelegate.type != type;
}
