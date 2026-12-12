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
    final w = size.width;
    final h = size.height;

    final primary = active ? AppColors.primary : AppColors.textSecondary;
    final secondary = active ? AppColors.accent : AppColors.textSecondary.withValues(alpha: 0.45);
    final depthColor = active
        ? AppColors.primary.withValues(alpha: 0.22)
        : AppColors.textSecondary.withValues(alpha: 0.14);
    final bodyFill = Paint()
      ..color = active ? AppColors.primary.withValues(alpha: 0.14) : Colors.transparent;
    final depthPaint = Paint()..color = depthColor;
    final accentFill = Paint()..color = secondary;

    final stroke = Paint()
      ..color = primary
      ..style = PaintingStyle.stroke
      ..strokeWidth = 1.9
      ..strokeCap = StrokeCap.round
      ..strokeJoin = StrokeJoin.round;

    switch (type) {
      case NavIconType.home:
        // 3D depth shadow
        final shadowBody = RRect.fromRectAndRadius(
          Rect.fromLTWH(w * 0.22, h * 0.46, w * 0.62, h * 0.40),
          const Radius.circular(4),
        );
        canvas.drawRRect(shadowBody, depthPaint);

        // House body
        final houseBody = RRect.fromRectAndRadius(
          Rect.fromLTWH(w * 0.19, h * 0.42, w * 0.62, h * 0.42),
          const Radius.circular(4),
        );
        canvas.drawRRect(houseBody, bodyFill);
        canvas.drawRRect(houseBody, stroke);

        // Overhanging 3D roof
        final roof = Path()
          ..moveTo(w * 0.11, h * 0.46)
          ..lineTo(w * 0.50, h * 0.15)
          ..lineTo(w * 0.89, h * 0.46);
        canvas.drawPath(roof, stroke);

        // 3D Door
        final door = RRect.fromRectAndRadius(
          Rect.fromLTWH(w * 0.41, h * 0.57, w * 0.18, h * 0.27),
          const Radius.circular(3),
        );
        canvas.drawRRect(door, accentFill);

      case NavIconType.ticket:
        Path buildTicketPath(double dx, double dy) {
          final l = w * 0.11 + dx;
          final r = w * 0.85 + dx;
          final t = h * 0.22 + dy;
          final b = h * 0.74 + dy;
          final midY = (t + b) / 2;
          final notch = h * 0.08;
          return Path()
            ..moveTo(l + 4, t)
            ..lineTo(r - 4, t)
            ..quadraticBezierTo(r, t, r, t + 4)
            ..lineTo(r, midY - notch)
            ..arcToPoint(Offset(r, midY + notch), radius: Radius.circular(notch), clockwise: false)
            ..lineTo(r, b - 4)
            ..quadraticBezierTo(r, b, r - 4, b)
            ..lineTo(l + 4, b)
            ..quadraticBezierTo(l, b, l, b - 4)
            ..lineTo(l, midY + notch)
            ..arcToPoint(Offset(l, midY - notch), radius: Radius.circular(notch), clockwise: false)
            ..lineTo(l, t + 4)
            ..quadraticBezierTo(l, t, l + 4, t)
            ..close();
        }

        // 3D depth shadow
        canvas.drawPath(buildTicketPath(w * 0.04, h * 0.05), depthPaint);

        // Main notched ticket body
        final ticketPath = buildTicketPath(0, 0);
        canvas.drawPath(ticketPath, bodyFill);
        canvas.drawPath(ticketPath, stroke);

        // Perforated tear line
        for (double y = 0.28; y <= 0.64; y += 0.12) {
          canvas.drawLine(Offset(w * 0.35, h * y), Offset(w * 0.35, h * (y + 0.06)), stroke);
        }

        // Detail lines (mini barcode/info on right stub)
        final detailPaint = Paint()
          ..color = secondary
          ..strokeWidth = 2.0
          ..strokeCap = StrokeCap.round;
        canvas.drawLine(Offset(w * 0.45, h * 0.38), Offset(w * 0.73, h * 0.38), detailPaint);
        canvas.drawLine(Offset(w * 0.45, h * 0.49), Offset(w * 0.67, h * 0.49), detailPaint);
        canvas.drawLine(Offset(w * 0.45, h * 0.60), Offset(w * 0.60, h * 0.60), detailPaint);

      case NavIconType.profile:
        // 3D depth for head & bust
        canvas.drawCircle(Offset(w * 0.53, h * 0.36), w * 0.17, depthPaint);
        final shadowBust = Path()
          ..moveTo(w * 0.21, h * 0.86)
          ..quadraticBezierTo(w * 0.53, h * 0.60, w * 0.85, h * 0.86)
          ..close();
        canvas.drawPath(shadowBust, depthPaint);

        // Head
        canvas.drawCircle(Offset(w * 0.50, h * 0.33), w * 0.17, bodyFill);
        canvas.drawCircle(Offset(w * 0.50, h * 0.33), w * 0.17, stroke);

        // Bust
        final bust = Path()
          ..moveTo(w * 0.18, h * 0.83)
          ..quadraticBezierTo(w * 0.50, h * 0.57, w * 0.82, h * 0.83)
          ..close();
        canvas.drawPath(bust, accentFill);
        canvas.drawPath(bust, stroke);

      case NavIconType.scanner:
        // 3D inner pad
        final innerPad = RRect.fromRectAndRadius(
          Rect.fromLTWH(w * 0.22, h * 0.22, w * 0.56, h * 0.56),
          const Radius.circular(6),
        );
        canvas.drawRRect(innerPad, depthPaint);

        // 4 Corner brackets
        final c = w * 0.16;
        final l = w * 0.34;
        final r = w * 0.84;
        final b = h * 0.84;
        final brackets = Path()
          ..moveTo(c, l)
          ..lineTo(c, c)
          ..lineTo(l, c)
          ..moveTo(r - (l - c), c)
          ..lineTo(r, c)
          ..lineTo(r, l)
          ..moveTo(c, b - (l - c))
          ..lineTo(c, b)
          ..lineTo(l, b)
          ..moveTo(r - (l - c), b)
          ..lineTo(r, b)
          ..lineTo(r, b - (l - c));
        canvas.drawPath(brackets, stroke);

        // Scan laser line
        canvas.drawLine(
          Offset(w * 0.24, h * 0.50),
          Offset(w * 0.76, h * 0.50),
          Paint()
            ..color = secondary
            ..strokeWidth = 2.4
            ..strokeCap = StrokeCap.round,
        );
    }
  }

  @override
  bool shouldRepaint(covariant _NavIconPainter oldDelegate) =>
      oldDelegate.type != type || oldDelegate.active != active;
}
