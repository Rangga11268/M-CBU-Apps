import 'package:flutter/material.dart';
import '../theme/app_colors.dart';

enum SeatState { available, occupied, female, selected }

class TopDownSeatWidget extends StatelessWidget {
  const TopDownSeatWidget({
    super.key,
    required this.seatNumber,
    required this.state,
    this.onTap,
  });

  final String seatNumber;
  final SeatState state;
  final VoidCallback? onTap;

  @override
  Widget build(BuildContext context) {
    final fillColor = switch (state) {
      SeatState.available => AppColors.seatAvailable,
      SeatState.occupied => AppColors.seatOccupied,
      SeatState.female => AppColors.seatFemale,
      SeatState.selected => AppColors.seatSelected,
    };

    final borderColor = switch (state) {
      SeatState.available => const Color(0xFF94A3B8),
      SeatState.occupied => const Color(0xFF64748B),
      SeatState.female => const Color(0xFFEC407A),
      SeatState.selected => const Color(0xFFD97706),
    };

    return GestureDetector(
      onTap: state == SeatState.available || state == SeatState.selected ? onTap : null,
      child: SizedBox(
        width: 44,
        height: 46,
        child: CustomPaint(
          painter: _TopDownSeatPainter(fillColor: fillColor, borderColor: borderColor),
          child: Center(
            child: Padding(
              padding: const EdgeInsets.only(top: 4),
              child: Text(
                seatNumber,
                style: TextStyle(
                  fontSize: 11,
                  fontWeight: FontWeight.w700,
                  color: state == SeatState.selected ? AppColors.textPrimary : AppColors.textPrimary,
                ),
              ),
            ),
          ),
        ),
      ),
    );
  }
}

class _TopDownSeatPainter extends CustomPainter {
  _TopDownSeatPainter({required this.fillColor, required this.borderColor});

  final Color fillColor;
  final Color borderColor;

  @override
  void paint(Canvas canvas, Size size) {
    final fill = Paint()..color = fillColor;
    final stroke = Paint()
      ..color = borderColor
      ..style = PaintingStyle.stroke
      ..strokeWidth = 1.5;

    final w = size.width;
    final h = size.height;

    // Main seat cushion
    final body = RRect.fromRectAndRadius(Rect.fromLTWH(5, 6, w - 10, h - 10), const Radius.circular(8));
    canvas.drawRRect(body, fill);
    canvas.drawRRect(body, stroke);

    // Top backrest curve
    final backrest = RRect.fromRectAndRadius(Rect.fromLTWH(7, 2, w - 14, 8), const Radius.circular(4));
    canvas.drawRRect(backrest, fill);
    canvas.drawRRect(backrest, stroke);

    // Left & right armrests
    final leftArm = RRect.fromRectAndRadius(Rect.fromLTWH(1, 14, 5, h - 22), const Radius.circular(3));
    final rightArm = RRect.fromRectAndRadius(Rect.fromLTWH(w - 6, 14, 5, h - 22), const Radius.circular(3));
    canvas.drawRRect(leftArm, fill);
    canvas.drawRRect(leftArm, stroke);
    canvas.drawRRect(rightArm, fill);
    canvas.drawRRect(rightArm, stroke);
  }

  @override
  bool shouldRepaint(covariant _TopDownSeatPainter oldDelegate) =>
      oldDelegate.fillColor != fillColor || oldDelegate.borderColor != borderColor;
}
