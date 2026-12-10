import 'dart:async';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import '../../core/auth/auth_state.dart';
import '../../core/theme/app_colors.dart';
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
  final _nameCtrl = TextEditingController(text: authState.userName ?? 'Budi Santoso');
  final _phoneCtrl = TextEditingController(text: '081234567890');
  final _promoCtrl = TextEditingController();
  String _paymentMethod = 'QRIS';
  String _pickupStop = 'Terminal Keberangkatan Utama';
  String _dropoffStop = 'Terminal Tujuan Akhir';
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

  void _applyPromo() {
    final code = _promoCtrl.text.trim().toUpperCase();
    if (code.isEmpty) return;
    setState(() => _discount = 15000);
    showMcbuAlert(context, title: 'Promo Diterapkan', message: 'Kode $code berhasil diterapkan (potongan Rp15.000).');
  }

  void _payNow() {
    if (_nameCtrl.text.trim().isEmpty || _phoneCtrl.text.trim().isEmpty) {
      showMcbuAlert(
        context,
        title: 'Data Belum Lengkap',
        message: 'Mohon isi nama lengkap dan nomor WhatsApp penumpang.',
        isError: true,
      );
      return;
    }

    final subtotal = widget.seats.length * 95000;
    final total = (subtotal - _discount).clamp(0, subtotal);

    showModalBottomSheet<void>(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(24))),
      builder: (ctx) => Padding(
        padding: const EdgeInsets.fromLTRB(20, 16, 20, 28),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            Center(
              child: Container(
                width: 40,
                height: 4,
                margin: const EdgeInsets.only(bottom: 14),
                decoration: BoxDecoration(color: AppColors.border, borderRadius: BorderRadius.circular(4)),
              ),
            ),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text('M-CBU Pay (Sandbox)', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w800, color: AppColors.primary)),
                Text('Rp${total ~/ 1000}.000', style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w800, color: AppColors.primary)),
              ],
            ),
            const SizedBox(height: 4),
            Text('Order ID: CBU-20261210-8F2A • $_paymentMethod', style: const TextStyle(fontSize: 12, color: AppColors.textSecondary)),
            const Divider(height: 24),
            if (_paymentMethod == 'QRIS') ...[
              Center(
                child: Container(
                  padding: const EdgeInsets.all(14),
                  decoration: BoxDecoration(
                    color: Colors.white,
                    borderRadius: BorderRadius.circular(14),
                    border: Border.all(color: AppColors.border),
                  ),
                  child: const Icon(Icons.qr_code_2_rounded, size: 140, color: AppColors.textPrimary),
                ),
              ),
              const SizedBox(height: 10),
              const Text(
                'Scan QRIS di atas dengan GoPay, OVO, DANA, atau Mobile Banking',
                textAlign: TextAlign.center,
                style: TextStyle(fontSize: 12, color: AppColors.textSecondary),
              ),
            ] else ...[
              Container(
                padding: const EdgeInsets.all(14),
                decoration: BoxDecoration(
                  color: AppColors.background,
                  borderRadius: BorderRadius.circular(12),
                  border: Border.all(color: AppColors.border),
                ),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text('Nomor Virtual Account', style: TextStyle(fontSize: 11, color: AppColors.textSecondary)),
                        SizedBox(height: 2),
                        Text('8801 0812 3456 7890', style: TextStyle(fontSize: 16, fontWeight: FontWeight.w800, color: AppColors.primary)),
                      ],
                    ),
                    IconButton(
                      onPressed: () {
                        Clipboard.setData(const ClipboardData(text: '8801081234567890'));
                        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Nomor VA disalin')));
                      },
                      icon: const Icon(Icons.copy_rounded, color: AppColors.primary),
                    ),
                  ],
                ),
              ),
            ],
            const SizedBox(height: 20),
            SizedBox(
              height: 48,
              child: FilledButton(
                onPressed: () {
                  Navigator.of(ctx).pop();
                  showMcbuAlert(
                    context,
                    title: 'Pembayaran Berhasil',
                    message: 'Tiket untuk kursi ${widget.seats.join(', ')} telah lunas via $_paymentMethod.',
                    onConfirm: () {
                      Navigator.of(context).pushReplacement(
                        MaterialPageRoute(builder: (_) => const TicketDetailScreen()),
                      );
                    },
                  );
                },
                style: FilledButton.styleFrom(
                  backgroundColor: AppColors.accent,
                  foregroundColor: Colors.white,
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                ),
                child: const Text('Saya Sudah Bayar (Simulasi)', style: TextStyle(fontWeight: FontWeight.w700)),
              ),
            ),
          ],
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final subtotal = widget.seats.length * 95000;
    final total = (subtotal - _discount).clamp(0, subtotal);

    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: const McbuAppBar(title: 'Checkout & Pembayaran', showNotification: false),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          // Live Countdown Banner
          Container(
            padding: const EdgeInsets.all(14),
            decoration: BoxDecoration(
              color: AppColors.accent.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(12),
              border: Border.all(color: AppColors.accent.withValues(alpha: 0.3)),
            ),
            child: Row(
              children: [
                const Icon(Icons.timer_outlined, color: AppColors.accent, size: 20),
                const SizedBox(width: 8),
                Expanded(
                  child: Text(
                    'Selesaikan pembayaran dalam $_countdownText agar kursi tidak terlepas.',
                    style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w700, color: AppColors.accent),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 14),

          // Ringkasan Perjalanan & Titik Naik/Turun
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
                Text(widget.routeTitle, style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w800, color: AppColors.primary)),
                const SizedBox(height: 4),
                Text('${widget.busClass} • Kursi: ${widget.seats.join(', ')}', style: const TextStyle(fontSize: 13, color: AppColors.textSecondary)),
                const Divider(height: 22),
                DropdownButtonFormField<String>(
                  value: _pickupStop,
                  decoration: InputDecoration(
                    labelText: 'Titik Naik (Boarding)',
                    border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                    contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
                  ),
                  items: const [
                    DropdownMenuItem(value: 'Terminal Keberangkatan Utama', child: Text('Terminal Keberangkatan Utama')),
                    DropdownMenuItem(value: 'Pool / Agen Perwakilan', child: Text('Pool / Agen Perwakilan')),
                  ],
                  onChanged: (v) => setState(() => _pickupStop = v ?? _pickupStop),
                ),
                const SizedBox(height: 12),
                DropdownButtonFormField<String>(
                  value: _dropoffStop,
                  decoration: InputDecoration(
                    labelText: 'Titik Turun (Drop-off)',
                    border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                    contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
                  ),
                  items: const [
                    DropdownMenuItem(value: 'Terminal Tujuan Akhir', child: Text('Terminal Tujuan Akhir')),
                    DropdownMenuItem(value: 'Gerbang Tol / Agen Tujuan', child: Text('Gerbang Tol / Agen Tujuan')),
                  ],
                  onChanged: (v) => setState(() => _dropoffStop = v ?? _dropoffStop),
                ),
              ],
            ),
          ),
          const SizedBox(height: 14),

          // Data Penumpang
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
                const Text('Data Penumpang', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w700)),
                const SizedBox(height: 12),
                TextField(
                  controller: _nameCtrl,
                  decoration: InputDecoration(
                    labelText: 'Nama Lengkap',
                    border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                  ),
                ),
                const SizedBox(height: 12),
                TextField(
                  controller: _phoneCtrl,
                  keyboardType: TextInputType.phone,
                  decoration: InputDecoration(
                    labelText: 'Nomor WhatsApp',
                    border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 14),

          // Kode Promo
          Container(
            padding: const EdgeInsets.all(16),
            decoration: BoxDecoration(
              color: AppColors.surface,
              borderRadius: BorderRadius.circular(16),
              border: Border.all(color: AppColors.border),
            ),
            child: Row(
              children: [
                Expanded(
                  child: TextField(
                    controller: _promoCtrl,
                    decoration: InputDecoration(
                      hintText: 'Kode Promo (mis. MCBU20)',
                      border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                      contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
                    ),
                  ),
                ),
                const SizedBox(width: 10),
                FilledButton(
                  onPressed: _applyPromo,
                  style: FilledButton.styleFrom(
                    backgroundColor: AppColors.primary,
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                    padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
                  ),
                  child: const Text('Pakai', style: TextStyle(fontWeight: FontWeight.w700)),
                ),
              ],
            ),
          ),
          const SizedBox(height: 14),

          // Metode Pembayaran & Rincian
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
                const Text('Metode Pembayaran', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w700)),
                const SizedBox(height: 8),
                ...[
                  ('QRIS', 'Instan via GoPay, OVO, DANA, Mobile Banking'),
                  ('VA BCA', 'Virtual Account BCA otomatis'),
                  ('VA Mandiri', 'Virtual Account Mandiri otomatis'),
                ].map((m) => RadioListTile<String>(
                      contentPadding: EdgeInsets.zero,
                      title: Text(m.$1, style: const TextStyle(fontWeight: FontWeight.w700)),
                      subtitle: Text(m.$2, style: const TextStyle(fontSize: 11, color: AppColors.textSecondary)),
                      value: m.$1,
                      groupValue: _paymentMethod,
                      activeColor: AppColors.primary,
                      onChanged: (v) => setState(() => _paymentMethod = v ?? 'QRIS'),
                    )),
                const Divider(height: 20),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text('Subtotal (${widget.seats.length} kursi)', style: const TextStyle(fontSize: 13, color: AppColors.textSecondary)),
                    Text('Rp${subtotal ~/ 1000}.000', style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w600)),
                  ],
                ),
                if (_discount > 0) ...[
                  const SizedBox(height: 4),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text('Diskon Promo', style: TextStyle(fontSize: 13, color: AppColors.success)),
                      Text('-Rp${_discount ~/ 1000}.000', style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w700, color: AppColors.success)),
                    ],
                  ),
                ],
              ],
            ),
          ),
        ],
      ),
      bottomNavigationBar: Container(
        padding: const EdgeInsets.all(16),
        decoration: const BoxDecoration(
          color: AppColors.surface,
          border: Border(top: BorderSide(color: AppColors.border)),
        ),
        child: Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text('Total Bayar', style: TextStyle(fontSize: 11, color: AppColors.textSecondary)),
                Text('Rp${total ~/ 1000}.000', style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w800, color: AppColors.primary)),
              ],
            ),
            FilledButton(
              onPressed: _payNow,
              style: FilledButton.styleFrom(
                backgroundColor: AppColors.accent,
                foregroundColor: Colors.white,
                padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 14),
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              ),
              child: const Text('Bayar Sekarang', style: TextStyle(fontWeight: FontWeight.w700)),
            ),
          ],
        ),
      ),
    );
  }
}
