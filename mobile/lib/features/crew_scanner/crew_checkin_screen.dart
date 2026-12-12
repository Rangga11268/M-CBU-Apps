import 'package:flutter/material.dart';
import 'package:mobile_scanner/mobile_scanner.dart';
import '../../core/auth/auth_state.dart';
import '../../core/network/api_client.dart';
import '../../core/theme/app_colors.dart';
import '../../core/widgets/mcbu_app_bar.dart';

class CrewCheckInScreen extends StatefulWidget {
  const CrewCheckInScreen({super.key});

  @override
  State<CrewCheckInScreen> createState() => _CrewCheckInScreenState();
}

class _CrewCheckInScreenState extends State<CrewCheckInScreen> {
  final _codeController = TextEditingController();
  String? _statusMessage;
  bool _isError = false;
  int _activeTab = 0;
  List<Map<String, dynamic>> _todaySchedules = [];

  @override
  void initState() {
    super.initState();
    _loadTodaySchedules();
  }

  Future<void> _loadTodaySchedules() async {
    try {
      final api = ApiClient()..setToken(authState.token);
      final res = await api.get('/crew/schedules/today');
      final list = (res['data'] as List? ?? []).map((e) => Map<String, dynamic>.from(e as Map)).toList();
      if (mounted && list.isNotEmpty) {
        setState(() => _todaySchedules = list);
      }
    } catch (_) {}
  }
  final List<(String, String, String)> _recentCheckIns = [];

  @override
  void dispose() {
    _codeController.dispose();
    super.dispose();
  }

  Future<void> _openCameraScanner() async {
    final scanned = await Navigator.of(context).push<String>(
      MaterialPageRoute(builder: (_) => const _QrScannerScreen()),
    );
    if (scanned != null && scanned.isNotEmpty && mounted) {
      _codeController.text = scanned;
      _verifyTicket();
    }
  }

  Future<void> _verifyTicket() async {
    final code = _codeController.text.trim().toUpperCase();
    if (code.isEmpty) return;

    String passengerInfo = 'Penumpang Terverifikasi';
    String statusMsg = 'Tiket $code valid — Check-in berhasil.';

    try {
      final api = ApiClient()..setToken(authState.token);
      final res = await api.post('/crew/check-in', {'booking_code': code});
      final data = res['data'] as Map<String, dynamic>?;
      final name = data?['passenger_name']?.toString() ?? data?['user_name']?.toString();
      final seats = (data?['seats'] as List?)?.join(', ');
      if (name != null && name.isNotEmpty) {
        passengerInfo = seats != null && seats.isNotEmpty ? '$name ($seats)' : name;
      }
      if (!mounted) return;
      setState(() {
        _isError = false;
        _statusMessage = 'Tiket $code valid ($passengerInfo) — Check-in berhasil.';
        _recentCheckIns.insert(0, (code, passengerInfo, 'Baru saja'));
        _codeController.clear();
      });
    } catch (e) {
      if (!mounted) return;
      final msg = e.toString().replaceFirst('Exception: ', '');
      setState(() {
        _isError = true;
        _statusMessage = msg.isNotEmpty ? msg : 'Tiket $code tidak valid atau sudah pernah digunakan.';
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: const McbuAppBar(title: 'Mode Petugas (Check-in)'),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          // Sapaan Petugas
          Padding(
            padding: const EdgeInsets.only(bottom: 14),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  'Halo, ${authState.userName ?? 'Petugas'}',
                  style: const TextStyle(fontSize: 20, fontWeight: FontWeight.w800, color: AppColors.primary),
                ),
                const SizedBox(height: 2),
                const Text(
                  'Siap bertugas • Mode Kondektur / Agen',
                  style: TextStyle(fontSize: 13, color: AppColors.textSecondary),
                ),
              ],
            ),
          ),

          // Ringkasan Boarding
          Row(
            children: [
              Expanded(
                child: Container(
                  padding: const EdgeInsets.all(14),
                  decoration: BoxDecoration(
                    color: AppColors.primary,
                    borderRadius: BorderRadius.circular(14),
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text('Jadwal Hari Ini', style: TextStyle(color: Colors.white70, fontSize: 12)),
                      const SizedBox(height: 4),
                      Text('${_todaySchedules.isNotEmpty ? _todaySchedules.length : 2} Armada', style: const TextStyle(color: Colors.white, fontSize: 18, fontWeight: FontWeight.w800)),
                    ],
                  ),
                ),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: Container(
                  padding: const EdgeInsets.all(14),
                  decoration: BoxDecoration(
                    color: AppColors.accent,
                    borderRadius: BorderRadius.circular(14),
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text('Sudah Check-in', style: TextStyle(color: Colors.white70, fontSize: 12)),
                      const SizedBox(height: 4),
                      Text('${_recentCheckIns.length} Penumpang', style: const TextStyle(color: Colors.white, fontSize: 18, fontWeight: FontWeight.w800)),
                    ],
                  ),
                ),
              ),
            ],
          ),
          const SizedBox(height: 16),

          // Tab Switcher agar tidak menumpuk
          Container(
            padding: const EdgeInsets.all(4),
            decoration: BoxDecoration(
              color: AppColors.surface,
              borderRadius: BorderRadius.circular(12),
              border: Border.all(color: AppColors.border),
            ),
            child: Row(
              children: [
                Expanded(
                  child: InkWell(
                    onTap: () => setState(() => _activeTab = 0),
                    borderRadius: BorderRadius.circular(9),
                    child: Container(
                      padding: const EdgeInsets.symmetric(vertical: 10),
                      decoration: BoxDecoration(
                        color: _activeTab == 0 ? AppColors.primary : Colors.transparent,
                        borderRadius: BorderRadius.circular(9),
                      ),
                      child: Text(
                        'Scan & Check-in',
                        textAlign: TextAlign.center,
                        style: TextStyle(
                          fontSize: 13,
                          fontWeight: FontWeight.w700,
                          color: _activeTab == 0 ? Colors.white : AppColors.textSecondary,
                        ),
                      ),
                    ),
                  ),
                ),
                Expanded(
                  child: InkWell(
                    onTap: () => setState(() => _activeTab = 1),
                    borderRadius: BorderRadius.circular(9),
                    child: Container(
                      padding: const EdgeInsets.symmetric(vertical: 10),
                      decoration: BoxDecoration(
                        color: _activeTab == 1 ? AppColors.primary : Colors.transparent,
                        borderRadius: BorderRadius.circular(9),
                      ),
                      child: Text(
                        'Jadwal & Riwayat',
                        textAlign: TextAlign.center,
                        style: TextStyle(
                          fontSize: 13,
                          fontWeight: FontWeight.w700,
                          color: _activeTab == 1 ? Colors.white : AppColors.textSecondary,
                        ),
                      ),
                    ),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 16),

          if (_activeTab == 1) ...[
          // Jadwal Hari Ini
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
                const Text('Keberangkatan Hari Ini', style: TextStyle(fontSize: 15, fontWeight: FontWeight.w800, color: AppColors.primary)),
                const SizedBox(height: 10),
                if (_todaySchedules.isEmpty) ...[
                  const Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Row(
                        children: [
                          BrandBadge(brand: 'MGI'),
                          SizedBox(width: 8),
                          Text('MGI-01 • Bandung → Bogor', style: TextStyle(fontWeight: FontWeight.w700, fontSize: 13)),
                        ],
                      ),
                      Text('06:00', style: TextStyle(fontWeight: FontWeight.w800, color: AppColors.primary)),
                    ],
                  ),
                  const Divider(height: 18),
                  const Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Row(
                        children: [
                          BrandBadge(brand: 'CBU'),
                          SizedBox(width: 8),
                          Text('CBU-01 • Sumedang → Kp. Rambutan', style: TextStyle(fontWeight: FontWeight.w700, fontSize: 13)),
                        ],
                      ),
                      Text('07:00', style: TextStyle(fontWeight: FontWeight.w800, color: AppColors.primary)),
                    ],
                  ),
                ] else
                  ..._todaySchedules.asMap().entries.map((entry) {
                    final s = entry.value;
                    final bus = s['bus'] as Map<String, dynamic>?;
                    final route = s['route'] as Map<String, dynamic>?;
                    final brand = bus?['operator_brand']?.toString() ?? 'MGI';
                    final fleet = bus?['fleet_code']?.toString() ?? '-';
                    final origin = route?['origin_city']?.toString() ?? '';
                    final dest = route?['destination_city']?.toString() ?? '';
                    final dep = s['departure_at']?.toString() ?? '';
                    final time = dep.length >= 16 ? dep.substring(11, 16) : '-';
                    return Column(
                      children: [
                        if (entry.key > 0) const Divider(height: 18),
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Expanded(
                              child: Row(
                                children: [
                                  BrandBadge(brand: brand),
                                  const SizedBox(width: 8),
                                  Expanded(
                                    child: Text('$fleet • $origin → $dest', overflow: TextOverflow.ellipsis, style: const TextStyle(fontWeight: FontWeight.w700, fontSize: 13)),
                                  ),
                                ],
                              ),
                            ),
                            Text(time, style: const TextStyle(fontWeight: FontWeight.w800, color: AppColors.primary)),
                          ],
                        ),
                      ],
                    );
                  }),
              ],
            ),
          ),
          const SizedBox(height: 16),
          ],

          if (_activeTab == 0) ...[
          // Form Validasi QR / Kode Booking
          Container(
            padding: const EdgeInsets.all(16),
            decoration: BoxDecoration(
              color: AppColors.surface,
              borderRadius: BorderRadius.circular(16),
              border: Border.all(color: AppColors.border),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                const Text('Validasi Tiket Penumpang', style: TextStyle(fontSize: 15, fontWeight: FontWeight.w800, color: AppColors.primary)),
                const SizedBox(height: 12),
                TextField(
                  controller: _codeController,
                  decoration: InputDecoration(
                    labelText: 'Kode Booking / QR Token',
                    hintText: 'Contoh: CBU-20261209-8F2A',
                    filled: true,
                    fillColor: AppColors.background,
                    border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                  ),
                ),
                const SizedBox(height: 12),
                Row(
                  children: [
                    Expanded(
                      child: SizedBox(
                        height: 48,
                        child: OutlinedButton.icon(
                          onPressed: _openCameraScanner,
                          style: OutlinedButton.styleFrom(
                            foregroundColor: AppColors.primary,
                            side: const BorderSide(color: AppColors.primary),
                            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                          ),
                          icon: const Icon(Icons.camera_alt_rounded, size: 18),
                          label: const Text('Buka Kamera', style: TextStyle(fontWeight: FontWeight.w700)),
                        ),
                      ),
                    ),
                    const SizedBox(width: 10),
                    Expanded(
                      child: SizedBox(
                        height: 48,
                        child: FilledButton.icon(
                          onPressed: _verifyTicket,
                          style: FilledButton.styleFrom(
                            backgroundColor: AppColors.accent,
                            foregroundColor: Colors.white,
                            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                          ),
                          icon: const Icon(Icons.qr_code_scanner_rounded, color: Colors.white, size: 18),
                          label: const Text('Validasi', style: TextStyle(fontWeight: FontWeight.w700)),
                        ),
                      ),
                    ),
                  ],
                ),
                if (_statusMessage != null) ...[
                  const SizedBox(height: 14),
                  Container(
                    padding: const EdgeInsets.all(12),
                    decoration: BoxDecoration(
                      color: (_isError ? AppColors.danger : AppColors.success).withValues(alpha: 0.12),
                      borderRadius: BorderRadius.circular(10),
                    ),
                    child: Text(
                      _statusMessage!,
                      style: TextStyle(color: _isError ? AppColors.danger : AppColors.success, fontWeight: FontWeight.w700),
                    ),
                  ),
                ],
              ],
            ),
          ),
          const SizedBox(height: 16),

          ],

          if (_activeTab == 1) ...[
          // Riwayat Check-in Terbaru
          const Text('Riwayat Check-in Hari Ini', style: TextStyle(fontSize: 15, fontWeight: FontWeight.w800, color: AppColors.primary)),
          const SizedBox(height: 8),
          ..._recentCheckIns.map((item) => Container(
                margin: const EdgeInsets.only(bottom: 8),
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: AppColors.surface,
                  borderRadius: BorderRadius.circular(12),
                  border: Border.all(color: AppColors.border),
                ),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(item.$1, style: const TextStyle(fontWeight: FontWeight.w800, color: AppColors.primary)),
                        Text(item.$2, style: const TextStyle(fontSize: 12, color: AppColors.textSecondary)),
                      ],
                    ),
                    Text(item.$3, style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w600, color: AppColors.success)),
                  ],
                ),
              )),
          ],
        ],
      ),
    );
  }
}

class _QrScannerScreen extends StatefulWidget {
  const _QrScannerScreen();

  @override
  State<_QrScannerScreen> createState() => _QrScannerScreenState();
}

class _QrScannerScreenState extends State<_QrScannerScreen> {
  bool _handled = false;

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: const McbuAppBar(title: 'Scan QR E-Tiket', showNotification: false),
      body: MobileScanner(
        onDetect: (capture) {
          if (_handled) return;
          final code = capture.barcodes.firstOrNull?.rawValue;
          if (code != null && code.isNotEmpty) {
            _handled = true;
            Navigator.of(context).pop(code);
          }
        },
      ),
    );
  }
}
