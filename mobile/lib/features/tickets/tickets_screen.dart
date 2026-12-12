import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import '../../core/auth/auth_state.dart';
import '../../core/network/api_client.dart';
import '../../core/theme/app_colors.dart';
import '../../core/widgets/mcbu_app_bar.dart';
import '../../core/widgets/nav_icons.dart';
import '../checkout/checkout_screen.dart';
import '../search/schedule_search_screen.dart';

final ValueNotifier<int> ticketsRefreshTick = ValueNotifier<int>(0);

class TicketsScreen extends StatefulWidget {
  const TicketsScreen({super.key});

  @override
  State<TicketsScreen> createState() => _TicketsScreenState();
}

class _TicketsScreenState extends State<TicketsScreen> {
  List<Map<String, dynamic>> _bookings = [];
  bool _loading = true;
  String? _error;
  String _searchQuery = '';
  String _statusFilter = 'Semua';

  @override
  void initState() {
    super.initState();
    _loadBookings();
    ticketsRefreshTick.addListener(_loadBookings);
  }

  @override
  void dispose() {
    ticketsRefreshTick.removeListener(_loadBookings);
    super.dispose();
  }

  Future<void> _loadBookings() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final api = ApiClient()..setToken(authState.token);
      final res = await api.get('/bookings');
      final list = (res['data'] as List? ?? []).map((e) => Map<String, dynamic>.from(e as Map)).toList();
      if (mounted) setState(() => _bookings = list);
    } catch (e) {
      if (mounted) setState(() => _error = e.toString().replaceFirst('Exception: ', ''));
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: const McbuAppBar(title: 'Tiket Saya'),
      body: RefreshIndicator(
        onRefresh: _loadBookings,
        child: _loading
            ? const Center(child: CircularProgressIndicator())
            : _bookings.isEmpty
                ? ListView(
                    padding: const EdgeInsets.all(24),
                    children: [
                      const SizedBox(height: 36),
                      Center(
                        child: ClipRRect(
                          borderRadius: BorderRadius.circular(20),
                          child: Image.asset('assets/images/empty_tickets_bus.png', height: 190, fit: BoxFit.contain),
                        ),
                      ),
                      const SizedBox(height: 20),
                      const Text(
                        'Belum Ada Tiket Perjalanan',
                        textAlign: TextAlign.center,
                        style: TextStyle(fontSize: 18, fontWeight: FontWeight.w800, color: AppColors.primary),
                      ),
                      const SizedBox(height: 8),
                      const Text(
                        'Yuk, pesan tiket bus MGI-CBU sekarang untuk perjalanan antar kota yang nyaman!',
                        textAlign: TextAlign.center,
                        style: TextStyle(fontSize: 13, color: AppColors.textSecondary, height: 1.4),
                      ),
                      const SizedBox(height: 24),
                      SizedBox(
                        height: 48,
                        child: FilledButton.icon(
                          onPressed: () => Navigator.of(context).push(
                            MaterialPageRoute(builder: (_) => const ScheduleSearchScreen()),
                          ),
                          style: FilledButton.styleFrom(
                            backgroundColor: AppColors.accent,
                            foregroundColor: Colors.white,
                            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                          ),
                          icon: const Icon(Icons.search_rounded, size: 20),
                          label: const Text('Cari Tiket Sekarang', style: TextStyle(fontWeight: FontWeight.w700)),
                        ),
                      ),
                      const SizedBox(height: 10),
                      TextButton.icon(
                        onPressed: _loadBookings,
                        icon: const Icon(Icons.refresh_rounded, size: 18),
                        label: const Text('Muat Ulang Tiket'),
                      ),
                      if (_error != null) ...[
                        const SizedBox(height: 8),
                        Text(
                          _error!,
                          textAlign: TextAlign.center,
                          style: const TextStyle(fontSize: 12, color: Colors.red),
                        ),
                      ],
                      const SizedBox(height: 24),
                      const Text(
                        'Rute Populer Hari Ini',
                        style: TextStyle(fontSize: 13, fontWeight: FontWeight.w700, color: AppColors.primary),
                      ),
                      const SizedBox(height: 10),
                      Wrap(
                        spacing: 8,
                        runSpacing: 8,
                        children: [
                          ('Bandung', 'Bogor'),
                          ('Sumedang', 'Kp. Rambutan'),
                          ('Garut', 'Bogor'),
                        ].map((r) => ActionChip(
                              label: Text('${r.$1} → ${r.$2}', style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w600)),
                              backgroundColor: AppColors.surface,
                              side: const BorderSide(color: AppColors.border),
                              onPressed: () => Navigator.of(context).push(
                                MaterialPageRoute(
                                  builder: (_) => ScheduleSearchScreen(origin: r.$1, destination: r.$2, passengerCount: 1),
                                ),
                              ),
                            )).toList(),
                      ),
                      const SizedBox(height: 20),
                      Container(
                        padding: const EdgeInsets.all(14),
                        decoration: BoxDecoration(
                          color: AppColors.surface,
                          borderRadius: BorderRadius.circular(14),
                          border: Border.all(color: AppColors.border),
                        ),
                        child: const Row(
                          mainAxisAlignment: MainAxisAlignment.spaceAround,
                          children: [
                            _MiniPerk(icon: Icons.event_seat_rounded, label: 'Pilih Kursi'),
                            _MiniPerk(icon: Icons.qr_code_2_rounded, label: 'QR Instan'),
                            _MiniPerk(icon: Icons.flash_on_rounded, label: 'Tanpa Antri'),
                          ],
                        ),
                      ),
                    ],
                  )
                : Builder(
                    builder: (context) {
                      final filteredBookings = _bookings.where((b) {
                        final rawStatus = b['status']?.toString() ?? '';
                        if (_statusFilter == 'Lunas' && rawStatus != 'paid') return false;
                        if (_statusFilter == 'Menunggu Bayar' && rawStatus != 'pending_payment') return false;
                        if (_statusFilter == 'Checked-in' && rawStatus != 'checked_in') return false;
                        if (_searchQuery.isNotEmpty) {
                          final q = _searchQuery.toLowerCase();
                          final code = (b['booking_code']?.toString() ?? '').toLowerCase();
                          final origin = (b['schedule']?['route']?['origin_city']?.toString() ?? '').toLowerCase();
                          final dest = (b['schedule']?['route']?['destination_city']?.toString() ?? '').toLowerCase();
                          final fleet = (b['schedule']?['bus']?['fleet_code']?.toString() ?? '').toLowerCase();
                          if (!code.contains(q) && !origin.contains(q) && !dest.contains(q) && !fleet.contains(q)) {
                            return false;
                          }
                        }
                        return true;
                      }).toList();

                      return Column(
                        children: [
                          Container(
                            color: AppColors.surface,
                            padding: const EdgeInsets.fromLTRB(16, 12, 16, 10),
                            child: Column(
                              children: [
                                TextField(
                                  onChanged: (v) => setState(() => _searchQuery = v.trim()),
                                  decoration: InputDecoration(
                                    hintText: 'Cari kode booking, rute, atau armada...',
                                    prefixIcon: const Icon(Icons.search_rounded, size: 20),
                                    isDense: true,
                                    filled: true,
                                    fillColor: AppColors.background,
                                    border: OutlineInputBorder(
                                      borderRadius: BorderRadius.circular(12),
                                      borderSide: const BorderSide(color: AppColors.border),
                                    ),
                                    enabledBorder: OutlineInputBorder(
                                      borderRadius: BorderRadius.circular(12),
                                      borderSide: const BorderSide(color: AppColors.border),
                                    ),
                                  ),
                                ),
                                const SizedBox(height: 10),
                                SizedBox(
                                  height: 34,
                                  child: ListView(
                                    scrollDirection: Axis.horizontal,
                                    children: ['Semua', 'Lunas', 'Menunggu Bayar', 'Checked-in'].map((label) {
                                      final active = _statusFilter == label;
                                      return Padding(
                                        padding: const EdgeInsets.only(right: 8),
                                        child: InkWell(
                                          onTap: () => setState(() => _statusFilter = label),
                                          borderRadius: BorderRadius.circular(8),
                                          child: Container(
                                            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                                            decoration: BoxDecoration(
                                              color: active ? AppColors.primary : AppColors.background,
                                              borderRadius: BorderRadius.circular(8),
                                              border: Border.all(color: active ? AppColors.primary : AppColors.border),
                                            ),
                                            child: Text(
                                              label,
                                              style: TextStyle(
                                                fontSize: 12,
                                                fontWeight: FontWeight.w700,
                                                color: active ? Colors.white : AppColors.textPrimary,
                                              ),
                                            ),
                                          ),
                                        ),
                                      );
                                    }).toList(),
                                  ),
                                ),
                              ],
                            ),
                          ),
                          Expanded(
                            child: filteredBookings.isEmpty
                                ? const Center(
                                    child: Text('Tidak ada tiket yang cocok.', style: TextStyle(color: AppColors.textSecondary)),
                                  )
                                : ListView.separated(
                                    padding: const EdgeInsets.all(16),
                                    itemCount: filteredBookings.length,
                                    separatorBuilder: (_, __) => const SizedBox(height: 12),
                                    itemBuilder: (_, i) {
                                      final b = filteredBookings[i];
                      final code = b['booking_code']?.toString() ?? '-';
                      final rawStatus = b['status']?.toString() ?? 'paid';
                      final (statusLabel, statusColor) = switch (rawStatus) {
                        'paid' => ('Lunas', AppColors.success),
                        'checked_in' => ('Checked-in', AppColors.accent),
                        'pending_payment' => ('Menunggu Bayar', const Color(0xFFD97706)),
                        'cancelled' => ('Dibatalkan', AppColors.danger),
                        _ => ('Kadaluwarsa', AppColors.textSecondary),
                      };
                      final route = b['schedule']?['route'];
                      final origin = route?['origin_city'] ?? 'Bandung';
                      final dest = route?['destination_city'] ?? 'Bogor';
                      final fleet = b['schedule']?['bus']?['fleet_code'] ?? 'MGI-01';
                      final seats = ((b['seats'] as List?) ?? []).map((s) => s['seat_number']).join(', ');
                      final total = (b['total_amount'] as num?)?.toInt() ?? 0;

                      return InkWell(
                        onTap: () {
                          if (rawStatus == 'pending_payment') {
                            Navigator.of(context).push(
                              MaterialPageRoute(
                                builder: (_) => PaymentWaitingScreen(
                                  bookingCode: code,
                                  totalAmount: total,
                                  paymentMethod: 'QRIS / Virtual Account',
                                  seats: ((b['seats'] as List?) ?? []).map((s) => s['seat_number'].toString()).toList(),
                                ),
                              ),
                            );
                          } else {
                            Navigator.of(context).push(
                              MaterialPageRoute(builder: (_) => TicketDetailScreen(booking: b)),
                            );
                          }
                        },
                        borderRadius: BorderRadius.circular(16),
                        child: Container(
                          decoration: BoxDecoration(
                            color: AppColors.surface,
                            borderRadius: BorderRadius.circular(16),
                            border: Border.all(color: AppColors.border),
                          ),
                          clipBehavior: Clip.antiAlias,
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Container(
                                padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
                                color: AppColors.primary.withValues(alpha: 0.06),
                                child: Row(
                                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                  children: [
                                    Row(
                                      children: [
                                        const CustomNavIcon(type: NavIconType.ticket, active: true, size: 18),
                                        const SizedBox(width: 8),
                                        Text(code, style: const TextStyle(fontWeight: FontWeight.w800, color: AppColors.primary, fontSize: 13)),
                                      ],
                                    ),
                                    Text(
                                      statusLabel,
                                      style: TextStyle(color: statusColor, fontSize: 12, fontWeight: FontWeight.w700),
                                    ),
                                  ],
                                ),
                              ),
                              Padding(
                                padding: const EdgeInsets.fromLTRB(16, 14, 16, 12),
                                child: Row(
                                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                  children: [
                                    Expanded(
                                      child: Column(
                                        crossAxisAlignment: CrossAxisAlignment.start,
                                        children: [
                                          Text('$origin → $dest', style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w800)),
                                          const SizedBox(height: 2),
                                          Text('Armada $fleet • Kursi ${seats.isEmpty ? '-' : seats}', style: const TextStyle(fontSize: 12, color: AppColors.textSecondary)),
                                        ],
                                      ),
                                    ),
                                    const Icon(Icons.qr_code_2_rounded, size: 32, color: AppColors.primary),
                                  ],
                                ),
                              ),
                              Row(
                                children: [
                                  Container(
                                    width: 10,
                                    height: 18,
                                    decoration: const BoxDecoration(
                                      color: AppColors.background,
                                      borderRadius: BorderRadius.horizontal(right: Radius.circular(9)),
                                    ),
                                  ),
                                  const Expanded(
                                    child: Divider(height: 1, thickness: 1, color: AppColors.border),
                                  ),
                                  Container(
                                    width: 10,
                                    height: 18,
                                    decoration: const BoxDecoration(
                                      color: AppColors.background,
                                      borderRadius: BorderRadius.horizontal(left: Radius.circular(9)),
                                    ),
                                  ),
                                ],
                              ),
                              Padding(
                                padding: const EdgeInsets.fromLTRB(16, 10, 16, 12),
                                child: Row(
                                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                  children: [
                                    Text('Rp$total', style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w800, color: AppColors.primary)),
                                    const Text('Buka E-Tiket ›', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w700, color: AppColors.accent)),
                                  ],
                                ),
                              ),
                            ],
                          ),
                        ),
                      );
                    },
                  ),
                          ),
                        ],
                      );
                    },
                  ),
      ),
    );
  }
}

class TicketDetailScreen extends StatelessWidget {
  const TicketDetailScreen({super.key, this.booking});

  final Map<String, dynamic>? booking;

  @override
  Widget build(BuildContext context) {
    const bookingCode = 'CBU-20261209-8F2A';

    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: const McbuAppBar(title: 'Detail Pesanan & E-Tiket', showNotification: false),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Column(
          children: [
            // QR & Booking Code Card
            Container(
              padding: const EdgeInsets.all(20),
              decoration: BoxDecoration(
                color: AppColors.surface,
                borderRadius: BorderRadius.circular(20),
                border: Border.all(color: AppColors.border),
              ),
              child: Column(
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const BrandBadge(brand: 'MGI'),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                        decoration: BoxDecoration(
                          color: AppColors.success.withValues(alpha: 0.12),
                          borderRadius: BorderRadius.circular(20),
                        ),
                        child: const Text('LUNAS • SIAP BOARDING', style: TextStyle(color: AppColors.success, fontSize: 11, fontWeight: FontWeight.w800)),
                      ),
                    ],
                  ),
                  const SizedBox(height: 16),
                  Container(
                    padding: const EdgeInsets.all(12),
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(14),
                      border: Border.all(color: AppColors.border),
                    ),
                    child: CustomPaint(
                      size: const Size.square(180),
                      painter: _QrCodePainter(bookingCode),
                    ),
                  ),
                  const SizedBox(height: 12),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      const Text(bookingCode, style: TextStyle(fontSize: 16, fontWeight: FontWeight.w800, color: AppColors.primary)),
                      const SizedBox(width: 8),
                      InkWell(
                        onTap: () {
                          Clipboard.setData(const ClipboardData(text: bookingCode));
                          ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Kode booking disalin')));
                        },
                        child: const Icon(Icons.copy_rounded, size: 18, color: AppColors.textSecondary),
                      ),
                    ],
                  ),
                  const SizedBox(height: 4),
                  const Text('Tunjukkan QR ini ke petugas saat naik bus', style: TextStyle(fontSize: 12, color: AppColors.textSecondary)),
                ],
              ),
            ),
            const SizedBox(height: 14),

            // Perjalanan & Armada
            Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: AppColors.surface,
                borderRadius: BorderRadius.circular(16),
                border: Border.all(color: AppColors.border),
              ),
              child: const Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text('Detail Perjalanan', style: TextStyle(fontSize: 15, fontWeight: FontWeight.w800, color: AppColors.primary)),
                  Divider(height: 20),
                  _DetailRow(label: 'Rute', value: 'Bandung → Bogor'),
                  _DetailRow(label: 'Armada', value: 'MGI-01 (D 7501 AA)'),
                  _DetailRow(label: 'Kelas', value: 'AC Bisnis 2-2'),
                  _DetailRow(label: 'Berangkat', value: 'Hari Ini, 06:00 WIB'),
                  _DetailRow(label: 'Estimasi Tiba', value: '09:00 WIB (3j 00m)'),
                  _DetailRow(label: 'Titik Naik', value: 'Term. Leuwipanjang'),
                  _DetailRow(label: 'Titik Turun', value: 'Term. Baranangsiang'),
                ],
              ),
            ),
            const SizedBox(height: 14),

            // Penumpang & Pembayaran
            Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: AppColors.surface,
                borderRadius: BorderRadius.circular(16),
                border: Border.all(color: AppColors.border),
              ),
              child: const Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text('Penumpang & Pembayaran', style: TextStyle(fontSize: 15, fontWeight: FontWeight.w800, color: AppColors.primary)),
                  Divider(height: 20),
                  _DetailRow(label: 'Nama Penumpang', value: 'Budi Santoso (L)'),
                  _DetailRow(label: 'No. WhatsApp', value: '081234567890'),
                  _DetailRow(label: 'Nomor Kursi', value: '1A'),
                  Divider(height: 20),
                  _DetailRow(label: 'Metode Bayar', value: 'QRIS'),
                  _DetailRow(label: 'Harga Tiket', value: 'Rp95.000'),
                  _DetailRow(label: 'Total Bayar', value: 'Rp95.000'),
                ],
              ),
            ),
            const SizedBox(height: 16),

            // Action Buttons
            Row(
              children: [
                Expanded(
                  child: OutlinedButton.icon(
                    onPressed: () {},
                    style: OutlinedButton.styleFrom(
                      foregroundColor: AppColors.primary,
                      side: const BorderSide(color: AppColors.primary),
                      padding: const EdgeInsets.symmetric(vertical: 12),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                    ),
                    icon: const Icon(Icons.map_outlined, size: 18, color: AppColors.primary),
                    label: const Text('Maps Agen', style: TextStyle(fontWeight: FontWeight.w700)),
                  ),
                ),
                const SizedBox(width: 10),
                Expanded(
                  child: FilledButton.icon(
                    onPressed: () => showCsSupportSheet(context, bookingCode: bookingCode),
                    style: FilledButton.styleFrom(
                      backgroundColor: AppColors.accent,
                      foregroundColor: Colors.white,
                      padding: const EdgeInsets.symmetric(vertical: 12),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                    ),
                    icon: const Icon(Icons.chat_rounded, size: 18, color: Colors.white),
                    label: const Text('CS WhatsApp', style: TextStyle(fontWeight: FontWeight.w700)),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 12),
            SizedBox(
              width: double.infinity,
              height: 46,
              child: FilledButton(
                onPressed: () => Navigator.of(context).popUntil((route) => route.isFirst),
                style: FilledButton.styleFrom(
                  backgroundColor: AppColors.primary,
                  foregroundColor: Colors.white,
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                ),
                child: const Text('Pesan Tiket Lagi / Kembali ke Beranda', style: TextStyle(fontWeight: FontWeight.w700)),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _MiniPerk extends StatelessWidget {
  const _MiniPerk({required this.icon, required this.label});

  final IconData icon;
  final String label;

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        Icon(icon, color: AppColors.primary, size: 20),
        const SizedBox(height: 4),
        Text(label, style: const TextStyle(fontSize: 11, fontWeight: FontWeight.w600, color: AppColors.textSecondary)),
      ],
    );
  }
}

class _DetailRow extends StatelessWidget {
  const _DetailRow({required this.label, required this.value});

  final String label;
  final String value;

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 5),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label, style: const TextStyle(fontSize: 13, color: AppColors.textSecondary)),
          Text(value, style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w700)),
        ],
      ),
    );
  }
}

class _QrCodePainter extends CustomPainter {
  _QrCodePainter(this.data);

  final String data;

  bool _isFinder(int r, int c, int size) {
    bool inBox(int top, int left) {
      final dr = r - top;
      final dc = c - left;
      if (dr < 0 || dr >= 7 || dc < 0 || dc >= 7) return false;
      if (dr == 0 || dr == 6 || dc == 0 || dc == 6) return true;
      if (dr >= 2 && dr <= 4 && dc >= 2 && dc <= 4) return true;
      return false;
    }

    return inBox(0, 0) || inBox(0, size - 7) || inBox(size - 7, 0);
  }

  @override
  void paint(Canvas canvas, Size size) {
    const grid = 21;
    final cell = size.width / grid;
    final dark = Paint()..color = AppColors.textPrimary;

    for (var r = 0; r < grid; r++) {
      for (var c = 0; c < grid; c++) {
        final inTopLeft = r < 8 && c < 8;
        final inTopRight = r < 8 && c >= grid - 8;
        final inBottomLeft = r >= grid - 8 && c < 8;

        bool draw = false;
        if (inTopLeft || inTopRight || inBottomLeft) {
          draw = _isFinder(r, c, grid);
        } else if (r == 6 || c == 6) {
          draw = (r + c) % 2 == 0;
        } else {
          final code = data.codeUnitAt((r * 11 + c * 5) % data.length);
          draw = ((code + r * 3 + c * 7) % 2) == 0;
        }

        if (draw) {
          canvas.drawRect(Rect.fromLTWH(c * cell, r * cell, cell, cell), dark);
        }
      }
    }
  }

  @override
  bool shouldRepaint(covariant _QrCodePainter oldDelegate) => oldDelegate.data != data;
}
