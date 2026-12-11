import 'package:flutter/material.dart';
import '../../core/theme/app_colors.dart';
import '../../core/widgets/mcbu_app_bar.dart';
import '../seat_selection/seat_selection_screen.dart';

class ScheduleSearchScreen extends StatefulWidget {
  const ScheduleSearchScreen({
    super.key,
    this.origin,
    this.destination,
    this.passengerCount = 1,
  });

  final String? origin;
  final String? destination;
  final int passengerCount;

  @override
  State<ScheduleSearchScreen> createState() => _ScheduleSearchScreenState();
}

class _ScheduleSearchScreenState extends State<ScheduleSearchScreen> {
  int _selectedDayOffset = 0;
  String _brandFilter = 'Semua';
  String _classFilter = 'Semua';
  bool _sortByLowestPrice = true;
  final _searchCtrl = TextEditingController();

  @override
  void dispose() {
    _searchCtrl.dispose();
    super.dispose();
  }

  static const _sampleSchedules = [
    ('MGI', 'MGI-01', '06:00', '09:00', 'AC Bisnis 2-2', 95000, 12),
    ('MGI', 'MGI-02', '09:00', '12:00', 'AC Bisnis 2-2', 95000, 8),
    ('CBU', 'CBU-01', '13:00', '16:30', 'AC Bisnis 2-2', 100000, 15),
    ('CBU', 'CBU-02', '17:00', '20:30', 'AC Ekonomi 2-3', 85000, 22),
  ];

  Future<void> _openFilterSheet() async {
    await showModalBottomSheet<void>(
      context: context,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(24))),
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setModalState) => Padding(
          padding: const EdgeInsets.all(20),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text('Filter & Urutkan', style: TextStyle(fontSize: 17, fontWeight: FontWeight.w800, color: AppColors.primary)),
              const SizedBox(height: 16),
              const Text('Operator PO', style: TextStyle(fontSize: 13, fontWeight: FontWeight.w700)),
              const SizedBox(height: 8),
              Wrap(
                spacing: 8,
                children: ['Semua', 'MGI', 'CBU'].map((b) {
                  final active = _brandFilter == b;
                  return ChoiceChip(
                    label: Text(b == 'Semua' ? 'Semua PO' : b),
                    selected: active,
                    selectedColor: AppColors.primary,
                    checkmarkColor: Colors.white,
                    labelStyle: TextStyle(color: active ? Colors.white : AppColors.textPrimary, fontWeight: FontWeight.w600),
                    onSelected: (_) {
                      setState(() => _brandFilter = b);
                      setModalState(() {});
                    },
                  );
                }).toList(),
              ),
              const SizedBox(height: 14),
              const Text('Kelas Bus', style: TextStyle(fontSize: 13, fontWeight: FontWeight.w700)),
              const SizedBox(height: 8),
              Wrap(
                spacing: 8,
                children: ['Semua', 'AC Bisnis 2-2', 'AC Ekonomi 2-3'].map((c) {
                  final active = _classFilter == c;
                  return ChoiceChip(
                    label: Text(c),
                    selected: active,
                    selectedColor: AppColors.primary,
                    checkmarkColor: Colors.white,
                    labelStyle: TextStyle(color: active ? Colors.white : AppColors.textPrimary, fontWeight: FontWeight.w600),
                    onSelected: (_) {
                      setState(() => _classFilter = c);
                      setModalState(() {});
                    },
                  );
                }).toList(),
              ),
              const SizedBox(height: 16),
              SwitchListTile(
                contentPadding: EdgeInsets.zero,
                title: const Text('Urutkan Harga Termurah', style: TextStyle(fontWeight: FontWeight.w600)),
                value: _sortByLowestPrice,
                activeTrackColor: AppColors.primary,
                onChanged: (v) {
                  setState(() => _sortByLowestPrice = v);
                  setModalState(() {});
                },
              ),
              const SizedBox(height: 12),
              SizedBox(
                width: double.infinity,
                height: 46,
                child: FilledButton(
                  onPressed: () => Navigator.of(ctx).pop(),
                  style: FilledButton.styleFrom(
                    backgroundColor: AppColors.accent,
                    foregroundColor: Colors.white,
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                  ),
                  child: const Text('Terapkan', style: TextStyle(fontWeight: FontWeight.w700)),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final q = _searchCtrl.text.trim().toLowerCase();
    final filtered = _sampleSchedules.where((s) {
      if (_brandFilter != 'Semua' && s.$1 != _brandFilter) return false;
      if (_classFilter != 'Semua' && s.$5 != _classFilter) return false;
      if (q.isNotEmpty) {
        final hay = '${s.$1} ${s.$2} ${s.$5} ${widget.origin ?? ''} ${widget.destination ?? ''}'.toLowerCase();
        if (!hay.contains(q)) return false;
      }
      return s.$7 >= widget.passengerCount;
    }).toList();

    if (_sortByLowestPrice) {
      filtered.sort((a, b) => a.$6.compareTo(b.$6));
    }

    final title = (widget.origin != null && widget.destination != null)
        ? '${widget.origin} → ${widget.destination}'
        : 'Semua Jadwal';

    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: McbuAppBar(title: title),
      body: Column(
        children: [
          // Modern Date Strip (Full-width proportional 5 columns)
          Container(
            color: AppColors.surface,
            padding: const EdgeInsets.fromLTRB(16, 12, 16, 8),
            child: Row(
              children: List.generate(5, (i) {
                final date = DateTime.now().add(Duration(days: i));
                final active = _selectedDayOffset == i;
                final dayLabel = i == 0 ? 'Hari Ini' : (i == 1 ? 'Besok' : 'H+$i');
                return Expanded(
                  child: GestureDetector(
                    onTap: () => setState(() => _selectedDayOffset = i),
                    child: AnimatedContainer(
                      duration: const Duration(milliseconds: 180),
                      margin: EdgeInsets.only(right: i < 4 ? 8 : 0),
                      padding: const EdgeInsets.symmetric(vertical: 10),
                      decoration: BoxDecoration(
                        color: active ? AppColors.primary : AppColors.background,
                        borderRadius: BorderRadius.circular(12),
                        border: Border.all(color: active ? AppColors.primary : AppColors.border, width: active ? 1.5 : 1),
                      ),
                      child: Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          Text(dayLabel, style: TextStyle(fontSize: 11, fontWeight: FontWeight.w600, color: active ? Colors.white70 : AppColors.textSecondary)),
                          const SizedBox(height: 2),
                          Text('${date.day}/${date.month}', style: TextStyle(fontSize: 13, fontWeight: FontWeight.w800, color: active ? Colors.white : AppColors.textPrimary)),
                        ],
                      ),
                    ),
                  ),
                );
              }),
            ),
          ),
          // Search Bar + Filter Modal Button
          Container(
            color: AppColors.surface,
            padding: const EdgeInsets.fromLTRB(16, 4, 16, 12),
            child: Row(
              children: [
                Expanded(
                  child: Container(
                    height: 44,
                    padding: const EdgeInsets.symmetric(horizontal: 12),
                    decoration: BoxDecoration(
                      color: AppColors.background,
                      borderRadius: BorderRadius.circular(12),
                      border: Border.all(color: AppColors.border),
                    ),
                    child: Row(
                      children: [
                        const Icon(Icons.search_rounded, size: 18, color: AppColors.textSecondary),
                        const SizedBox(width: 8),
                        Expanded(
                          child: TextField(
                            controller: _searchCtrl,
                            onChanged: (_) => setState(() {}),
                            style: const TextStyle(fontSize: 13),
                            decoration: const InputDecoration(
                              hintText: 'Cari armada, PO, atau kelas...',
                              hintStyle: TextStyle(fontSize: 13, color: AppColors.textSecondary),
                              border: InputBorder.none,
                              isDense: true,
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                ),
                const SizedBox(width: 10),
                InkWell(
                  onTap: _openFilterSheet,
                  borderRadius: BorderRadius.circular(12),
                  child: Container(
                    height: 44,
                    padding: const EdgeInsets.symmetric(horizontal: 14),
                    decoration: BoxDecoration(
                      color: (_brandFilter != 'Semua' || _classFilter != 'Semua')
                          ? AppColors.primary.withValues(alpha: 0.12)
                          : AppColors.background,
                      borderRadius: BorderRadius.circular(12),
                      border: Border.all(
                        color: (_brandFilter != 'Semua' || _classFilter != 'Semua') ? AppColors.primary : AppColors.border,
                      ),
                    ),
                    child: const Row(
                      children: [
                        Icon(Icons.tune_rounded, size: 18, color: AppColors.primary),
                        SizedBox(width: 6),
                        Text('Filter', style: TextStyle(fontSize: 13, fontWeight: FontWeight.w700, color: AppColors.primary)),
                      ],
                    ),
                  ),
                ),
              ],
            ),
          ),
          const Divider(height: 1),
          Expanded(
            child: ListView.separated(
              padding: const EdgeInsets.all(16),
              itemCount: filtered.length,
              separatorBuilder: (_, __) => const SizedBox(height: 12),
              itemBuilder: (_, i) {
                final (brand, fleet, dep, arr, busClass, price, seatsLeft) = filtered[i];
                final parts = dep.split(':');
                final now = DateTime.now();
                final depTime = DateTime(now.year, now.month, now.day, int.parse(parts[0]), int.parse(parts[1]))
                    .add(Duration(days: _selectedDayOffset));
                final isDeparted = depTime.isBefore(now);

                return Opacity(
                  opacity: isDeparted ? 0.65 : 1.0,
                  child: Container(
                  padding: const EdgeInsets.all(16),
                  decoration: BoxDecoration(
                    color: AppColors.surface,
                    borderRadius: BorderRadius.circular(18),
                    border: Border.all(color: AppColors.border),
                    boxShadow: [
                      BoxShadow(
                        color: Colors.black.withValues(alpha: 0.03),
                        blurRadius: 10,
                        offset: const Offset(0, 4),
                      ),
                    ],
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Row(
                            children: [
                              BrandBadge(brand: brand),
                              const SizedBox(width: 8),
                              Text('$fleet • $busClass', style: const TextStyle(fontSize: 12, color: AppColors.textSecondary, fontWeight: FontWeight.w600)),
                            ],
                          ),
                          Text(
                            isDeparted ? 'Sudah Berangkat' : 'Sisa $seatsLeft kursi',
                            style: TextStyle(
                              fontSize: 12,
                              color: isDeparted ? AppColors.textSecondary : AppColors.danger,
                              fontWeight: FontWeight.w700,
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 14),
                      Row(
                        children: [
                          Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(dep, style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w800)),
                              Text(widget.origin ?? (brand == 'MGI' ? 'Bandung' : 'Sumedang'), style: const TextStyle(fontSize: 11, color: AppColors.textSecondary)),
                            ],
                          ),
                          Expanded(
                            child: Padding(
                              padding: const EdgeInsets.symmetric(horizontal: 12),
                              child: Column(
                                children: [
                                  const Text('± 3j 00m', style: TextStyle(fontSize: 10, color: AppColors.textSecondary, fontWeight: FontWeight.w600)),
                                  const SizedBox(height: 4),
                                  Row(
                                    children: [
                                      const CircleAvatar(radius: 3, backgroundColor: AppColors.primary),
                                      Expanded(child: Container(height: 1.5, color: AppColors.border)),
                                      const Icon(Icons.directions_bus, size: 14, color: AppColors.accent),
                                      Expanded(child: Container(height: 1.5, color: AppColors.border)),
                                      const CircleAvatar(radius: 3, backgroundColor: AppColors.accent),
                                    ],
                                  ),
                                ],
                              ),
                            ),
                          ),
                          Column(
                            crossAxisAlignment: CrossAxisAlignment.end,
                            children: [
                              Text(arr, style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w800)),
                              Text(widget.destination ?? (brand == 'MGI' ? 'Bogor' : 'Kp. Rambutan'), style: const TextStyle(fontSize: 11, color: AppColors.textSecondary)),
                            ],
                          ),
                        ],
                      ),
                      const Divider(height: 22),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              const Text('Harga / kursi', style: TextStyle(fontSize: 11, color: AppColors.textSecondary)),
                              Text('Rp${price ~/ 1000}.000', style: const TextStyle(fontSize: 17, fontWeight: FontWeight.w800, color: AppColors.primary)),
                            ],
                          ),
                          FilledButton(
                            onPressed: isDeparted
                                ? null
                                : () {
                                    Navigator.of(context).push(
                                      MaterialPageRoute(
                                        builder: (_) => SeatSelectionScreen(
                                          routeTitle: '${widget.origin ?? (brand == 'MGI' ? 'Bandung' : 'Sumedang')} → ${widget.destination ?? (brand == 'MGI' ? 'Bogor' : 'Kp. Rambutan')} ($dep)',
                                          maxSeats: widget.passengerCount,
                                          busClass: busClass,
                                        ),
                                      ),
                                    );
                                  },
                            style: FilledButton.styleFrom(
                              backgroundColor: AppColors.accent,
                              foregroundColor: Colors.white,
                              padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 10),
                              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                            ),
                            child: Text(isDeparted ? 'Sudah Berangkat' : 'Pilih Kursi', style: const TextStyle(fontWeight: FontWeight.w700)),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
                );
              },
            ),
          ),
        ],
      ),
    );
  }
}
