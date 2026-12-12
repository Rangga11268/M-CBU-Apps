import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import '../../core/auth/auth_state.dart';
import '../../core/network/api_client.dart';
import '../../core/theme/app_colors.dart';
import '../../core/widgets/duotone_icons.dart';
import '../../core/widgets/mcbu_app_bar.dart';
import '../profile/voucher_screen.dart';
import '../seat_selection/seat_selection_screen.dart';
import '../tickets/tickets_screen.dart';
import 'info_pages.dart';
import 'schedule_search_screen.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({super.key});

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  static const _cities = [
    'Bandung',
    'Bogor',
    'Cileungsi',
    'Depok',
    'Cibinong',
    'Leuwiliang',
    'Sukabumi',
    'Garut',
    'Pelabuhan Ratu',
    'Sumber',
    'Cikarang',
    'Sumedang',
    'Bekasi',
    'Kp. Rambutan',
    'Wado',
  ];

  String _origin = 'Bandung';
  String _destination = 'Bogor';
  DateTime _departureDate = DateTime.now();
  int _passengerCount = 1;
  bool _isRoundTrip = false;
  List<Map<String, dynamic>> _promos = [];
  List<Map<String, dynamic>> _popularSchedules = [];
  bool _loadingSchedules = true;
  List<(String, String, String)> _recentRoutes = [
    ('MGI', 'Bandung', 'Bogor'),
    ('CBU', 'Sumedang', 'Kp. Rambutan'),
  ];

  @override
  void initState() {
    super.initState();
    _loadPromos();
    _loadPopularSchedules();
  }

  Future<void> _loadPopularSchedules() async {
    try {
      final res = await ApiClient().get('/schedules');
      final list = (res['data'] as List? ?? []).map((e) => Map<String, dynamic>.from(e as Map)).toList();
      if (mounted && list.isNotEmpty) {
        setState(() => _popularSchedules = list.take(3).toList());
      }
    } catch (_) {
    } finally {
      if (mounted) setState(() => _loadingSchedules = false);
    }
  }

  Future<void> _loadPromos() async {
    try {
      final res = await ApiClient().get('/promos');
      final list = (res['data'] as List? ?? []).cast<Map<String, dynamic>>();
      if (mounted && list.isNotEmpty) {
        setState(() => _promos = list);
      }
    } catch (_) {
      // Fallback ke promo default jika offline
    }
  }

  void _swapCities() {
    setState(() {
      final temp = _origin;
      _origin = _destination;
      _destination = temp;
    });
  }

  Future<void> _pickCity({required bool isOrigin}) async {
    final selected = await showModalBottomSheet<String>(
      context: context,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (ctx) => ListView.separated(
        padding: const EdgeInsets.symmetric(vertical: 12),
        itemCount: _cities.length,
        separatorBuilder: (_, __) => const Divider(height: 1),
        itemBuilder: (_, i) {
          final city = _cities[i];
          return ListTile(
            leading: Icon(Icons.location_on_outlined, color: isOrigin ? AppColors.accent : AppColors.primary),
            title: Text(city, style: const TextStyle(fontWeight: FontWeight.w600)),
            onTap: () => Navigator.of(ctx).pop(city),
          );
        },
      ),
    );
    if (selected != null && mounted) {
      setState(() {
        if (isOrigin) {
          _origin = selected;
        } else {
          _destination = selected;
        }
      });
    }
  }

  Future<void> _pickDate() async {
    final picked = await showDatePicker(
      context: context,
      initialDate: _departureDate,
      firstDate: DateTime.now(),
      lastDate: DateTime.now().add(const Duration(days: 60)),
    );
    if (picked != null && mounted) {
      setState(() => _departureDate = picked);
    }
  }

  String get _formattedDate {
    final now = DateTime.now();
    if (_departureDate.year == now.year && _departureDate.month == now.month && _departureDate.day == now.day) {
      return 'Hari Ini';
    }
    final tomorrow = now.add(const Duration(days: 1));
    if (_departureDate.year == tomorrow.year && _departureDate.month == tomorrow.month && _departureDate.day == tomorrow.day) {
      return 'Besok';
    }
    return '${_departureDate.day}/${_departureDate.month}/${_departureDate.year}';
  }

  @override
  Widget build(BuildContext context) {
    final userName = authState.userName ?? 'Penumpang';

    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle.light,
      child: Scaffold(
        backgroundColor: AppColors.background,
        body: CustomScrollView(
          slivers: [
            // Header Hijau Botol + Floating Card
            SliverToBoxAdapter(
              child: Stack(
                clipBehavior: Clip.none,
                children: [
                  Container(
                    width: double.infinity,
                    padding: const EdgeInsets.fromLTRB(20, 50, 20, 78),
                    decoration: const BoxDecoration(
                      gradient: LinearGradient(
                        colors: [Color(0xFF0E6444), AppColors.primary, AppColors.primaryDark],
                        begin: Alignment.topLeft,
                        end: Alignment.bottomRight,
                      ),
                      borderRadius: BorderRadius.vertical(bottom: Radius.circular(28)),
                    ),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Row(
                              children: [
                                Container(
                                  padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                                  decoration: BoxDecoration(color: Colors.white, borderRadius: BorderRadius.circular(8)),
                                  child: Row(
                                    children: [
                                      Image.asset('assets/images/mgi-logo.png', height: 16, fit: BoxFit.contain),
                                      const SizedBox(width: 6),
                                      Image.asset('assets/images/cbu-logo.png', height: 16, fit: BoxFit.contain),
                                    ],
                                  ),
                                ),
                                const SizedBox(width: 10),
                                const Text(
                                  'M-CBU Apps',
                                  style: TextStyle(color: Colors.white, fontSize: 18, fontWeight: FontWeight.w800),
                                ),
                              ],
                            ),
                            InkWell(
                              onTap: () => showCsSupportSheet(context),
                              borderRadius: BorderRadius.circular(20),
                              child: Container(
                                padding: const EdgeInsets.all(8),
                                decoration: const BoxDecoration(color: Colors.white, shape: BoxShape.circle),
                                child: const Icon(Icons.support_agent, color: AppColors.primary, size: 20),
                              ),
                            ),
                          ],
                        ),
                        const SizedBox(height: 6),
                        Text('Hai, $userName', style: const TextStyle(color: Colors.white70, fontSize: 13)),
                        const SizedBox(height: 16),
                        const Row(
                          children: [
                            Expanded(
                              child: Text(
                                'Perjalanan nyaman antar kota!\nPesan tiketnya sekarang.',
                                style: TextStyle(color: Colors.white, fontSize: 15, fontWeight: FontWeight.w700, height: 1.35),
                              ),
                            ),
                            DuotoneMenuIcon(type: DuotoneMenuType.fleet, size: 48),
                          ],
                        ),
                      ],
                    ),
                  ),
                  // Floating "Mau Kemana Nih?" Card
                  Padding(
                    padding: const EdgeInsets.fromLTRB(16, 178, 16, 0),
                    child: Container(
                      padding: const EdgeInsets.all(16),
                      decoration: BoxDecoration(
                        color: AppColors.surface,
                        borderRadius: BorderRadius.circular(18),
                        boxShadow: [
                          BoxShadow(
                            color: Colors.black.withValues(alpha: 0.06),
                            blurRadius: 16,
                            offset: const Offset(0, 6),
                          ),
                        ],
                      ),
                      child: Column(
                        children: [
                          Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              const Text(
                                'Mau Kemana Nih?',
                                style: TextStyle(fontSize: 16, fontWeight: FontWeight.w800, color: AppColors.primary),
                              ),
                              FilledButton.icon(
                                onPressed: () {
                                  Navigator.of(context).push(
                                    MaterialPageRoute(
                                      builder: (_) => ScheduleSearchScreen(
                                        origin: _origin,
                                        destination: _destination,
                                        passengerCount: _passengerCount,
                                      ),
                                    ),
                                  );
                                },
                                style: FilledButton.styleFrom(
                                  backgroundColor: AppColors.accent,
                                  foregroundColor: Colors.white,
                                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                                  padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
                                ),
                                icon: const Icon(Icons.search, size: 18),
                                label: const Text('Cari Tiket', style: TextStyle(fontWeight: FontWeight.w700)),
                              ),
                            ],
                          ),
                          const Divider(height: 20),
                          Row(
                            children: [
                              Column(
                                children: [
                                  const Icon(Icons.circle, size: 10, color: AppColors.accent),
                                  Container(width: 1.5, height: 28, color: AppColors.border, margin: const EdgeInsets.symmetric(vertical: 4)),
                                  const Icon(Icons.location_on, size: 14, color: AppColors.primary),
                                ],
                              ),
                              const SizedBox(width: 12),
                              Expanded(
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    InkWell(
                                      onTap: () => _pickCity(isOrigin: true),
                                      child: Column(
                                        crossAxisAlignment: CrossAxisAlignment.start,
                                        children: [
                                          const Text('Asal', style: TextStyle(fontSize: 11, color: AppColors.textSecondary)),
                                          Text(_origin, style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w700)),
                                        ],
                                      ),
                                    ),
                                    const SizedBox(height: 10),
                                    InkWell(
                                      onTap: () => _pickCity(isOrigin: false),
                                      child: Column(
                                        crossAxisAlignment: CrossAxisAlignment.start,
                                        children: [
                                          const Text('Tujuan', style: TextStyle(fontSize: 11, color: AppColors.textSecondary)),
                                          Text(_destination, style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w700)),
                                        ],
                                      ),
                                    ),
                                  ],
                                ),
                              ),
                              IconButton.filled(
                                onPressed: _swapCities,
                                style: IconButton.styleFrom(backgroundColor: AppColors.accent),
                                icon: const Icon(Icons.swap_vert, color: Colors.white),
                              ),
                            ],
                          ),
                          const Divider(height: 20),
                          Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              InkWell(
                                onTap: _pickDate,
                                child: Row(
                                  children: [
                                    const Icon(Icons.calendar_today_outlined, size: 16, color: AppColors.primary),
                                    const SizedBox(width: 6),
                                    Text(_formattedDate, style: const TextStyle(fontWeight: FontWeight.w700, fontSize: 13)),
                                  ],
                                ),
                              ),
                              Row(
                                children: [
                                  const Text('PP', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w600)),
                                  Switch(
                                    value: _isRoundTrip,
                                    activeTrackColor: AppColors.primary,
                                    onChanged: (v) => setState(() => _isRoundTrip = v),
                                  ),
                                ],
                              ),
                            ],
                          ),
                          const SizedBox(height: 6),
                          Row(
                            children: [1, 2, 3, 4].map((count) {
                              final active = _passengerCount == count;
                              return Expanded(
                                child: Padding(
                                  padding: EdgeInsets.only(right: count < 4 ? 8 : 0),
                                  child: ChoiceChip(
                                    label: Center(child: Text('$count Kursi')),
                                    selected: active,
                                    selectedColor: AppColors.primary,
                                    checkmarkColor: Colors.white,
                                    showCheckmark: false,
                                    labelStyle: TextStyle(
                                      color: active ? Colors.white : AppColors.textPrimary,
                                      fontWeight: FontWeight.w700,
                                      fontSize: 12,
                                    ),
                                    onSelected: (_) => setState(() => _passengerCount = count),
                                  ),
                                ),
                              );
                            }).toList(),
                          ),
                        ],
                      ),
                    ),
                  ),
                ],
              ),
            ),

            // Udah Coba? (3D-flat Image Icons) + Promo + Pencarian Terakhir + Info Bagasi
            SliverPadding(
              padding: const EdgeInsets.fromLTRB(16, 24, 16, 28),
              sliver: SliverToBoxAdapter(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text('Udah Coba?', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w800, color: AppColors.primary)),
                    const SizedBox(height: 14),
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        _ServiceItem(
                          type: DuotoneMenuType.refund,
                          label: 'Pembatalan',
                          onTap: () => Navigator.of(context).push(MaterialPageRoute(builder: (_) => const TicketsScreen())),
                        ),
                        _ServiceItem(
                          type: DuotoneMenuType.fleet,
                          label: 'Info Armada',
                          onTap: () => Navigator.of(context).push(MaterialPageRoute(builder: (_) => const FleetInfoScreen())),
                        ),
                        _ServiceItem(
                          type: DuotoneMenuType.counter,
                          label: 'Loket',
                          onTap: () => Navigator.of(context).push(MaterialPageRoute(builder: (_) => const CounterListScreen())),
                        ),
                        _ServiceItem(
                          type: DuotoneMenuType.route,
                          label: 'Info Trayek',
                          onTap: () => Navigator.of(context).push(MaterialPageRoute(builder: (_) => const ScheduleSearchScreen())),
                        ),
                        _ServiceItem(
                          type: DuotoneMenuType.voucher,
                          label: 'Voucher',
                          onTap: () => Navigator.of(context).push(MaterialPageRoute(builder: (_) => const VoucherScreen())),
                        ),
                      ],
                    ),
                    const SizedBox(height: 24),
                    // Promo M-CBU Carousel (gaya DAMRI)
                    SizedBox(
                      height: 168,
                      child: ListView(
                        scrollDirection: Axis.horizontal,
                        children: [
                          Container(
                            width: 150,
                            padding: const EdgeInsets.all(16),
                            decoration: BoxDecoration(
                              gradient: const LinearGradient(
                                colors: [Color(0xFF0E6444), AppColors.primaryDark],
                                begin: Alignment.topLeft,
                                end: Alignment.bottomRight,
                              ),
                              borderRadius: BorderRadius.circular(18),
                            ),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              mainAxisAlignment: MainAxisAlignment.spaceBetween,
                              children: [
                                const Text('M-CBU\nPromo', style: TextStyle(color: Colors.white, fontSize: 18, fontWeight: FontWeight.w800, height: 1.2)),
                                FilledButton(
                                  onPressed: () {},
                                  style: FilledButton.styleFrom(
                                    backgroundColor: AppColors.accent,
                                    foregroundColor: Colors.white,
                                    padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                                  ),
                                  child: const Text('Lihat Semua', style: TextStyle(fontSize: 11, fontWeight: FontWeight.w700)),
                                ),
                              ],
                            ),
                          ),
                          if (_promos.isNotEmpty)
                            ..._promos.asMap().entries.map((entry) {
                              final p = entry.value;
                              final isEven = entry.key % 2 == 0;
                              final rawImg = p['image_url']?.toString();
                              final baseOrigin = ApiClient().baseUrl.replaceFirst('/api/v1', '');
                              final fullImg = (rawImg != null && rawImg.isNotEmpty)
                                  ? (rawImg.startsWith('http') ? rawImg : '$baseOrigin$rawImg')
                                  : null;
                              return Padding(
                                padding: const EdgeInsets.only(left: 12),
                                child: _PromoBannerCard(
                                  title: p['title']?.toString() ?? 'Promo M-CBU',
                                  subtitle: p['subtitle']?.toString() ?? '',
                                  code: p['code']?.toString(),
                                  imageUrl: fullImg,
                                  colors: isEven
                                      ? const [Color(0xFF1D4ED8), Color(0xFF1E3A8A)]
                                      : const [Color(0xFF0F766E), Color(0xFF0B4F36)],
                                ),
                              );
                            })
                          else ...[
                            const SizedBox(width: 12),
                            Container(
                              width: 220,
                              padding: const EdgeInsets.all(16),
                              decoration: BoxDecoration(
                                color: AppColors.surface,
                                borderRadius: BorderRadius.circular(18),
                                border: Border.all(color: AppColors.border),
                              ),
                              child: const Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                mainAxisAlignment: MainAxisAlignment.center,
                                children: [
                                  Text('Belum ada promo aktif', style: TextStyle(fontWeight: FontWeight.w700, fontSize: 13)),
                                  SizedBox(height: 4),
                                  Text('Promo terbaru dari MGI & CBU akan tampil di sini.', style: TextStyle(color: AppColors.textSecondary, fontSize: 11)),
                                ],
                              ),
                            ),
                          ],
                        ],
                      ),
                    ),
                    const SizedBox(height: 24),
                    const Text('Pencarian Terakhir', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w800, color: AppColors.primary)),
                    const SizedBox(height: 10),
                    SizedBox(
                      height: 86,
                      child: ListView(
                        scrollDirection: Axis.horizontal,
                        children: _recentRoutes.map((r) {
                          return Padding(
                            padding: const EdgeInsets.only(right: 12),
                            child: _RecentRouteCard(
                              brand: r.$1,
                              origin: r.$2,
                              destination: r.$3,
                              onTap: () => setState(() {
                                _origin = r.$2;
                                _destination = r.$3;
                              }),
                            ),
                          );
                        }).toList(),
                      ),
                    ),
                    const SizedBox(height: 24),
                    const Text('Jadwal Populer Hari Ini', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w800, color: AppColors.primary)),
                    const SizedBox(height: 10),
                    if (_loadingSchedules)
                      const Text('Memuat jadwal terbaru...', style: TextStyle(color: AppColors.textSecondary, fontSize: 13))
                    else if (_popularSchedules.isEmpty)
                      Container(
                        width: double.infinity,
                        padding: const EdgeInsets.all(20),
                        decoration: BoxDecoration(
                          color: AppColors.surface,
                          borderRadius: BorderRadius.circular(16),
                          border: Border.all(color: AppColors.border),
                        ),
                        child: Column(
                          children: [
                            Image.asset('assets/icons/empty_schedule.jpg', width: 96, height: 96, fit: BoxFit.contain),
                            const SizedBox(height: 10),
                            const Text('Belum Ada Jadwal Hari Ini', style: TextStyle(fontSize: 15, fontWeight: FontWeight.w800, color: AppColors.primary)),
                            const SizedBox(height: 4),
                            const Text(
                              'Silakan pilih tanggal lain atau cari rute di atas.',
                              textAlign: TextAlign.center,
                              style: TextStyle(color: AppColors.textSecondary, fontSize: 12),
                            ),
                          ],
                        ),
                      )
                    else
                      ..._popularSchedules.map((s) {
                        final bus = s['bus'] as Map<String, dynamic>?;
                        final route = s['route'] as Map<String, dynamic>?;
                        final brand = bus?['operator_brand']?.toString() ?? 'MGI';
                        final origin = route?['origin_city']?.toString() ?? 'Bandung';
                        final dest = route?['destination_city']?.toString() ?? 'Bogor';
                        final dep = s['departure_at']?.toString() ?? '';
                        final time = dep.length >= 16 ? dep.substring(11, 16) : '06:00';
                        final busClass = bus?['bus_class']?.toString() ?? 'AC Bisnis 2-2';
                        final price = (s['price'] as num?)?.toInt() ?? 95000;
                        return Padding(
                          padding: const EdgeInsets.only(bottom: 10),
                          child: _SchedulePreviewCard(
                            brand: brand,
                            route: '$origin → $dest',
                            time: '$time WIB',
                            busClass: busClass,
                            price: 'Rp$price',
                            onTap: () => Navigator.of(context).push(
                              MaterialPageRoute(
                                builder: (_) => SeatSelectionScreen(
                                  routeTitle: '$origin → $dest',
                                  maxSeats: 1,
                                  busClass: busClass,
                                ),
                              ),
                            ),
                          ),
                        );
                      }),
                    const SizedBox(height: 24),
                    Container(
                      padding: const EdgeInsets.all(16),
                      decoration: BoxDecoration(
                        gradient: const LinearGradient(
                          colors: [AppColors.primary, AppColors.primaryDark],
                          begin: Alignment.topLeft,
                          end: Alignment.bottomRight,
                        ),
                        borderRadius: BorderRadius.circular(16),
                      ),
                      child: Row(
                        children: [
                          const Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text('Ketentuan Bagasi M-CBU', style: TextStyle(color: Colors.white, fontWeight: FontWeight.w800, fontSize: 14)),
                                SizedBox(height: 4),
                                Text(
                                  'Maksimal 20 kg per penumpang untuk rute AKAP & AKDP.',
                                  style: TextStyle(color: Colors.white70, fontSize: 12),
                                ),
                              ],
                            ),
                          ),
                          const SizedBox(width: 12),
                          DuotoneMenuIcon(type: DuotoneMenuType.fleet, size: 48),
                        ],
                      ),
                    ),
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _ServiceItem extends StatelessWidget {
  const _ServiceItem({required this.type, required this.label, this.onTap});

  final DuotoneMenuType type;
  final String label;
  final VoidCallback? onTap;

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(12),
      child: Column(
        children: [
          DuotoneMenuIcon(type: type, size: 54),
          const SizedBox(height: 8),
          Text(label, style: const TextStyle(fontSize: 11, fontWeight: FontWeight.w600)),
        ],
      ),
    );
  }
}

class _PromoBannerCard extends StatelessWidget {
  const _PromoBannerCard({
    required this.title,
    required this.subtitle,
    required this.colors,
    this.code,
    this.imageUrl,
  });

  final String title;
  final String subtitle;
  final List<Color> colors;
  final String? code;
  final String? imageUrl;

  @override
  Widget build(BuildContext context) {
    return Container(
      width: 210,
      decoration: BoxDecoration(
        gradient: LinearGradient(colors: colors, begin: Alignment.topLeft, end: Alignment.bottomRight),
        borderRadius: BorderRadius.circular(18),
      ),
      clipBehavior: Clip.antiAlias,
      child: Stack(
        fit: StackFit.expand,
        children: [
          if (imageUrl != null)
            Image.network(
              imageUrl!,
              fit: BoxFit.cover,
              errorBuilder: (_, _, _) => const SizedBox.shrink(),
            ),
          if (imageUrl != null)
            Container(
              decoration: const BoxDecoration(
                gradient: LinearGradient(
                  colors: [Colors.black26, Colors.black87],
                  begin: Alignment.topCenter,
                  end: Alignment.bottomCenter,
                ),
              ),
            ),
          Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    if (code != null && code!.isNotEmpty)
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                        decoration: BoxDecoration(
                          color: Colors.white24,
                          borderRadius: BorderRadius.circular(6),
                        ),
                        child: Text(code!, style: const TextStyle(color: Colors.white, fontSize: 10, fontWeight: FontWeight.w800)),
                      )
                    else
                      const SizedBox.shrink(),
                    const DuotoneMenuIcon(type: DuotoneMenuType.voucher, size: 36),
                  ],
                ),
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(title, maxLines: 1, overflow: TextOverflow.ellipsis, style: const TextStyle(color: Colors.white, fontSize: 15, fontWeight: FontWeight.w800)),
                    const SizedBox(height: 4),
                    Text(subtitle, maxLines: 2, overflow: TextOverflow.ellipsis, style: const TextStyle(color: Colors.white70, fontSize: 11)),
                  ],
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

class _RecentRouteCard extends StatelessWidget {
  const _RecentRouteCard({
    required this.brand,
    required this.origin,
    required this.destination,
    required this.onTap,
  });

  final String brand;
  final String origin;
  final String destination;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(14),
      child: Container(
        width: 224,
        padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
        decoration: BoxDecoration(
          color: AppColors.surface,
          borderRadius: BorderRadius.circular(14),
          border: Border.all(color: AppColors.border),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                BrandBadge(brand: brand),
                const Text('Pakai ›', style: TextStyle(fontSize: 11, fontWeight: FontWeight.w700, color: AppColors.accent)),
              ],
            ),
            Text(
              '$origin → $destination',
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
              style: const TextStyle(fontWeight: FontWeight.w700, fontSize: 13),
            ),
          ],
        ),
      ),
    );
  }
}

class _SchedulePreviewCard extends StatelessWidget {
  const _SchedulePreviewCard({
    required this.brand,
    required this.route,
    required this.time,
    required this.busClass,
    required this.price,
    required this.onTap,
  });

  final String brand;
  final String route;
  final String time;
  final String busClass;
  final String price;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(14),
      child: Container(
        padding: const EdgeInsets.all(14),
        decoration: BoxDecoration(
          color: AppColors.surface,
          borderRadius: BorderRadius.circular(14),
          border: Border.all(color: AppColors.border),
        ),
        child: Row(
          children: [
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      BrandBadge(brand: brand),
                      const SizedBox(width: 8),
                      Text(time, style: const TextStyle(fontSize: 12, color: AppColors.textSecondary, fontWeight: FontWeight.w600)),
                    ],
                  ),
                  const SizedBox(height: 6),
                  Text(route, style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w700)),
                  Text(busClass, style: const TextStyle(fontSize: 11, color: AppColors.textSecondary)),
                ],
              ),
            ),
            Column(
              crossAxisAlignment: CrossAxisAlignment.end,
              children: [
                Text(price, style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w800, color: AppColors.primary)),
                const SizedBox(height: 4),
                const Text('Pilih Kursi ›', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w700, color: AppColors.accent)),
              ],
            ),
          ],
        ),
      ),
    );
  }
}
