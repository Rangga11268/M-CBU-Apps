import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import '../../core/network/api_client.dart';
import '../../core/theme/app_colors.dart';
import '../../core/widgets/mcbu_app_bar.dart';
import 'schedule_search_screen.dart';

class FleetInfoScreen extends StatefulWidget {
  const FleetInfoScreen({super.key});

  @override
  State<FleetInfoScreen> createState() => _FleetInfoScreenState();
}

class _FleetInfoScreenState extends State<FleetInfoScreen> {
  String _brandFilter = 'Semua';

  static const _fleets = [
    ('MGI', 'MGI-01', 'D 7501 AA', 'AC Bisnis 2-2', '40 Kursi', 'AC, Reclining Seat, USB, Bagasi'),
    ('CBU', 'CBU-01', 'D 7601 BB', 'AC Bisnis 2-2', '40 Kursi', 'AC, Toilet, Reclining Seat, Power Outlet'),
    ('CBU', 'CBU-02', 'E 7702 CC', 'AC Ekonomi 2-3', '55 Kursi', 'AC, Bagasi'),
  ];

  @override
  Widget build(BuildContext context) {
    final filtered = _fleets.where((f) => _brandFilter == 'Semua' || f.$1 == _brandFilter).toList();

    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: const McbuAppBar(title: 'Info Armada', showNotification: false),
      body: Column(
        children: [
          Container(
            color: AppColors.surface,
            padding: const EdgeInsets.all(12),
            child: Row(
              children: ['Semua', 'MGI', 'CBU'].map((b) {
                final active = _brandFilter == b;
                return Expanded(
                  child: Padding(
                    padding: EdgeInsets.only(right: b == 'CBU' ? 0 : 8),
                    child: ChoiceChip(
                      label: Center(child: Text(b == 'Semua' ? 'Semua PO' : b)),
                      selected: active,
                      selectedColor: AppColors.primary,
                      showCheckmark: false,
                      labelStyle: TextStyle(
                        color: active ? Colors.white : AppColors.textPrimary,
                        fontWeight: FontWeight.w700,
                        fontSize: 12,
                      ),
                      onSelected: (_) => setState(() => _brandFilter = b),
                    ),
                  ),
                );
              }).toList(),
            ),
          ),
          Expanded(
            child: ListView.separated(
              padding: const EdgeInsets.all(16),
              itemCount: filtered.length,
              separatorBuilder: (_, __) => const SizedBox(height: 12),
              itemBuilder: (_, i) {
                final (brand, code, plate, busClass, seats, facilities) = filtered[i];
                final facilityList = facilities.split(',').map((e) => e.trim()).toList();
                return InkWell(
                  onTap: () => Navigator.of(context).push(
                    MaterialPageRoute(
                      builder: (_) => FleetDetailScreen(
                        brand: brand,
                        code: code,
                        plate: plate,
                        busClass: busClass,
                        seats: seats,
                        facilities: facilities,
                      ),
                    ),
                  ),
                  borderRadius: BorderRadius.circular(16),
                  child: Container(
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
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Row(
                              children: [
                                BrandBadge(brand: brand),
                                const SizedBox(width: 8),
                                Text(code, style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w800, color: AppColors.primary)),
                              ],
                            ),
                            Text(plate, style: const TextStyle(fontSize: 12, color: AppColors.textSecondary, fontWeight: FontWeight.w600)),
                          ],
                        ),
                        const SizedBox(height: 8),
                        Text('$busClass • $seats', style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w700)),
                        const SizedBox(height: 8),
                        Wrap(
                          spacing: 6,
                          runSpacing: 6,
                          children: facilityList
                              .map((f) => Container(
                                    padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                                    decoration: BoxDecoration(
                                      color: AppColors.background,
                                      borderRadius: BorderRadius.circular(6),
                                      border: Border.all(color: AppColors.border),
                                    ),
                                    child: Text(f, style: const TextStyle(fontSize: 11, fontWeight: FontWeight.w600)),
                                  ))
                              .toList(),
                        ),
                        const SizedBox(height: 10),
                        const Text('Lihat detail armada ›', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w700, color: AppColors.accent)),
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

class CounterListScreen extends StatefulWidget {
  const CounterListScreen({super.key});

  @override
  State<CounterListScreen> createState() => _CounterListScreenState();
}

class _CounterListScreenState extends State<CounterListScreen> {
  String _brandFilter = 'Semua';
  List<(String, String, String, String, String)> _apiCounters = [];

  static const _counters = [
    ('MGI', 'Terminal Leuwipanjang', 'Jl. Soekarno-Hatta, Bandung', '04:00 – 20:30 WIB', '022-7814665'),
    ('MGI', 'Terminal Baranangsiang', 'Jl. Pajajaran, Bogor', '05:00 – 21:00 WIB', '0251-8321000'),
    ('CBU', 'Terminal Ciakar Sumedang', 'Jl. Prabu Gajah Agung, Sumedang', '05:00 – 23:00 WIB', '0261-201234'),
    ('MGI', 'Terminal Palabuhanratu', 'Jl. Siliwangi, Sukabumi', '04:00 – 17:30 WIB', '0266-431222'),
    ('CBU', 'Terminal Cikarang', 'Jl. RE Martadinata, Bekasi', '05:00 – 18:00 WIB', '021-8901122'),
  ];

  @override
  void initState() {
    super.initState();
    _loadStops();
  }

  Future<void> _loadStops() async {
    try {
      final res = await ApiClient().get('/stops');
      final list = (res['data'] as List? ?? []).cast<Map<String, dynamic>>();
      if (mounted && list.isNotEmpty) {
        setState(() {
          _apiCounters = list.map((s) {
            final brand = s['brand']?.toString() ?? 'MGI';
            final name = s['name']?.toString() ?? s['stop_name']?.toString() ?? '-';
            final city = s['city']?.toString() ?? '-';
            final address = s['address']?.toString();
            final loc = (address != null && address.isNotEmpty) ? '$address • $city' : city;
            final hours = s['open_hours']?.toString() ?? '04:00 – 22:00 WIB';
            final phone = s['phone']?.toString() ?? '+62 851-9590-9137';
            return (brand, name, loc, hours, phone);
          }).toList();
        });
      }
    } catch (_) {}
  }

  @override
  Widget build(BuildContext context) {
    final source = _apiCounters.isNotEmpty ? _apiCounters : _counters;
    final filtered = source.where((c) => _brandFilter == 'Semua' || c.$1 == _brandFilter).toList();

    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: const McbuAppBar(title: 'Info Loket & Agen', showNotification: false),
      body: Column(
        children: [
          Container(
            color: AppColors.surface,
            padding: const EdgeInsets.all(12),
            child: Row(
              children: ['Semua', 'MGI', 'CBU'].map((b) {
                final active = _brandFilter == b;
                return Expanded(
                  child: Padding(
                    padding: EdgeInsets.only(right: b == 'CBU' ? 0 : 8),
                    child: ChoiceChip(
                      label: Center(child: Text(b == 'Semua' ? 'Semua PO' : b)),
                      selected: active,
                      selectedColor: AppColors.primary,
                      showCheckmark: false,
                      labelStyle: TextStyle(
                        color: active ? Colors.white : AppColors.textPrimary,
                        fontWeight: FontWeight.w700,
                        fontSize: 12,
                      ),
                      onSelected: (_) => setState(() => _brandFilter = b),
                    ),
                  ),
                );
              }).toList(),
            ),
          ),
          Expanded(
            child: ListView.separated(
              padding: const EdgeInsets.all(16),
              itemCount: filtered.length,
              separatorBuilder: (_, __) => const SizedBox(height: 12),
              itemBuilder: (_, i) {
                final (brand, name, address, hours, phone) = filtered[i];
                return Container(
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
                          BrandBadge(brand: brand),
                          const SizedBox(width: 8),
                          Expanded(child: Text(name, style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w700))),
                        ],
                      ),
                      const SizedBox(height: 8),
                      Text(address, style: const TextStyle(fontSize: 13, color: AppColors.textSecondary)),
                      const SizedBox(height: 4),
                      Text('Jam Operasional: $hours', style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w600, color: AppColors.primary)),
                      const SizedBox(height: 4),
                      Text('Telepon: $phone', style: const TextStyle(fontSize: 12, color: AppColors.textSecondary)),
                      const Divider(height: 20),
                      Row(
                        children: [
                          Expanded(
                            child: OutlinedButton.icon(
                              onPressed: () {
                                Clipboard.setData(ClipboardData(text: address));
                                ScaffoldMessenger.of(context).showSnackBar(
                                  const SnackBar(content: Text('Alamat loket disalin')),
                                );
                              },
                              style: OutlinedButton.styleFrom(
                                foregroundColor: AppColors.primary,
                                side: const BorderSide(color: AppColors.primary),
                                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                              ),
                              icon: const Icon(Icons.copy_rounded, size: 16),
                              label: const Text('Salin Alamat', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w700)),
                            ),
                          ),
                          const SizedBox(width: 10),
                          Expanded(
                            child: FilledButton.icon(
                              onPressed: () => Navigator.of(context).push(
                                MaterialPageRoute(builder: (_) => const ScheduleSearchScreen()),
                              ),
                              style: FilledButton.styleFrom(
                                backgroundColor: AppColors.accent,
                                foregroundColor: Colors.white,
                                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                              ),
                              icon: const Icon(Icons.schedule_rounded, size: 16),
                              label: const Text('Lihat Jadwal', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w700)),
                            ),
                          ),
                        ],
                      ),
                    ],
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

class FleetDetailScreen extends StatelessWidget {
  const FleetDetailScreen({
    super.key,
    required this.brand,
    required this.code,
    required this.plate,
    required this.busClass,
    required this.seats,
    required this.facilities,
  });

  final String brand;
  final String code;
  final String plate;
  final String busClass;
  final String seats;
  final String facilities;

  @override
  Widget build(BuildContext context) {
    final facilityList = facilities.split(',').map((e) => e.trim()).toList();
    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: McbuAppBar(title: 'Detail Armada $code', showNotification: false),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          Container(
            padding: const EdgeInsets.all(18),
            decoration: BoxDecoration(
              color: AppColors.surface,
              borderRadius: BorderRadius.circular(16),
              border: Border.all(color: AppColors.border),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    BrandBadge(brand: brand),
                    Text(plate, style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w700, color: AppColors.textSecondary)),
                  ],
                ),
                const SizedBox(height: 12),
                Text('$code • $busClass', style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w800, color: AppColors.primary)),
                const SizedBox(height: 4),
                Text('Kapasitas: $seats', style: const TextStyle(fontSize: 13, color: AppColors.textSecondary)),
                const Divider(height: 24),
                const Text('Fasilitas Kabin', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w700)),
                const SizedBox(height: 10),
                Wrap(
                  spacing: 8,
                  runSpacing: 8,
                  children: facilityList
                      .map((f) => Container(
                            padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                            decoration: BoxDecoration(
                              color: AppColors.background,
                              borderRadius: BorderRadius.circular(8),
                              border: Border.all(color: AppColors.border),
                            ),
                            child: Text(f, style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w600)),
                          ))
                      .toList(),
                ),
              ],
            ),
          ),
          const SizedBox(height: 16),
          SizedBox(
            height: 48,
            child: FilledButton(
              onPressed: () => Navigator.of(context).push(
                MaterialPageRoute(builder: (_) => const ScheduleSearchScreen()),
              ),
              style: FilledButton.styleFrom(
                backgroundColor: AppColors.accent,
                foregroundColor: Colors.white,
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              ),
              child: const Text('Lihat Jadwal Armada', style: TextStyle(fontWeight: FontWeight.w700)),
            ),
          ),
        ],
      ),
    );
  }
}
