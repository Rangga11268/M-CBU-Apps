import 'dart:async';
import 'dart:async';
import 'package:flutter/material.dart';
import '../../core/auth/auth_state.dart';
import '../../core/network/api_client.dart';
import '../../core/theme/app_colors.dart';
import '../tickets/tickets_screen.dart';
import '../../core/widgets/mcbu_app_bar.dart';
import '../tickets/tickets_screen.dart';

class CheckoutScreen extends StatefulWidget {
  const CheckoutScreen({
    super.key,
    required this.routeTitle,
    required this.seats,
    required this.busClass,
  });

  final String routeTitle;
  final List<String> seats;
  final String busClass;

  @override
  State<CheckoutScreen> createState() => _CheckoutScreenState();
}

class _CheckoutScreenState extends State<CheckoutScreen> {
  static const _bgMint = Color(0xFFF6F9F7);
  static const _headerGreen = Color(0xFF064E3B);
  static const _borderSage = Color(0xFFE4EBE6);
  static const _selectedRowMint = Color(0xFFF2F8F4);
  static const _textDark = Color(0xFF15251F);
  static const _textMuted = Color(0xFF718078);
  static const _ctaBlue = Color(0xFF2454E8);

  final _nameCtrl = TextEditingController(text: authState.userName ?? 'passenger');
  final _phoneCtrl = TextEditingController(text: '081234567890');
  final _promoCtrl = TextEditingController();
  String _paymentMethod = 'QRIS';
  int _discount = 0;
  int _secondsLeft = 15 * 60;
  Timer? _timer;

  @override
  void initState() {
    super.initState();
    _timer = Timer.periodic(const Duration(seconds: 1), (_) {
      if (!mounted) return;
      if (_secondsLeft > 0) {
        setState(() => _secondsLeft--);
      } else {
        _timer?.cancel();
      }
    });
  }

  @override
  void dispose() {
    _timer?.cancel();
    _nameCtrl.dispose();
    _phoneCtrl.dispose();
    _promoCtrl.dispose();
    super.dispose();
  }

  String get _countdownText {
    final m = (_secondsLeft ~/ 60).toString().padLeft(2, '0');
    final s = (_secondsLeft % 60).toString().padLeft(2, '0');
    return '$m:$s';
  }

  Future<void> _applyPromo() async {
    final code = _promoCtrl.text.trim().toUpperCase();
    if (code.isEmpty) return;
    try {
      final res = await ApiClient().get('/promos');
      final list = (res['data'] as List?) ?? [];
      final match = list.cast<Map>().where((p) => (p['code']?.toString().toUpperCase() ?? '') == code).firstOrNull;
      if (!mounted) return;
      if (match == null) {
        setState(() => _discount = 0);
        showMcbuAlert(context, title: 'Kode Tidak Valid', message: 'Kode promo "$code" tidak ditemukan atau sudah berakhir.', isError: true);
        return;
      }
      final disc = (match['discount_amount'] as num?)?.toInt() ?? 15000;
      setState(() => _discount = disc);
      showMcbuAlert(context, title: 'Promo Diterapkan', message: 'Kode $code berhasil diterapkan (potongan Rp${disc ~/ 1000}.000).');
    } catch (_) {
      if (!mounted) return;
      showMcbuAlert(context, title: 'Gagal Memeriksa Promo', message: 'Tidak dapat memvalidasi kode promo saat ini.', isError: true);
    }
  }

  Future<void> _payNow() async {
    if (_nameCtrl.text.trim().isEmpty || _phoneCtrl.text.trim().isEmpty) {
      showMcbuAlert(
        context,
        title: 'Data Belum Lengkap',
        message: 'Mohon isi nama lengkap dan nomor WhatsApp penumpang.',
        isError: true,
      );
      return;
    }

    try {
      final api = ApiClient()..setToken(authState.token);
      final schedulesRes = await api.get('/schedules');
      final schedules = (schedulesRes['data'] as List? ?? []);
      if (schedules.isNotEmpty) {
        final routePart = widget.routeTitle.split('(').first.trim();
        final cities = routePart.split('→').map((e) => e.trim().toLowerCase()).toList();
        final matched = schedules.cast<Map>().where((s) {
          final r = s['route'] as Map?;
          if (r == null || cities.length < 2) return false;
          final o = (r['origin_city']?.toString() ?? '').toLowerCase();
          final d = (r['destination_city']?.toString() ?? '').toLowerCase();
          return o.contains(cities[0]) && d.contains(cities[1]);
        }).firstOrNull;
        final scheduleId = (matched ?? schedules.first)['id'];
        final seatsRes = await api.get('/schedules/$scheduleId/seats');
        final stops = (seatsRes['stops'] as List? ?? []);
        final pickupId = stops.firstWhere((s) => s['stop_type'] == 'pickup', orElse: () => {'id': 1})['id'];
        final dropoffId = stops.firstWhere((s) => s['stop_type'] == 'dropoff', orElse: () => {'id': 2})['id'];

        final methodKey = _paymentMethod == 'VA BCA'
            ? 'va_bca'
            : (_paymentMethod == 'VA Mandiri' ? 'va_mandiri' : 'qris');
        final res = await api.post('/bookings', {
          'schedule_id': scheduleId,
          'pickup_stop_id': pickupId,
          'dropoff_stop_id': dropoffId,
          'payment_method': methodKey,
          if (_discount > 0 && _promoCtrl.text.trim().isNotEmpty)
            'promo_code': _promoCtrl.text.trim().toUpperCase(),
          'seats': widget.seats
              .map((s) => {
                    'seat_number': s,
                    'passenger_name': _nameCtrl.text.trim(),
                    'passenger_phone': _phoneCtrl.text.trim(),
                    'passenger_gender': 'L',
                  })
              .toList(),
        });
        final code = res['data']?['booking_code']?.toString();
        final serverTotal = (res['data']?['total_amount'] as num?)?.toInt() ?? 0;
        if (code != null && mounted) {
          Navigator.of(context).pushReplacement(
            MaterialPageRoute(
              builder: (_) => PaymentWaitingScreen(
                bookingCode: code,
                totalAmount: serverTotal,
                paymentMethod: _paymentMethod,
                seats: widget.seats,
              ),
            ),
          );
          return;
        }
      }
    } catch (_) {}

    if (!mounted) return;
    showDialog<void>(
      context: context,
      barrierDismissible: false,
      builder: (ctx) => Dialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(24)),
        child: Padding(
          padding: const EdgeInsets.all(24),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              Container(
                width: 64,
                height: 64,
                decoration: const BoxDecoration(color: _selectedRowMint, shape: BoxShape.circle),
                child: const Icon(Icons.check_circle_rounded, color: _headerGreen, size: 40),
              ),
              const SizedBox(height: 16),
              const Text('Pembayaran Berhasil', style: TextStyle(fontSize: 19, fontWeight: FontWeight.w800, color: _textDark)),
              const SizedBox(height: 6),
              Text(
                'Tiket kursi ${widget.seats.join(', ')} sudah aktif. Tunjukkan QR Code saat naik bus.',
                textAlign: TextAlign.center,
                style: const TextStyle(fontSize: 13, color: _textMuted, height: 1.4),
              ),
              const SizedBox(height: 20),
              SizedBox(
                width: double.infinity,
                height: 46,
                child: FilledButton(
                  onPressed: () {
                    Navigator.of(ctx).pop();
                    Navigator.of(context).pushAndRemoveUntil(
                      MaterialPageRoute(builder: (_) => const TicketDetailScreen()),
                      (route) => route.isFirst,
                    );
                  },
                  style: FilledButton.styleFrom(
                    backgroundColor: _ctaBlue,
                    foregroundColor: Colors.white,
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                  ),
                  child: const Text('Lihat E-Tiket', style: TextStyle(fontWeight: FontWeight.w700)),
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
    final subtotal = widget.seats.length * 95000;
    final total = (subtotal - _discount).clamp(0, subtotal);

    return Scaffold(
      backgroundColor: _bgMint,
      appBar: AppBar(
        backgroundColor: _headerGreen,
        foregroundColor: Colors.white,
        elevation: 0,
        title: const Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text('Checkout', style: TextStyle(fontSize: 18, fontWeight: FontWeight.w700)),
            Text('Pembayaran aman', style: TextStyle(fontSize: 11, color: Color(0xFFC9DED5))),
          ],
        ),
        actions: const [
          Padding(
            padding: EdgeInsets.only(right: 16),
            child: CircleAvatar(
              radius: 14,
              backgroundColor: Colors.white12,
              child: Icon(Icons.check, size: 16, color: Color(0xFFB7F36B)),
            ),
          ),
        ],
      ),
      body: ListView(
        physics: const AlwaysScrollableScrollPhysics(),
        padding: const EdgeInsets.all(18),
        children: [
          // Passenger Card
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(16),
              border: Border.all(color: _borderSage),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    Container(
                      width: 28,
                      height: 28,
                      decoration: BoxDecoration(color: _selectedRowMint, borderRadius: BorderRadius.circular(8)),
                      child: const Icon(Icons.person_outline_rounded, size: 17, color: _headerGreen),
                    ),
                    const SizedBox(width: 12),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const Text('PENUMPANG', style: TextStyle(fontSize: 9, fontWeight: FontWeight.w700, color: _textMuted)),
                          TextField(
                            controller: _nameCtrl,
                            style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w600, color: _textDark),
                            decoration: const InputDecoration(border: InputBorder.none, isDense: true, contentPadding: EdgeInsets.zero),
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
                const Divider(height: 16, color: _borderSage),
                Row(
                  children: [
                    Container(
                      width: 28,
                      height: 28,
                      decoration: BoxDecoration(color: _selectedRowMint, borderRadius: BorderRadius.circular(8)),
                      child: const Icon(Icons.phone_outlined, size: 16, color: _headerGreen),
                    ),
                    const SizedBox(width: 12),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const Text('NO. WHATSAPP', style: TextStyle(fontSize: 9, fontWeight: FontWeight.w700, color: _textMuted)),
                          TextField(
                            controller: _phoneCtrl,
                            keyboardType: TextInputType.phone,
                            style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w600, color: _textDark),
                            decoration: const InputDecoration(border: InputBorder.none, isDense: true, contentPadding: EdgeInsets.zero),
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
          const SizedBox(height: 18),

          const Text('Metode pembayaran', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w700, color: _textDark)),
          const SizedBox(height: 2),
          const Text('Pilih metode yang paling nyaman', style: TextStyle(fontSize: 11, color: _textMuted)),
          const SizedBox(height: 12),

          // Payment Card
          Material(
            color: Colors.white,
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(16),
              side: const BorderSide(color: _borderSage),
            ),
            clipBehavior: Clip.antiAlias,
            child: Column(
              children: [
                ('QRIS', 'GoPay  ·  OVO  ·  DANA  ·  Mobile Banking', Icons.qr_code_2_rounded),
                ('VA BCA', 'Virtual Account BCA Otomatis', Icons.account_balance_rounded),
                ('VA Mandiri', 'Virtual Account Mandiri Otomatis', Icons.account_balance_wallet_rounded),
              ].asMap().entries.map((entry) {
                final i = entry.key;
                final m = entry.value;
                final selected = _paymentMethod == m.$1;
                return Column(
                  children: [
                    InkWell(
                      onTap: () => setState(() => _paymentMethod = m.$1),
                      child: Container(
                        color: selected ? _selectedRowMint : Colors.white,
                        padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
                        child: Row(
                          children: [
                            Container(
                              width: 32,
                              height: 32,
                              decoration: BoxDecoration(
                                color: selected ? Colors.white : _selectedRowMint,
                                borderRadius: BorderRadius.circular(8),
                              ),
                              child: Icon(m.$3, size: 18, color: _headerGreen),
                            ),
                            const SizedBox(width: 12),
                            Expanded(
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(m.$1, style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w600, color: _textDark)),
                                  Text(m.$2, style: const TextStyle(fontSize: 10, color: _textMuted)),
                                ],
                              ),
                            ),
                            Icon(
                              selected ? Icons.check_circle_rounded : Icons.radio_button_unchecked,
                              size: 20,
                              color: selected ? _ctaBlue : _textMuted,
                            ),
                          ],
                        ),
                      ),
                    ),
                    if (i < 2) const Divider(height: 1, color: _borderSage),
                  ],
                );
              }).toList(),
            ),
          ),
          const SizedBox(height: 14),

          // Promo Card
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 7),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(14),
              border: Border.all(color: _borderSage),
            ),
            child: Row(
              children: [
                Container(
                  width: 28,
                  height: 28,
                  decoration: BoxDecoration(color: _selectedRowMint, borderRadius: BorderRadius.circular(8)),
                  child: const Center(child: Text('%', style: TextStyle(fontWeight: FontWeight.w800, color: _headerGreen))),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: TextField(
                    controller: _promoCtrl,
                    style: const TextStyle(fontSize: 13),
                    decoration: const InputDecoration(
                      hintText: 'Masukkan kode promo',
                      hintStyle: TextStyle(color: Color(0xFF85938B), fontSize: 13),
                      border: InputBorder.none,
                      isDense: true,
                    ),
                  ),
                ),
                FilledButton(
                  onPressed: _applyPromo,
                  style: FilledButton.styleFrom(
                    backgroundColor: _ctaBlue,
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(11)),
                  ),
                  child: const Text('Pakai', style: TextStyle(fontSize: 13, fontWeight: FontWeight.w600)),
                ),
              ],
            ),
          ),
          const SizedBox(height: 14),

          // Ticket Summary Card
          Container(
            padding: const EdgeInsets.all(16),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(18),
              border: Border.all(color: _borderSage),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Text('RINGKASAN PERJALANAN', style: TextStyle(fontSize: 10, fontWeight: FontWeight.w700, color: _textMuted)),
                    Text(_countdownText, style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w700, color: _headerGreen)),
                  ],
                ),
                const SizedBox(height: 6),
                Text(widget.routeTitle, style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w800, color: _headerGreen)),
                Text('${widget.busClass} · Kursi ${widget.seats.join(', ')}', style: const TextStyle(fontSize: 12, color: _textMuted)),
                const Divider(height: 24, color: _borderSage),
                _SummaryRow(label: 'Harga Tiket (${widget.seats.length}x)', value: 'Rp${subtotal ~/ 1000}.000'),
                _SummaryRow(label: 'Diskon Promo', value: _discount > 0 ? '-Rp${_discount ~/ 1000}.000' : 'Rp0'),
                const _SummaryRow(label: 'Biaya Layanan', value: 'Rp0'),
                const Divider(height: 20, color: _borderSage),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Text('Total Bayar', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w700, color: _textDark)),
                    Text('Rp${total ~/ 1000}.000', style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w800, color: _headerGreen)),
                  ],
                ),
              ],
            ),
          ),
        ],
      ),
      bottomNavigationBar: Container(
        padding: const EdgeInsets.all(16),
        color: Colors.white,
        child: SizedBox(
          height: 50,
          child: FilledButton(
            onPressed: _payNow,
            style: FilledButton.styleFrom(
              backgroundColor: _ctaBlue,
              foregroundColor: Colors.white,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
            ),
            child: const Text('Bayar Sekarang', style: TextStyle(fontSize: 15, fontWeight: FontWeight.w700)),
          ),
        ),
      ),
    );
  }
}

class PaymentWaitingScreen extends StatefulWidget {
  const PaymentWaitingScreen({
    super.key,
    required this.bookingCode,
    required this.totalAmount,
    required this.paymentMethod,
    required this.seats,
  });

  final String bookingCode;
  final int totalAmount;
  final String paymentMethod;
  final List<String> seats;

  @override
  State<PaymentWaitingScreen> createState() => _PaymentWaitingScreenState();
}

class _PaymentWaitingScreenState extends State<PaymentWaitingScreen> {
  int _remainingSeconds = 15 * 60;
  Timer? _timer;
  bool _submitting = false;

  @override
  void initState() {
    super.initState();
    _timer = Timer.periodic(const Duration(seconds: 1), (_) {
      if (_remainingSeconds <= 0) {
        _timer?.cancel();
        return;
      }
      if (mounted) setState(() => _remainingSeconds--);
    });
  }

  @override
  void dispose() {
    _timer?.cancel();
    super.dispose();
  }

  String get _formattedCountdown {
    final m = (_remainingSeconds ~/ 60).toString().padLeft(2, '0');
    final s = (_remainingSeconds % 60).toString().padLeft(2, '0');
    return '$m:$s';
  }

  Future<void> _confirmPayment() async {
    setState(() => _submitting = true);
    try {
      final api = ApiClient()..setToken(authState.token);
      await api.post('/bookings/${widget.bookingCode}/simulate-pay', {});
    } catch (_) {}

    if (!mounted) return;
    ticketsRefreshTick.value++;
    setState(() => _submitting = false);
    showDialog<void>(
      context: context,
      barrierDismissible: false,
      builder: (ctx) => Dialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(24)),
        child: Padding(
          padding: const EdgeInsets.all(24),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              Container(
                width: 64,
                height: 64,
                decoration: const BoxDecoration(color: Color(0xFFE8F5E9), shape: BoxShape.circle),
                child: const Icon(Icons.check_circle_rounded, color: Color(0xFF0B4F36), size: 40),
              ),
              const SizedBox(height: 16),
              const Text('Pembayaran Berhasil', style: TextStyle(fontSize: 19, fontWeight: FontWeight.w800)),
              const SizedBox(height: 6),
              Text(
                'Tiket ${widget.bookingCode} (${widget.seats.join(', ')}) sudah aktif. Tunjukkan QR Code saat naik bus.',
                textAlign: TextAlign.center,
                style: const TextStyle(fontSize: 13, color: Colors.black54),
              ),
              const SizedBox(height: 20),
              SizedBox(
                width: double.infinity,
                child: FilledButton(
                  onPressed: () {
                    Navigator.of(ctx).pop();
                    Navigator.of(context).popUntil((r) => r.isFirst);
                  },
                  child: const Text('Selesai'),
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
    return Scaffold(
      appBar: AppBar(
        backgroundColor: const Color(0xFF0B4F36),
        foregroundColor: Colors.white,
        title: const Text('Menunggu Pembayaran'),
      ),
      body: Padding(
        padding: const EdgeInsets.all(20),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: const Color(0xFFFFF8E1),
                borderRadius: BorderRadius.circular(14),
                border: Border.all(color: const Color(0xFFF6B922)),
              ),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text('Selesaikan pembayaran dalam', style: TextStyle(fontWeight: FontWeight.w600)),
                  Text(_formattedCountdown, style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w800, color: Color(0xFFB45309))),
                ],
              ),
            ),
            const SizedBox(height: 20),
            Card(
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text('Kode Booking: ${widget.bookingCode}', style: const TextStyle(fontWeight: FontWeight.w800, fontSize: 16)),
                    const SizedBox(height: 8),
                    Text('Metode: ${widget.paymentMethod}'),
                    Text('Kursi: ${widget.seats.join(', ')}'),
                    const Divider(height: 24),
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        const Text('Total Tagihan', style: TextStyle(fontWeight: FontWeight.w600)),
                        Text('Rp${widget.totalAmount}', style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w800, color: Color(0xFF0B4F36))),
                      ],
                    ),
                  ],
                ),
              ),
            ),
            const Spacer(),
            FilledButton(
              onPressed: _submitting ? null : _confirmPayment,
              style: FilledButton.styleFrom(
                backgroundColor: const Color(0xFF1D4ED8),
                padding: const EdgeInsets.symmetric(vertical: 16),
              ),
              child: Text(_submitting ? 'Memproses...' : 'Saya Sudah Bayar', style: const TextStyle(fontWeight: FontWeight.w700)),
            ),
          ],
        ),
      ),
    );
  }
}

class _SummaryRow extends StatelessWidget {
  const _SummaryRow({required this.label, required this.value});

  final String label;
  final String value;

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 4),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label, style: const TextStyle(fontSize: 13, color: Color(0xFF718078))),
          Text(value, style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w600, color: Color(0xFF15251F))),
        ],
      ),
    );
  }
}
