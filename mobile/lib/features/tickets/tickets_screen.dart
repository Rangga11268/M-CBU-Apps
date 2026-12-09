import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import '../../core/theme/app_colors.dart';
import '../../core/widgets/mcbu_app_bar.dart';
import '../../core/widgets/nav_icons.dart';

class TicketsScreen extends StatelessWidget {
  const TicketsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: const McbuAppBar(title: 'Tiket Saya'),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          InkWell(
            onTap: () {
              Navigator.of(context).push(
                MaterialPageRoute(builder: (_) => const TicketDetailScreen()),
              );
            },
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
                      const Row(
                        children: [
                          CustomNavIcon(type: NavIconType.ticket, active: true, size: 20),
                          SizedBox(width: 8),
                          Text('CBU-20261209-8F2A', style: TextStyle(fontWeight: FontWeight.w800, color: AppColors.primary)),
                        ],
                      ),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                        decoration: BoxDecoration(
                          color: AppColors.success.withValues(alpha: 0.12),
                          borderRadius: BorderRadius.circular(8),
                        ),
                        child: const Text('LUNAS', style: TextStyle(color: AppColors.success, fontSize: 11, fontWeight: FontWeight.w700)),
                      ),
                    ],
                  ),
                  const SizedBox(height: 10),
                  const Text('Bandung → Bogor (MGI-01 AC Bisnis)', style: TextStyle(fontSize: 15, fontWeight: FontWeight.w700)),
                  const SizedBox(height: 4),
                  const Text('Kursi 1A • Term. Leuwipanjang → Term. Baranangsiang', style: TextStyle(fontSize: 12, color: AppColors.textSecondary)),
                  const SizedBox(height: 10),
                  const Text('Tap untuk lihat E-Tiket & QR Code ›', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w700, color: AppColors.accent)),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }
}

class TicketDetailScreen extends StatelessWidget {
  const TicketDetailScreen({super.key});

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
                    icon: const CustomNavIcon(type: NavIconType.scanner, active: true, size: 18),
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
                    icon: const CustomNavIcon(type: NavIconType.profile, active: true, size: 18),
                    label: const Text('CS WhatsApp', style: TextStyle(fontWeight: FontWeight.w700)),
                  ),
                ),
              ],
            ),
          ],
        ),
      ),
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
