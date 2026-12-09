import 'package:flutter/material.dart';
import '../../core/theme/app_colors.dart';
import '../../core/widgets/mcbu_app_bar.dart';

class VoucherScreen extends StatefulWidget {
  const VoucherScreen({super.key});

  @override
  State<VoucherScreen> createState() => _VoucherScreenState();
}

class _VoucherScreenState extends State<VoucherScreen> {
  int _mainTab = 0; // 0: Tiket Bundling, 1: Voucher Saya
  int _subTab = 0; // 0: Beli Tiket, 1: Tiket Saya, 2: Riwayat Pembelian

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.surface,
      appBar: const McbuAppBar(title: 'Voucher', showNotification: false),
      body: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                _TabButton(label: 'Tiket Bundling', active: _mainTab == 0, onTap: () => setState(() => _mainTab = 0)),
                const SizedBox(width: 8),
                _TabButton(label: 'Voucher Saya', active: _mainTab == 1, onTap: () => setState(() => _mainTab = 1)),
              ],
            ),
            const SizedBox(height: 18),
            const Text('Voucher Tersedia', style: TextStyle(fontSize: 15, fontWeight: FontWeight.w700)),
            const SizedBox(height: 12),
            Row(
              children: [
                _TabButton(label: 'Beli Tiket', active: _subTab == 0, onTap: () => setState(() => _subTab = 0)),
                const SizedBox(width: 8),
                _TabButton(label: 'Tiket Saya', active: _subTab == 1, onTap: () => setState(() => _subTab = 1)),
                const SizedBox(width: 8),
                _TabButton(label: 'Riwayat Pembelian', active: _subTab == 2, onTap: () => setState(() => _subTab = 2)),
              ],
            ),
            const Expanded(
              child: Center(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Icon(Icons.confirmation_number_outlined, size: 72, color: AppColors.seatOccupied),
                    SizedBox(height: 12),
                    Text('Belum ada voucher tersedia', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w600, color: AppColors.textSecondary)),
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

class _TabButton extends StatelessWidget {
  const _TabButton({required this.label, required this.active, required this.onTap});

  final String label;
  final bool active;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 8),
        decoration: BoxDecoration(
          color: active ? AppColors.primary : AppColors.background,
          borderRadius: BorderRadius.circular(8),
        ),
        child: Text(
          label,
          style: TextStyle(
            fontSize: 12,
            fontWeight: FontWeight.w700,
            color: active ? Colors.white : AppColors.primary,
          ),
        ),
      ),
    );
  }
}
