import 'package:flutter/material.dart';
import '../../core/theme/app_colors.dart';
import '../../core/widgets/mcbu_app_bar.dart';
import '../../core/widgets/nav_icons.dart';

class CrewCheckInScreen extends StatefulWidget {
  const CrewCheckInScreen({super.key});

  @override
  State<CrewCheckInScreen> createState() => _CrewCheckInScreenState();
}

class _CrewCheckInScreenState extends State<CrewCheckInScreen> {
  final _codeController = TextEditingController();
  String? _statusMessage;

  @override
  void dispose() {
    _codeController.dispose();
    super.dispose();
  }

  void _verifyTicket() {
    final code = _codeController.text.trim();
    if (code.isEmpty) return;
    setState(() {
      _statusMessage = 'Tiket $code valid — Check-in berhasil.';
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: const McbuAppBar(title: 'Mode Petugas (Check-in)'),
      body: Padding(
        padding: const EdgeInsets.all(20),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            TextField(
              controller: _codeController,
              decoration: InputDecoration(
                labelText: 'Kode Booking / QR Token',
                hintText: 'Contoh: CBU-20261209-8F2A',
                filled: true,
                fillColor: AppColors.surface,
                border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
              ),
            ),
            const SizedBox(height: 12),
            SizedBox(
              height: 48,
              child: FilledButton.icon(
                onPressed: _verifyTicket,
                style: FilledButton.styleFrom(
                  backgroundColor: AppColors.accent,
                  foregroundColor: Colors.white,
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                ),
                icon: const CustomNavIcon(type: NavIconType.scanner, active: true, size: 20),
                label: const Text('Validasi & Check-In', style: TextStyle(fontWeight: FontWeight.w700)),
              ),
            ),
            if (_statusMessage != null) ...[
              const SizedBox(height: 16),
              Container(
                padding: const EdgeInsets.all(14),
                decoration: BoxDecoration(
                  color: AppColors.success.withValues(alpha: 0.12),
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Text(_statusMessage!, style: const TextStyle(color: AppColors.success, fontWeight: FontWeight.w700)),
              ),
            ],
          ],
        ),
      ),
    );
  }
}
