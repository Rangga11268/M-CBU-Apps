import 'package:flutter/material.dart';
import '../../core/network/api_client.dart';
import '../../core/theme/app_colors.dart';
import '../../core/widgets/mcbu_app_bar.dart';
import '../../core/widgets/seat_painter.dart';
import '../checkout/checkout_screen.dart';

class SeatSelectionScreen extends StatefulWidget {
  const SeatSelectionScreen({
    super.key,
    required this.routeTitle,
    required this.maxSeats,
    this.busClass = 'AC Bisnis 2-2',
    this.scheduleId,
  });

  final String routeTitle;
  final int maxSeats;
  final String busClass;
  final int? scheduleId;

  @override
  State<SeatSelectionScreen> createState() => _SeatSelectionScreenState();
}

class _SeatSelectionScreenState extends State<SeatSelectionScreen> {
  final Set<String> _selectedSeats = {};
  final Set<String> _occupiedSeats = {};
  final Set<String> _femaleSeats = {};

  @override
  void initState() {
    super.initState();
    if (widget.scheduleId != null) {
      _loadOccupiedSeats();
    }
  }

  Future<void> _loadOccupiedSeats() async {
    try {
      final res = await ApiClient().get('/schedules/${widget.scheduleId}/seats');
      final list = (res['occupied_seats'] as List?) ?? [];
      if (!mounted) return;
      setState(() {
        _occupiedSeats.clear();
        _femaleSeats.clear();
        for (final item in list) {
          if (item is Map) {
            final seat = item['seat_number']?.toString();
            final gender = item['passenger_gender']?.toString();
            if (seat != null && seat.isNotEmpty) {
              if (gender == 'P') {
                _femaleSeats.add(seat);
              } else {
                _occupiedSeats.add(seat);
              }
            }
          }
        }
      });
    } catch (_) {
      // Abaikan jika gagal memuat, tetap tampilkan denah kursi
    }
  }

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
    final is23 = widget.busClass.contains('2-3');
    final rows = is23 ? 11 : 10;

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
            child: SingleChildScrollView(
              padding: const EdgeInsets.all(16),
              child: Container(
                padding: const EdgeInsets.fromLTRB(16, 18, 16, 20),
                decoration: BoxDecoration(
                  color: AppColors.surface,
                  borderRadius: const BorderRadius.vertical(top: Radius.circular(36), bottom: Radius.circular(18)),
                  border: Border.all(color: AppColors.border, width: 2),
                ),
                child: Column(
                  children: [
                    // Depan Bus: Pintu Depan (kiri) & Supir (kanan)
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                          decoration: BoxDecoration(
                            color: AppColors.background,
                            borderRadius: BorderRadius.circular(8),
                            border: Border.all(color: AppColors.border),
                          ),
                          child: const Text('Pintu', style: TextStyle(fontSize: 11, fontWeight: FontWeight.w700, color: AppColors.textSecondary)),
                        ),
                        const Row(
                          children: [
                            Icon(Icons.album_outlined, size: 22, color: AppColors.primary),
                            SizedBox(width: 4),
                            Text('Supir', style: TextStyle(fontSize: 11, fontWeight: FontWeight.w700, color: AppColors.primary)),
                          ],
                        ),
                      ],
                    ),
                    const Divider(height: 24),
                    ...List.generate(is23 ? 10 : rows, (rowIdx) {
                      final row = rowIdx + 1;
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
                    }),
                    if (is23)
                      Padding(
                        padding: const EdgeInsets.only(bottom: 12),
                        child: Row(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: ['A', 'B', 'C', 'D', 'E', 'F'].map((col) {
                            final seat = '11$col';
                            return Padding(
                              padding: EdgeInsets.only(right: col == 'F' ? 0 : 4),
                              child: TopDownSeatWidget(seatNumber: seat, state: _stateFor(seat), onTap: () => _toggleSeat(seat)),
                            );
                          }).toList(),
                        ),
                      ),
                    const Divider(height: 20),
                    // Belakang Bus: Toilet (untuk AC Bisnis 2-2) & Pintu Belakang
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        if (!is23)
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                            decoration: BoxDecoration(
                              color: AppColors.background,
                              borderRadius: BorderRadius.circular(8),
                              border: Border.all(color: AppColors.border),
                            ),
                            child: const Text('Toilet', style: TextStyle(fontSize: 11, fontWeight: FontWeight.w700, color: AppColors.textSecondary)),
                          )
                        else
                          const SizedBox.shrink(),
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
                          decoration: BoxDecoration(
                            color: AppColors.background,
                            borderRadius: BorderRadius.circular(8),
                            border: Border.all(color: AppColors.border),
                          ),
                          child: const Text('Pintu Belakang', style: TextStyle(fontSize: 11, fontWeight: FontWeight.w700, color: AppColors.textSecondary)),
                        ),
                      ],
                    ),
                  ],
                ),
              ),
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
                        Navigator.of(context).push(
                          MaterialPageRoute(
                            builder: (_) => CheckoutScreen(
                              routeTitle: widget.routeTitle,
                              seats: _selectedSeats.toList(),
                              busClass: widget.busClass,
                            ),
                          ),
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
