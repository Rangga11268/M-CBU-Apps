import 'package:flutter/material.dart';
import '../../core/theme/app_colors.dart';
import '../../core/widgets/duotone_icons.dart';
import '../seat_selection/seat_selection_screen.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({super.key});

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  String _origin = 'Bandung';
  String _destination = 'Bogor';
  int _passengerCount = 1;
  bool _isRoundTrip = false;

  void _swapCities() {
    setState(() {
      final temp = _origin;
      _origin = _destination;
      _destination = temp;
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.background,
      body: CustomScrollView(
        slivers: [
          SliverToBoxAdapter(
            child: Container(
              padding: const EdgeInsets.fromLTRB(20, 52, 20, 24),
              decoration: const BoxDecoration(
                gradient: LinearGradient(
                  colors: [AppColors.primary, AppColors.primaryDark],
                  begin: Alignment.topLeft,
                  end: Alignment.bottomRight,
                ),
                borderRadius: BorderRadius.vertical(bottom: Radius.circular(24)),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text(
                        'M-CBU Apps',
                        style: TextStyle(color: Colors.white, fontSize: 20, fontWeight: FontWeight.w800),
                      ),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                        decoration: BoxDecoration(
                          color: AppColors.accent,
                          borderRadius: BorderRadius.circular(20),
                        ),
                        child: const Text(
                          'MGI • CBU',
                          style: TextStyle(color: AppColors.textPrimary, fontSize: 12, fontWeight: FontWeight.w700),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 16),
                  const Text(
                    'Kejar Tiketmu Tanpa Antrian!',
                    style: TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.w600),
                  ),
                ],
              ),
            ),
          ),
          SliverPadding(
            padding: const EdgeInsets.all(16),
            sliver: SliverList(
              delegate: SliverChildListDelegate([
                // Search Card
                Container(
                  padding: const EdgeInsets.all(16),
                  decoration: BoxDecoration(
                    color: AppColors.surface,
                    borderRadius: BorderRadius.circular(16),
                    border: Border.all(color: AppColors.border),
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        children: [
                          Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                const Text('Asal', style: TextStyle(fontSize: 12, color: AppColors.textSecondary)),
                                Text(_origin, style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w700)),
                                const Divider(height: 20),
                                const Text('Tujuan', style: TextStyle(fontSize: 12, color: AppColors.textSecondary)),
                                Text(_destination, style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w700)),
                              ],
                            ),
                          ),
                          IconButton.filled(
                            onPressed: _swapCities,
                            style: IconButton.styleFrom(backgroundColor: AppColors.accent),
                            icon: const Icon(Icons.swap_vert, color: AppColors.textPrimary),
                          ),
                        ],
                      ),
                      const SizedBox(height: 12),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          const Text('Pulang-Pergi', style: TextStyle(fontWeight: FontWeight.w600)),
                          Switch(
                            value: _isRoundTrip,
                            activeTrackColor: AppColors.primary,
                            onChanged: (v) => setState(() => _isRoundTrip = v),
                          ),
                        ],
                      ),
                      const SizedBox(height: 8),
                      const Text('Jumlah Penumpang', style: TextStyle(fontSize: 12, color: AppColors.textSecondary)),
                      const SizedBox(height: 8),
                      Row(
                        children: [1, 2, 3, 4].map((count) {
                          final active = _passengerCount == count;
                          return Padding(
                            padding: const EdgeInsets.only(right: 8),
                            child: ChoiceChip(
                              label: Text('$count'),
                              selected: active,
                              selectedColor: AppColors.primary,
                              labelStyle: TextStyle(
                                color: active ? Colors.white : AppColors.textPrimary,
                                fontWeight: FontWeight.w700,
                              ),
                              onSelected: (_) => setState(() => _passengerCount = count),
                            ),
                          );
                        }).toList(),
                      ),
                      const SizedBox(height: 16),
                      SizedBox(
                        width: double.infinity,
                        height: 48,
                        child: FilledButton.icon(
                          onPressed: () {
                            Navigator.of(context).push(
                              MaterialPageRoute(
                                builder: (_) => SeatSelectionScreen(
                                  routeTitle: '$_origin → $_destination',
                                  maxSeats: _passengerCount,
                                ),
                              ),
                            );
                          },
                          style: FilledButton.styleFrom(
                            backgroundColor: AppColors.accent,
                            foregroundColor: AppColors.textPrimary,
                            shape: const StadiumBorder(),
                          ),
                          icon: const Icon(Icons.search),
                          label: const Text('Cari Tiket', style: TextStyle(fontWeight: FontWeight.w700)),
                        ),
                      ),
                    ],
                  ),
                ),
                const SizedBox(height: 20),
                const Text('Udah Coba?', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w700, color: AppColors.primary)),
                const SizedBox(height: 12),
                const Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    _ServiceItem(type: DuotoneMenuType.refund, label: 'Pembatalan'),
                    _ServiceItem(type: DuotoneMenuType.fleet, label: 'Info Armada'),
                    _ServiceItem(type: DuotoneMenuType.counter, label: 'Loket'),
                    _ServiceItem(type: DuotoneMenuType.route, label: 'Info Trayek'),
                    _ServiceItem(type: DuotoneMenuType.voucher, label: 'Voucher'),
                  ],
                ),
              ]),
            ),
          ),
        ],
      ),
    );
  }
}

class _ServiceItem extends StatelessWidget {
  const _ServiceItem({required this.type, required this.label});

  final DuotoneMenuType type;
  final String label;

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        DuotoneMenuIcon(type: type, size: 42),
        const SizedBox(height: 6),
        Text(label, style: const TextStyle(fontSize: 11, fontWeight: FontWeight.w600)),
      ],
    );
  }
}
