import 'package:flutter/material.dart';
import '../theme/app_colors.dart';

enum NavIconType { home, ticket, profile, scanner }

class CustomNavIcon extends StatelessWidget {
  const CustomNavIcon({
    super.key,
    required this.type,
    required this.active,
    this.size = 24,
  });

  final NavIconType type;
  final bool active;
  final double size;

  @override
  Widget build(BuildContext context) {
    return CustomPaint(
      size: Size.square(size),
      painter: _NavIconPainter(type: type, active: active),
    );
  }
}

class _NavIconPainter extends CustomPainter {
  _NavIconPainter({required this.type, required this.active});

  final NavIconType type;
  final bool active;

  @override
  void paint(Canvas canvas, Size size) {
    final primary = active ? AppColors.primary : AppColors.textSecondary;
    final accent = active ? AppColors.accent : AppColors.textSecondary.withValues(alpha: 0.35);
    final stroke = Paint()
      ..color = primary
      ..style = PaintingStyle.stroke
      ..strokeWidth = 2.0
      ..strokeCap = StrokeCap.round
      ..strokeJoin = StrokeJoin.round;
    final fillAccent = Paint()..color = accent;

    final w = size.width;
    final h = size.height;

    switch (type) {
      case NavIconType.home:
        final house = Path()
          ..moveTo(w * 0.14, h * 0.46)
          ..lineTo(w * 0.50, h * 0.16)
          ..lineTo(w * 0.86, h * 0.46)
          ..lineTo(w * 0.86, h * 0.84)
          ..lineTo(w * 0.14, h * 0.84)
          ..close();
        if (active) {
          canvas.drawPath(house, fillAccent);
        }
        canvas.drawPath(house, stroke);
        canvas.drawRRect(
          RRect.fromRectAndRadius(Rect.fromLTWH(w * 0.40, h * 0.56, w * 0.20, h * 0.28), const Radius.circular(3)),
          Paint()..color = active ? AppColors.primary : AppColors.textSecondary,
        );
      case NavIconType.ticket:
        final rect = RRect.fromRectAndRadius(Rect.fromLTWH(w * 0.14, h * 0.24, w * 0.72, h * 0.52), const Radius.circular(5));
        if (active) {
          canvas.drawRRect(rect, fillAccent);
        }
        canvas.drawRRect(rect, stroke);
        canvas.drawLine(Offset(w * 0.38, h * 0.26), Offset(w * 0.38, h * 0.74), stroke);
        canvas.drawCircle(Offset(w * 0.62, h * 0.50), w * 0.08, Paint()..color = primary);
      case NavIconType.profile:
        if (active) {
          canvas.drawCircle(Offset(w * 0.50, h * 0.36), w * 0.17, fillAccent);
        }
        canvas.drawCircle(Offset(w * 0.50, h * 0.36), w * 0.17, stroke);
        final body = Path()
          ..moveTo(w * 0.20, h * 0.84)
          ..quadraticBezierTo(w * 0.50, h * 0.58, w * 0.80, h * 0.84);
        canvas.drawPath(body, stroke);
      case NavIconType.scanner:
        final box = RRect.fromRectAndRadius(Rect.fromLTWH(w * 0.18, h * 0.18, w * 0.64, h * 0.64), const Radius.circular(6));
        if (active) {
          canvas.drawRRect(box, fillAccent);
        }
        canvas.drawRRect(box, stroke);
        canvas.drawLine(Offset(w * 0.24, h * 0.50), Offset(w * 0.76, h * 0.50), stroke);
    }
  }

  @override
  bool shouldRepaint(covariant _NavIconPainter oldDelegate) =>
      oldDelegate.type != type || oldDelegate.active != active;
}
