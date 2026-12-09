import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import '../../core/auth/auth_state.dart';
import '../../core/theme/app_colors.dart';

class ProfileScreen extends StatelessWidget {
  const ProfileScreen({super.key, required this.onLogout});

  final VoidCallback onLogout;

  @override
  Widget build(BuildContext context) {
    final name = authState.userName ?? 'Pengguna';
    final email = authState.userEmail ?? '-';
    final isCrew = authState.isCrew;

    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: SystemUiOverlayStyle.light,
      child: Scaffold(
        backgroundColor: AppColors.background,
        body: SingleChildScrollView(
          child: Column(
            children: [
              // Header Hijau Botol + Floating Profile Card
              Stack(
                clipBehavior: Clip.none,
                children: [
                  Container(
                    width: double.infinity,
                    padding: const EdgeInsets.fromLTRB(20, 52, 20, 80),
                    decoration: const BoxDecoration(
                      gradient: LinearGradient(
                        colors: [Color(0xFF0E6444), AppColors.primary, AppColors.primaryDark],
                        begin: Alignment.topLeft,
                        end: Alignment.bottomRight,
                      ),
                      borderRadius: BorderRadius.vertical(bottom: Radius.circular(24)),
                    ),
                    child: const Text(
                      'Profil',
                      style: TextStyle(color: Colors.white, fontSize: 20, fontWeight: FontWeight.w800),
                    ),
                  ),
                  Padding(
                    padding: const EdgeInsets.fromLTRB(16, 102, 16, 0),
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
                            children: [
                              CircleAvatar(
                                radius: 28,
                                backgroundColor: AppColors.primary.withValues(alpha: 0.14),
                                child: Text(
                                  name.isNotEmpty ? name[0].toUpperCase() : 'U',
                                  style: const TextStyle(color: AppColors.primary, fontSize: 22, fontWeight: FontWeight.w800),
                                ),
                              ),
                              const SizedBox(width: 14),
                              Expanded(
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Text(name, style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w800)),
                                    const SizedBox(height: 2),
                                    Text(email, style: const TextStyle(fontSize: 13, color: AppColors.textSecondary)),
                                  ],
                                ),
                              ),
                            ],
                          ),
                          const Divider(height: 24),
                          Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              Container(
                                padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                                decoration: BoxDecoration(
                                  border: Border.all(color: AppColors.primary),
                                  borderRadius: BorderRadius.circular(8),
                                ),
                                child: Text(
                                  isCrew ? 'Petugas' : 'Penumpang',
                                  style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w700, color: AppColors.primary),
                                ),
                              ),
                              if (!isCrew) ...[
                                const Column(
                                  children: [
                                    Text('Loyalty Point', style: TextStyle(fontSize: 11, color: AppColors.textSecondary)),
                                    Text('1.250', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w800, color: AppColors.primary)),
                                  ],
                                ),
                                const Column(
                                  children: [
                                    Text('Perjalanan', style: TextStyle(fontSize: 11, color: AppColors.textSecondary)),
                                    Text('4', style: TextStyle(fontSize: 14, fontWeight: FontWeight.w800, color: AppColors.accent)),
                                  ],
                                ),
                              ],
                              const Icon(Icons.chevron_right, color: AppColors.textSecondary),
                            ],
                          ),
                        ],
                      ),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 16),

              // Menu List: Akun & Transaksi
              if (!isCrew) ...[
                Material(
                  color: AppColors.surface,
                  child: const Column(
                    children: [
                      ListTile(
                        contentPadding: EdgeInsets.symmetric(horizontal: 20, vertical: 4),
                        leading: Icon(Icons.group_rounded, color: AppColors.primary, size: 22),
                        title: Text('Data Penumpang Tersimpan', style: TextStyle(fontWeight: FontWeight.w600)),
                        trailing: Icon(Icons.chevron_right),
                      ),
                      Divider(height: 1),
                      ListTile(
                        contentPadding: EdgeInsets.symmetric(horizontal: 20, vertical: 4),
                        leading: Icon(Icons.receipt_long_rounded, color: AppColors.primary, size: 22),
                        title: Text('Riwayat Transaksi', style: TextStyle(fontWeight: FontWeight.w600)),
                        trailing: Icon(Icons.chevron_right),
                      ),
                      Divider(height: 1),
                      ListTile(
                        contentPadding: EdgeInsets.symmetric(horizontal: 20, vertical: 4),
                        leading: Icon(Icons.local_offer_rounded, color: AppColors.primary, size: 22),
                        title: Text('Voucher & Promo Saya', style: TextStyle(fontWeight: FontWeight.w600)),
                        trailing: Icon(Icons.chevron_right),
                      ),
                    ],
                  ),
                ),
                const SizedBox(height: 12),
              ],

              // Menu List: Pengaturan & Bantuan
              Material(
                color: AppColors.surface,
                child: Column(
                  children: [
                    const ListTile(
                      contentPadding: EdgeInsets.symmetric(horizontal: 20, vertical: 4),
                      leading: Icon(Icons.person_rounded, color: AppColors.primary, size: 22),
                      title: Text('Pengaturan Akun', style: TextStyle(fontWeight: FontWeight.w600)),
                      trailing: Icon(Icons.chevron_right),
                    ),
                    const Divider(height: 1),
                    const ListTile(
                      contentPadding: EdgeInsets.symmetric(horizontal: 20, vertical: 4),
                      leading: Icon(Icons.lock_rounded, color: AppColors.primary, size: 22),
                      title: Text('Keamanan', style: TextStyle(fontWeight: FontWeight.w600)),
                      trailing: Icon(Icons.chevron_right),
                    ),
                    const Divider(height: 1),
                    const ListTile(
                      contentPadding: EdgeInsets.symmetric(horizontal: 20, vertical: 4),
                      leading: Icon(Icons.info_rounded, color: AppColors.primary, size: 22),
                      title: Text('Tentang M-CBU Apps', style: TextStyle(fontWeight: FontWeight.w600)),
                      trailing: Icon(Icons.chevron_right),
                    ),
                    const Divider(height: 1),
                    const ListTile(
                      contentPadding: EdgeInsets.symmetric(horizontal: 20, vertical: 4),
                      leading: Icon(Icons.support_agent_rounded, color: AppColors.primary, size: 22),
                      title: Text('Pusat Bantuan', style: TextStyle(fontWeight: FontWeight.w600)),
                      trailing: Icon(Icons.chevron_right),
                    ),
                    const Divider(height: 1),
                    ListTile(
                      contentPadding: const EdgeInsets.symmetric(horizontal: 20, vertical: 4),
                      onTap: () {
                        authState.logout();
                        onLogout();
                      },
                      leading: const Icon(Icons.logout, color: AppColors.danger),
                      title: const Text('Keluar Akun', style: TextStyle(color: AppColors.danger, fontWeight: FontWeight.w700)),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 28),
              const Text('Versi 1.0.0', style: TextStyle(fontSize: 12, color: AppColors.textSecondary)),
              const SizedBox(height: 2),
              const Text('Copyright © 2026 M-CBU Apps', style: TextStyle(fontSize: 12, color: AppColors.textSecondary)),
              const SizedBox(height: 24),
            ],
          ),
        ),
      ),
    );
  }
}
