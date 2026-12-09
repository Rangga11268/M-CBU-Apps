import 'package:flutter/material.dart';
import '../../core/theme/app_colors.dart';
import '../../core/widgets/mcbu_app_bar.dart';
import '../../core/widgets/seat_painter.dart';

class SeatSelectionScreen extends StatefulWidget {
  const SeatSelectionScreen({
    super.key,
    required this.routeTitle,
    required this.maxSeats,
    this.busClass = 'AC Bisnis 2-2',
  });

  final String routeTitle;
  final int maxSeats;
  final String busClass;

  @override
  State<SeatSelectionScreen> createState() => _SeatSelectionScreenState();
}

class _SeatSelectionScreenState extends State<SeatSelectionScreen> {
  final Set<String> _selectedSeats = {};
  final Set<String> _occupiedSeats = {'1B', '2C', '4A'};
  final Set<String> _femaleSeats = {'3A', '3B'};

  void _toggleSeat(String seat) {
    setState(() {
      if (_selectedSeats.contains(seat)) {
        _selectedSeats.remove(seat);
      } else if (_selectedSeats.length < widget.maxSeats) {
        _selectedSeats.add(seat);
      }
    });
  }

  SeatState _stateFor(String seat) {
    if (_selectedSeats.contains(seat)) return SeatState.selected;
    if (_femaleSeats.contains(seat)) return SeatState.female;
    if (_occupiedSeats.contains(seat)) return SeatState.occupied;
    return SeatState.available;
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: McbuAppBar(title: widget.routeTitle),
      body: Column(
        children: [
          Container(
            padding: const EdgeInsets.symmetric(vertical: 12, horizontal: 16),
            color: AppColors.surface,
            child: const Row(
              mainAxisAlignment: MainAxisAlignment.spaceAround,
              children: [
                _LegendDot(color: AppColors.seatAvailable, label: 'Kosong', border: true),
                _LegendDot(color: AppColors.seatOccupied, label: 'Terisi'),
                _LegendDot(color: AppColors.seatFemale, label: 'Wanita'),
                _LegendDot(color: AppColors.seatSelected, label: 'Dipilih'),
              ],
            ),
          ),
          Expanded(
            child: ListView.builder(
              padding: const EdgeInsets.all(20),
              itemCount: widget.busClass.contains('2-3') ? 11 : 10,
              itemBuilder: (context, rowIdx) {
                final row = rowIdx + 1;
                final is23 = widget.busClass.contains('2-3');
                return Padding(
                  padding: const EdgeInsets.only(bottom: 12),
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      TopDownSeatWidget(seatNumber: '${row}A', state: _stateFor('${row}A'), onTap: () => _toggleSeat('${row}A')),
                      const SizedBox(width: 6),
                      TopDownSeatWidget(seatNumber: '${row}B', state: _stateFor('${row}B'), onTap: () => _toggleSeat('${row}B')),
                      SizedBox(width: is23 ? 20 : 36),
                      TopDownSeatWidget(seatNumber: '${row}C', state: _stateFor('${row}C'), onTap: () => _toggleSeat('${row}C')),
                      const SizedBox(width: 6),
                      TopDownSeatWidget(seatNumber: '${row}D', state: _stateFor('${row}D'), onTap: () => _toggleSeat('${row}D')),
                      if (is23) ...[
                        const SizedBox(width: 6),
                        TopDownSeatWidget(seatNumber: '${row}E', state: _stateFor('${row}E'), onTap: () => _toggleSeat('${row}E')),
                      ],
                    ],
                  ),
                );
              },
            ),
          ),
          Container(
            padding: const EdgeInsets.all(16),
            decoration: const BoxDecoration(
              color: AppColors.surface,
              border: Border(top: BorderSide(color: AppColors.border)),
            ),
            child: SizedBox(
              width: double.infinity,
              height: 48,
              child: FilledButton(
                onPressed: _selectedSeats.isEmpty
                    ? null
                    : () {
                        ScaffoldMessenger.of(context).showSnackBar(
                          SnackBar(content: Text('Kursi dipilih: ${_selectedSeats.join(', ')} (Kunci 15 menit)')),
                        );
                      },
                style: FilledButton.styleFrom(
                  backgroundColor: AppColors.accent,
                  foregroundColor: Colors.white,
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                ),
                child: Text(
                  _selectedSeats.isEmpty ? 'Pilih Kursi' : 'Selanjutnya (${_selectedSeats.join(', ')})',
                  style: const TextStyle(fontWeight: FontWeight.w700),
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }
}

class _LegendDot extends StatelessWidget {
  const _LegendDot({required this.color, required this.label, this.border = false});

  final Color color;
  final String label;
  final bool border;

  @override
  Widget build(BuildContext context) {
    return Row(
      children: [
        Container(
          width: 14,
          height: 14,
          decoration: BoxDecoration(
            color: color,
            borderRadius: BorderRadius.circular(4),
            border: border ? Border.all(color: AppColors.textSecondary) : null,
          ),
        ),
        const SizedBox(width: 6),
        Text(label, style: const TextStyle(fontSize: 12)),
      ],
    );
  }
}
