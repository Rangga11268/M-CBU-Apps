import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import '../auth/auth_state.dart';
import '../network/api_client.dart';
import '../theme/app_colors.dart';

void showMcbuAlert(
  BuildContext context, {
  required String title,
  required String message,
  bool isError = false,
  VoidCallback? onConfirm,
}) {
  showDialog<void>(
    context: context,
    builder: (ctx) => AlertDialog(
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(18)),
      title: Row(
        children: [
          Icon(
            isError ? Icons.error_outline_rounded : Icons.check_circle_outline_rounded,
            color: isError ? AppColors.danger : AppColors.primary,
          ),
          const SizedBox(width: 8),
          Expanded(
            child: Text(
              title,
              style: TextStyle(
                fontSize: 16,
                fontWeight: FontWeight.w800,
                color: isError ? AppColors.danger : AppColors.primary,
              ),
            ),
          ),
        ],
      ),
      content: Text(message, style: const TextStyle(fontSize: 13, height: 1.4)),
      actions: [
        FilledButton(
          onPressed: () {
            Navigator.of(ctx).pop();
            onConfirm?.call();
          },
          style: FilledButton.styleFrom(
            backgroundColor: isError ? AppColors.danger : AppColors.primary,
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
          ),
          child: const Text('OK', style: TextStyle(fontWeight: FontWeight.w700)),
        ),
      ],
    ),
  );
}

void showCsSupportSheet(BuildContext context, {String? bookingCode}) {
  const waNumber = '6285195909137'; // WA CS Resmi MGI-CBU
  final msg = bookingCode != null ? 'Halo CS M-CBU, saya butuh bantuan untuk kode booking $bookingCode' : 'Halo CS M-CBU Apps, saya butuh bantuan';
  final waUrl = 'https://wa.me/$waNumber?text=${Uri.encodeComponent(msg)}';

  showModalBottomSheet<void>(
    context: context,
    shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
    builder: (ctx) => Padding(
      padding: const EdgeInsets.all(20),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text('Pusat Bantuan & CS M-CBU', style: TextStyle(fontSize: 17, fontWeight: FontWeight.w800, color: AppColors.primary)),
          const SizedBox(height: 10),
          const Text('Telepon Resmi: 022-7814665', style: TextStyle(fontSize: 13, fontWeight: FontWeight.w600)),
          const Text('Email: official@mgi-cbu.com', style: TextStyle(fontSize: 13, color: AppColors.textSecondary)),
          const Text('Kantor: Jl. Soekarno-Hatta No.768, Bandung', style: TextStyle(fontSize: 12, color: AppColors.textSecondary)),
          const SizedBox(height: 16),
          SizedBox(
            width: double.infinity,
            height: 46,
            child: FilledButton.icon(
              onPressed: () {
                Clipboard.setData(ClipboardData(text: waUrl));
                Navigator.of(ctx).pop();
                ScaffoldMessenger.of(context).showSnackBar(
                  const SnackBar(content: Text('Link WhatsApp CS (+62 811-0000-1234) disalin')),
                );
              },
              style: FilledButton.styleFrom(
                backgroundColor: AppColors.success,
                foregroundColor: Colors.white,
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              ),
              icon: const Icon(Icons.chat_rounded, size: 18),
              label: const Text('Hubungi WhatsApp CS', style: TextStyle(fontWeight: FontWeight.w700)),
            ),
          ),
        ],
      ),
    ),
  );
}

class BrandBadge extends StatelessWidget {
  const BrandBadge({super.key, required this.brand});

  final String brand;

  @override
  Widget build(BuildContext context) {
    final isMgi = brand.toUpperCase() == 'MGI';
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 7, vertical: 2),
      decoration: BoxDecoration(
        color: isMgi ? AppColors.primary : AppColors.accent,
        borderRadius: BorderRadius.circular(5),
      ),
      child: Text(
        brand,
        style: const TextStyle(
          color: Colors.white,
          fontSize: 10,
          fontWeight: FontWeight.w800,
        ),
      ),
    );
  }
}

class McbuAppBar extends StatelessWidget implements PreferredSizeWidget {
  const McbuAppBar({super.key, required this.title, this.showNotification = true});

  final String title;
  final bool showNotification;

  @override
  Size get preferredSize => const Size.fromHeight(kToolbarHeight);

  @override
  Widget build(BuildContext context) {
    return AppBar(
      backgroundColor: AppColors.primary,
      foregroundColor: Colors.white,
      elevation: 0,
      title: Text(title, style: const TextStyle(fontSize: 17, fontWeight: FontWeight.w700)),
      actions: [
        if (showNotification)
          IconButton(
            onPressed: () {
              Navigator.of(context).push(
                MaterialPageRoute(builder: (_) => const NotificationsScreen()),
              );
            },
            icon: Stack(
              clipBehavior: Clip.none,
              children: [
                const Icon(Icons.notifications_outlined, color: Colors.white),
                Positioned(
                  right: -1,
                  top: -1,
                  child: Container(
                    width: 8,
                    height: 8,
                    decoration: const BoxDecoration(color: AppColors.accent, shape: BoxShape.circle),
                  ),
                ),
              ],
            ),
          ),
      ],
    );
  }
}

class NotificationsScreen extends StatefulWidget {
  const NotificationsScreen({super.key});

  @override
  State<NotificationsScreen> createState() => _NotificationsScreenState();
}

class _NotificationsScreenState extends State<NotificationsScreen> {
  List<Map<String, dynamic>> _items = [];
  bool _loading = true;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      final api = ApiClient()..setToken(authState.token);
      final res = await api.get('/notifications');
      final list = (res['data'] as List? ?? []).map((e) => Map<String, dynamic>.from(e as Map)).toList();
      if (mounted) setState(() => _items = list);
    } catch (_) {
      // Abaikan jika offline
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: const McbuAppBar(title: 'Notifikasi', showNotification: false),
      body: RefreshIndicator(
        onRefresh: _load,
        child: _loading
            ? const Center(child: CircularProgressIndicator())
            : _items.isEmpty
                ? ListView(
                    children: const [
                      SizedBox(height: 120),
                      Center(child: Text('Belum ada notifikasi.', style: TextStyle(color: AppColors.textSecondary))),
                    ],
                  )
                : ListView.separated(
                    padding: const EdgeInsets.all(16),
                    itemCount: _items.length,
                    separatorBuilder: (_, _) => const SizedBox(height: 10),
                    itemBuilder: (_, i) {
                      final item = _items[i];
                      final title = item['title']?.toString() ?? '-';
                      final body = item['body']?.toString() ?? '';
                      final time = item['time']?.toString() ?? '';
                      return Container(
                        padding: const EdgeInsets.all(14),
                        decoration: BoxDecoration(
                          color: AppColors.surface,
                          borderRadius: BorderRadius.circular(14),
                          border: Border.all(color: AppColors.border),
                        ),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Row(
                              mainAxisAlignment: MainAxisAlignment.spaceBetween,
                              children: [
                                Expanded(
                                  child: Text(title, style: const TextStyle(fontWeight: FontWeight.w700, color: AppColors.primary)),
                                ),
                                const SizedBox(width: 8),
                                Text(time, style: const TextStyle(fontSize: 11, color: AppColors.textSecondary)),
                              ],
                            ),
                            const SizedBox(height: 4),
                            Text(body, style: const TextStyle(fontSize: 13, color: AppColors.textPrimary)),
                          ],
                        ),
                      );
                    },
                  ),
      ),
    );
  }
}
